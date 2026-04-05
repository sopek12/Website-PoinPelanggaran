<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";
include ROOTPATH . "/includes/header.php";

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
    $result = mysqli_query($conn, "SELECT * FROM surat_keluar JOIN siswa USING(nis) JOIN surat_pindah USING(id_surat_pindah) WHERE jenis_surat = 'Pindah Sekolah' AND (nama_siswa like '%".$cari."%' OR nis like '%".$cari."%') ORDER BY tanggal_pembuatan_surat DESC");	
}else{
    $result = mysqli_query($conn, "SELECT * FROM surat_keluar JOIN siswa USING(nis) JOIN surat_pindah USING(id_surat_pindah) WHERE jenis_surat = 'Pindah Sekolah' ORDER BY tanggal_pembuatan_surat DESC");
}

$ikon_printer = ''; // kept just in case but deleted usage
?>

<div class="glass-panel" style="margin-top: 30px; padding: 30px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 20px; flex-wrap: wrap; gap: 15px;">
        <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
            <h2 style="margin: 0; color: var(--primary);">Daftar Surat Pindah Sekolah</h2>
            <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/cetak/add_pindah_sekolah.php" class="btn btn-primary" style="font-size: 0.85rem; padding: 8px 15px; border-radius: 8px; text-decoration: none;">+ Cetak Surat Pindah Sekolah</a>
        </div>
        
        <form action="list_pindah.php" method="get" style="display: flex; gap: 10px; align-items: center;">
            <datalist id="nama_siswa">
                <?php
                $result_siswa = mysqli_query($conn, "SELECT nama_siswa, nis FROM surat_keluar JOIN siswa USING(nis) JOIN surat_pindah USING(id_surat_pindah) WHERE jenis_surat = 'Pindah Sekolah' GROUP BY nis");
                while ($row_siswa = mysqli_fetch_assoc($result_siswa)) {
                    echo "<option value='" . htmlspecialchars($row_siswa['nis']) . "'>";
                    echo "<option value='" . htmlspecialchars($row_siswa['nama_siswa']) . "'>";
                }
                ?>
            </datalist>
            <input type="text" value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>" name="cari" placeholder="Masukkan NIS / Nama Siswa" list="nama_siswa" style="padding: 8px 15px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); width: 250px;" autocomplete="off">
            <button type="submit" class="btn btn-warning" style="padding: 8px 15px; border-radius: 8px;">Cari</button>
            <a href="list_pindah.php" class="btn" style="background: var(--danger); color: #fff; padding: 8px 15px; border-radius: 8px; text-decoration: none;">Reset</a>
        </form>
    </div>

    <div class="modern-table-container">
        <table class="modern-table" style="width: 100%;">
            <thead>
                <tr>
                    <th width="5%" style="text-align: center;">No</th>
                    <th width="15%" style="text-align: center;">Tanggal Surat</th>
                    <th width="10%" style="text-align: center;">No Surat</th>
                    <th width="10%" style="text-align: center;">NIS</th>
                    <th width="20%">Nama Siswa</th>
                    <th width="15%">Sekolah Tujuan</th>
                    <th width="15%">Alasan Pindah</th>
                    <th width="10%" style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                if(mysqli_num_rows($result)==0){
                    echo "<tr><td colspan='8' align='center' style='padding: 30px; color: var(--text-muted);'>Data Tidak Ditemukan</td></tr>";
                }else{
                    while ($row = mysqli_fetch_assoc($result)){
                ?>
                <tr>
                    <td style="font-weight: 500; color: var(--text-muted); text-align: center;"><?= $no++?></td>
                    <td align="center">
                        <?php
                        $datetime = date("d-m-Y", strtotime($row['tanggal_pembuatan_surat']));
                        $tanggal = explode("-", $datetime);
                        $bulan = array(
                            "01" => "Januari", "02" => "Pebruari", "03" => "Maret",
                            "04" => "April", "05" => "Mei", "06" => "Juni",
                            "07" => "Juli", "08" => "Agustus", "09" => "September",
                            "10" => "Oktober", "11" => "November", "12" => "Desember"
                        );
                        $tanggal_indo = $tanggal[0] . " " . $bulan[$tanggal[1]] . " " . $tanggal[2];
                        echo '<div style="font-size: 0.9rem; color: var(--text-main);">' . $tanggal_indo . '</div>';
                        ?>
                    </td>
                    <td align="center" style="font-weight: bold;"><?= htmlspecialchars($row['no_surat']) ?></td>
                    <td align="center" style="font-weight: 700; color: var(--text-muted);"><?= htmlspecialchars($row['nis']) ?></td>
                    <td style="font-weight: 600; font-size: 1.05rem;"><?= htmlspecialchars($row['nama_siswa']) ?></td>
                    <td><div style="font-size: 0.9rem; color: var(--text-main);"><?= htmlspecialchars($row['sekolah_tujuan']) ?></div></td>
                    <td><div style="font-size: 0.9rem; color: var(--text-main);"><?= htmlspecialchars($row['alasan_pindah']) ?></div></td>
                    <td align="center">
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/cetak/surat_pindah_sekolah.php?no_surat=<?= urlencode($row['no_surat']) ?>" class="btn btn-primary" style="padding: 6px 12px; border-radius: 8px; font-size: 0.85rem; text-decoration: none;">Cetak</a>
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
include ROOTPATH . "/includes/footer.php"; 
?>
