<?php
// Menentukan lokasi root folder proyek di server
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menghubungkan ke file konfigurasi (koneksi database)
include ROOTPATH . "/config/config.php";

// Menyertakan tampilan header (bagian atas halaman)
include ROOTPATH . "/includes/header.php";

// jika ada(isset) tombol ditekan dengan method GET berisi value cari maka jalankan perintah dalam if
if(isset($_GET['cari'])){
    $cari = $_GET['cari'];

    // Menggunakan subquery untuk mengambil satu tanggal yang paling terakhir jika ada data tanggal yang lebih dari satu (karena penggunaan GROUP BY nis), kita bisa menggunakan fungsi agregasi SQL yaitu MAX(). Mengganti kolom tanggal menjadi MAX(tanggal) as tanggal. Fungsi ini akan memeriksa seluruh data tanggal dari setiap nis yang sama, dan mengembalikan satu tanggal dengan nilai paling besar (yang berarti tanggal yang paling terakhir atau terbaru) sambil mencari hasil inputan user dicocokkan dengan nama siswa atau nis.
    $result = mysqli_query($conn, "SELECT ps.id_pelanggaran_siswa, s.nama_siswa, ps.tanggal, jp.jenis, ps.nis FROM pelanggaran_siswa ps JOIN siswa s USING(nis) JOIN jenis_pelanggaran jp USING(id_jenis_pelanggaran) WHERE ps.tanggal = (SELECT MAX(tanggal) FROM pelanggaran_siswa WHERE nis = ps.nis) AND (nama_siswa like '%".$cari."%' OR nis like '%".$cari."%') ORDER BY ps.tanggal DESC");	
    
// else akan berjalan atau tampil ketika tombol cari belum ditekan 
}else{
    // Menggunakan subquery untuk mengambil satu tanggal yang paling terakhir jika ada data tanggal yang lebih dari satu (karena penggunaan GROUP BY nis), kita bisa menggunakan fungsi agregasi SQL yaitu MAX(). Mengganti kolom tanggal menjadi MAX(tanggal) as tanggal. Fungsi ini akan memeriksa seluruh data tanggal dari setiap nis yang sama, dan mengembalikan satu tanggal dengan nilai paling besar (yang berarti tanggal yang paling terakhir atau terbaru).
    $result = mysqli_query($conn, "SELECT ps.id_pelanggaran_siswa, s.nama_siswa, ps.tanggal, jp.jenis, ps.nis FROM pelanggaran_siswa ps JOIN siswa s USING(nis) JOIN jenis_pelanggaran jp USING(id_jenis_pelanggaran) WHERE ps.tanggal = (SELECT MAX(tanggal) FROM pelanggaran_siswa WHERE nis = ps.nis) ORDER BY ps.tanggal DESC");
    
}


?>







    <div class="glass-panel" style="margin-top: 30px; padding: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 20px; flex-wrap: wrap; gap: 15px;">
            <h2 style="margin: 0; color: var(--primary);">Daftar Pelanggaran Per Siswa</h2>
            
            <form action="list_pelanggaran.php" method="get" style="display: flex; gap: 10px; align-items: center;">
                <datalist id="nama_siswa">
                    <?php
                    $result_siswa = mysqli_query($conn, "SELECT nama_siswa, nis FROM pelanggaran_siswa JOIN siswa USING(nis) JOIN jenis_pelanggaran USING(id_jenis_pelanggaran) GROUP BY nis");
                    while ($row_siswa = mysqli_fetch_assoc($result_siswa)) {
                        echo "<option value='" . htmlspecialchars($row_siswa['nis']) . "'>";
                        echo "<option value='" . htmlspecialchars($row_siswa['nama_siswa']) . "'>";
                    }
                    ?>
                </datalist>
                <input type="text" value="<?php if(isset($_GET['cari'])) { echo htmlspecialchars($_GET['cari']); } else { echo ""; } ?>" name="cari" placeholder="Cari NIS / Nama..." list="nama_siswa" style="padding: 8px 15px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); width: 250px;" autocomplete="off">
                <button type="submit" class="btn btn-primary" style="padding: 8px 15px; border-radius: 8px;">Cari</button>
                <a href="list_pelanggaran.php" class="btn" style="background: var(--danger); color: #fff; padding: 8px 15px; border-radius: 8px; text-decoration: none;">Reset</a>
            </form>
        </div>

        <div class="modern-table-container">
            <table class="modern-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th width="5%" style="text-align: center;">No</th>
                        <th width="15%" style="text-align: center;">Tanggal Terakhir</th>
                        <th width="10%" style="text-align: center;">NIS</th>
                        <th width="20%">Nama Siswa</th>
                        <th width="30%">Histori Pelanggaran</th>
                        <th width="10%" style="text-align: center;">Total Point</th>
                        <th width="10%" style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if(mysqli_num_rows($result)==0){
                        echo "<tr><td colspan='7' align='center' style='padding: 30px; color: var(--text-muted);'>Data Tidak Ditemukan</td></tr>";
                    }else{
                        while ($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                        <td style="font-weight: 500; color: var(--text-muted); text-align: center;"><?= $no++?></td>
                        <td align="center">
                            <?php
                            // ubah format tanggal dari YYYY-MM-DD H:i:s menjadi DD-MM-YYYY H:i:s
                            $datetime = date("d-m-Y H:i:s", strtotime($row['tanggal']));
                            $tanggal = explode(" ", $datetime);
                            $jam = $tanggal[1];
                            $tanggal = explode("-", $tanggal[0]);
                            $bulan = array(
                                "01" => "Jan", "02" => "Peb", "03" => "Mar",
                                "04" => "Apr", "05" => "Mei", "06" => "Jun",
                                "07" => "Jul", "08" => "Agt", "09" => "Sep",
                                "10" => "Okt", "11" => "Nov", "12" => "Des"
                            );
                            $tanggal_str = $tanggal[0] . " " . $bulan[$tanggal[1]] . " " . $tanggal[2];
                            
                            echo '<div style="font-weight:600; color:var(--text-main); margin-bottom:5px;">' . $tanggal_str . '</div>';
                            echo '<div style="display:inline-block; padding: 3px 8px; background:rgba(255,255,255,0.1); border-radius:10px; font-size:0.8rem; letter-spacing:1px; color: var(--text-muted);"><i class="ph-clock"></i> Pukul: ' . $jam . '</div>';
                            ?>
                        </td>
                        <td align="center" style="font-weight: 700; color: var(--text-muted);"><?= htmlspecialchars($row['nis']) ?></td>
                        <td style="font-weight: 600; font-size: 1.05rem;"><?= htmlspecialchars($row['nama_siswa']) ?></td>
                        <td>
                            <?php
                            $query_pelanggaran = mysqli_query($conn, "SELECT DISTINCT jenis FROM pelanggaran_siswa JOIN jenis_pelanggaran USING(id_jenis_pelanggaran) WHERE nis = '$row[nis]'");
                            $daftar_pelanggaran = [];
                            while($data_pelanggaran = mysqli_fetch_assoc($query_pelanggaran)){
                                $daftar_pelanggaran[] = htmlspecialchars($data_pelanggaran['jenis']);
                            }
                            if(!empty($daftar_pelanggaran)){
                                echo '<div style="font-size: 0.9rem; color: var(--text-main);">' . implode(', ', $daftar_pelanggaran) . '.</div>';
                            }
                            ?>
                        </td>
                        <?php
                        $poin_persiswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(poin) FROM pelanggaran_siswa JOIN siswa USING(nis) JOIN jenis_pelanggaran USING(id_jenis_pelanggaran) WHERE nis = '$row[nis]'"))['SUM(poin)'];
                        ?>
                        <td align="center">
                            <div style="background: rgba(255,255,255,0.05); border: 1px solid var(--surface-border); display: inline-block; padding: 4px 12px; border-radius: 8px; font-weight: bold; color: var(--danger);">
                                <?= htmlspecialchars($poin_persiswa) ?>
                            </div>
                        </td>
                        <td align="center">
                            <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/laporan/detail_pelanggaran.php?nis=<?=$row['nis']?>" class="btn btn-primary" style="padding: 6px 12px; border-radius: 8px; font-size: 0.85rem; text-decoration: none;">Detail</a>
                        </td>
                    </tr>
                    <?php
                        } 
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>









<?php 
include "../../includes/footer.php"; 
?>

