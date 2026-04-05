<?php
// Menentukan lokasi root folder proyek di server
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menghubungkan ke file konfigurasi (koneksi database)
include ROOTPATH . "/config/config.php";


if(isset($_GET['nis'])){
    $nis = $_GET['nis'];

    $pelanggaran_siswa = mysqli_query($conn, "SELECT id_pelanggaran_siswa FROM pelanggaran_siswa WHERE nis = '$nis'");
    while($id_pelanggaran_siswa = mysqli_fetch_assoc($pelanggaran_siswa)){

        // cek apakah data sudah ada
        $cek_data = mysqli_query($conn, "SELECT id_pelanggaran_siswa, perjanjian_siswa.tanggal FROM perjanjian_siswa JOIN pelanggaran_siswa USING(id_pelanggaran_siswa) WHERE nis = '$nis' AND id_pelanggaran_siswa = '$id_pelanggaran_siswa[id_pelanggaran_siswa]'");
        if(mysqli_num_rows($cek_data) == 0){
            echo "<script>alert('Siswa melakukan pelanggaran baru, silahkan cetak surat lagi, dengan memilih nis " . $nis . "'); window.location.href = '/Poin_Pelanggaran_Siswa_XIIRPL4/pages/cetak/add_perjanjian_siswa.php';</script>";
            exit;
        }
    }
    
}else{
    $raw_nis = $_POST['nis'];
    $nis = explode(" - ", $raw_nis)[0];
    $nis = trim($nis);

    // mengambil nis siswa, nama orang tua, pekerjaan orang tua, alamat orang tua, dan nomor telepon orang tua dari file add_perjanjian_siswa.php (dikirim dari file add_perjanjian_siswa.php menggunakan method POST)
    $nama_ortu = $_POST['nama_ortu'];
    $pekerjaan = $_POST['pekerjaan'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];



    if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pelanggaran_siswa WHERE nis = '$nis'")) == 0){
        echo "<script>alert('Data siswa belum memiliki data pelanggaran ðŸ‘'); window.location.href = '/Poin_Pelanggaran_Siswa_XIIRPL4/pages/cetak/add_perjanjian_siswa.php';</script>";
        exit;
    }


    // update data ortu/wali jika tidak ada di database atau data baru diinput
    $orang_tua = $_POST['orang_tua'];
    $id_ortu_wali = $_POST['id_ortu_wali'];
    if($orang_tua == "ayah"){
        $update_ortu = mysqli_query($conn, "UPDATE ortu_wali SET ayah = '$nama_ortu', pekerjaan_ayah = '$pekerjaan', alamat_ayah = '$alamat', no_telp_ayah = '$no_telp' WHERE id_ortu_wali = '$id_ortu_wali'");
    }else if($orang_tua == "ibu"){
        $update_ortu = mysqli_query($conn, "UPDATE ortu_wali SET ibu = '$nama_ortu', pekerjaan_ibu = '$pekerjaan', alamat_ibu = '$alamat', no_telp_ibu = '$no_telp' WHERE id_ortu_wali = '$id_ortu_wali'");
    }else{
        $update_ortu = mysqli_query($conn, "UPDATE ortu_wali SET wali = '$nama_ortu', pekerjaan_wali = '$pekerjaan', alamat_wali = '$alamat', no_telp_wali = '$no_telp' WHERE id_ortu_wali = '$id_ortu_wali'");
    }









    // Set zona waktu ke WITA (waktu Bali)
    date_default_timezone_set('Asia/Makassar'); 
    $tanggal = date("Y-m-d H:i:s");

    // mengambil data tingkat kelas dan nama wali kelas
    $data_siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tingkat, nama_pengguna FROM siswa JOIN kelas USING(id_kelas) JOIN tingkat USING(id_tingkat) JOIN guru USING(kode_guru) WHERE nis = '$nis'"));
    $tingkat = $data_siswa['tingkat'];
    $wali_kelas = $data_siswa['nama_pengguna'];

    // mengambil data guru bimbingan konseling berdasarkan tingkat siswa
    if($tingkat == 'XII'){
        $query_bk = mysqli_query($conn, "SELECT nama_pengguna FROM guru WHERE jabatan = 'Guru BK XII' AND aktif = 'Y'");
    }else if($tingkat == 'XI'){
        $query_bk = mysqli_query($conn, "SELECT nama_pengguna FROM guru WHERE jabatan = 'Guru BK XI' AND aktif = 'Y'");
    }else{
        $query_bk = mysqli_query($conn, "SELECT nama_pengguna FROM guru WHERE jabatan = 'Guru BK X' AND aktif = 'Y'");
    }
    $guru_bk = mysqli_fetch_assoc($query_bk)['nama_pengguna'];

    // mengambil data wakasek kesiswaan dari database
    $waka_kesiswaan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_pengguna FROM guru WHERE jabatan = 'Waka Kesiswaan' AND aktif = 'Y'"))['nama_pengguna'];









    // insert data ke database tabel perjanjian_siswa
    $pelanggaran_siswa = mysqli_query($conn, "SELECT id_pelanggaran_siswa FROM pelanggaran_siswa WHERE nis = '$nis'");
    while($id_pelanggaran_siswa = mysqli_fetch_assoc($pelanggaran_siswa)){

        // cek apakah data sudah ada
        $cek_data = mysqli_query($conn, "SELECT id_pelanggaran_siswa, perjanjian_siswa.tanggal FROM perjanjian_siswa JOIN pelanggaran_siswa USING(id_pelanggaran_siswa) WHERE nis = '$nis' AND id_pelanggaran_siswa = '$id_pelanggaran_siswa[id_pelanggaran_siswa]'");
        if(mysqli_num_rows($cek_data) > 0){
            continue;
        }else{
            $insert_perjanjian = mysqli_query($conn, "INSERT INTO perjanjian_siswa VALUES (NULL, '$tanggal', '$id_pelanggaran_siswa[id_pelanggaran_siswa]', 'Masih Proses', NULL, '$tingkat', '$nama_ortu', '$pekerjaan', '$alamat', '$no_telp', '$wali_kelas', '$guru_bk', '$waka_kesiswaan')");
        }
    }

}







// mengambil data siswa dari database untuk menampilkan di surat perjanjian siswa di bawah ini
$query_perjanjian = mysqli_query($conn, "SELECT *, perjanjian_siswa.tanggal as tanggal_surat, tingkat.tingkat as tingkat_perjanjian FROM perjanjian_siswa
JOIN pelanggaran_siswa USING(id_pelanggaran_siswa)
JOIN siswa USING(nis)
JOIN kelas USING(id_kelas)
JOIN tingkat USING(id_tingkat)
JOIN program_keahlian USING(id_program_keahlian)
JOIN jenis_pelanggaran USING(id_jenis_pelanggaran)
WHERE nis = '$nis' ORDER BY id_perjanjian_siswa DESC ");
$row_siswa = mysqli_fetch_assoc($query_perjanjian);



// buat array bulan (berfungsi untuk mengubah angka bulan menjadi nama bulan, contoh : 2 menjadi Februari)
$bulan_indo = ["", "Januari", "Pebruari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];


// mengubah format tanggal dari database menjadi format tanggal bulan indonesia
$tanggal = explode(" ", $row_siswa['tanggal_surat']);
$tanggal = explode("-", $tanggal[0]);
$tanggal_cetak_perjanjian = $tanggal[2] ." ". $bulan_indo[(int)$tanggal[1]] . " " . $tanggal[0];







// Menyertakan tampilan header (bagian atas halaman)
include ROOTPATH . "/includes/header.php";

?>








<style>

    body { background: var(--bg-main) !important; color: var(--text-main) !important; }
    .page {
        background-color: white !important;
        color: black !important;
        padding: 40px !important;
        margin: 20px auto !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.5) !important;
        max-width: 800px !important;
        border-radius: 8px !important;
    }
    .page * {
        color: black !important;
    }
    @media print {
        body { background: white !important; }
        .page { margin: 0 !important; box-shadow: none !important; max-width: 100% !important; border-radius: 0 !important; padding: 0 !important; }
        .no-print { display: none !important; }
    }
    
</style>










<!-- tombol kembali -->

<center class="no-print" style="margin-bottom: 30px;">
    <div style="display: flex; justify-content: center; align-items: center; gap: 15px;">
        <button class="btn btn-secondary" style="padding: 10px 20px; font-weight: bold; border-radius: 8px; color: var(--text-main); background: rgba(0,0,0,0.2); border: 1px solid var(--surface-border);" onclick="window.history.back()">Kembali</button>
        <button class="btn btn-primary" style="padding: 10px 20px; font-weight: bold; border-radius: 8px;" onclick="window.print()">Cetak Surat</button>
    </div>
</center>










<div class="page">
    <!-- Header -->
    <div class="header">
        <!-- menampilkan gambar kop surat dari folder gambar-->
        <img src="/Poin_Pelanggaran_Siswa_XIIRPL4/gambar/kop.jpg" alt="kepala surat" width="100%">
    </div>

    <div class="title">SURAT PERNYATAAN SISWA</div>

    <div class="content">
        <p>Yang bertandatangan di bawah ini :</p>
        
        <div class="indent">
            <div class="form-row">
                <div class="label">Nama</div>
                <div class="separator">:</div>
                <!-- menampilkan nama siswa dari hasil query database line: 16-->
                <div class="field"><?php echo $row_siswa['nama_siswa']; ?></div>
            </div>
            <div class="form-row">
                <div class="label">NIS</div>
                <div class="separator">:</div>
                <!-- menampilkan nis siswa dari hasil query database line: 16-->
                <div class="field"><?php echo $row_siswa['nis']; ?></div>
            </div>
            <div class="form-row">
                <div class="label">Kelas</div>
                <div class="separator">:</div>
                <!-- menampilkan kelas siswa dari hasil query database line: 16-->
                <div class="field"><?php echo $row_siswa['tingkat_perjanjian'] . ' ' . $row_siswa['program_keahlian'] . ' ' . $row_siswa['rombel'] ?></div>
            </div>
            <div class="form-row">
                <div class="label">Program Keahlian</div>
                <div class="separator">:</div>
                <!-- menampilkan program keahlian siswa dari hasil query database line: 16-->
                <div class="field"><?php echo $row_siswa['deskripsi']; ?></div>
            </div>
            <div class="form-row">
                <div class="label">Masalah</div>
                <div class="separator">:</div>
                <!-- menampilkan masalah siswa dari database tabel masalah -->
                <div class="field-masalah">
                <?php
                // 1. Ambil data jenis pelanggaran siswa dari database (gunakan DISTINCT agar jenis yang sama hanya tampil 1x)
                $query_pelanggaran = mysqli_query($conn, "SELECT DISTINCT jenis FROM pelanggaran_siswa JOIN jenis_pelanggaran USING(id_jenis_pelanggaran) WHERE nis = '$nis'");
                
                // 2. Siapkan tempat penampungan (array) kosong untuk menyimpan daftar nama pelanggaran
                $daftar_pelanggaran = [];
                
                // 3. Ambil data satu per satu dan masukkan ke tempat penampungan
                while($data_pelanggaran = mysqli_fetch_assoc($query_pelanggaran)){
                    // htmlspecialchars digunakan untuk keamanan agar teks aman saat ditampilkan
                    $daftar_pelanggaran[] = htmlspecialchars($data_pelanggaran['jenis']);
                }
                
                // 4. Jika daftar pelanggaran ada (tidak kosong), maka tampilkan ke layar
                if(!empty($daftar_pelanggaran)){
                    // Gabungkan semua pelanggaran dengan koma dan spasi, lalu akhiri dengan tanda titik
                    echo implode(', ', $daftar_pelanggaran) . '.';
                }
                ?></div>
            </div>
        </div>

        <div class="indent">
            <div class="form-row">
                <div class="label">Nama Orang Tua</div>
                <div class="separator">:</div>
                <!-- menampilkan nama orang tua dari halaman add_perjanjian_siswa line : 10 -->
                <div class="field"><?=$row_siswa['nama_ortu']?></div>
            </div>
            <div class="form-row">
                <div class="label">Pekerjaan</div>
                <div class="separator">:</div>
                <!-- menampilkan pekerjaan orang tua dari halaman add_perjanjian_siswa line : 11 -->
                <div class="field"><?=$row_siswa['pekerjaan_ortu']?></div>
            </div>
            <div class="form-row">
                <div class="label">Alamat Rumah</div>
                <div class="separator">:</div>
                <!-- menampilkan alamat orang tua dari halaman add_perjanjian_siswa line : 12 -->
                <div class="field"><?=$row_siswa['alamat_ortu']?></div>
            </div>
            <div class="form-row">
                <div class="label">No. Hp./Telp.</div>
                <div class="separator">:</div>
                <!-- menampilkan no. hp orang tua dari halaman add_perjanjian_siswa line : 13 -->
                <div class="field"><?=$row_siswa['no_telp_ortu']?></div>
            </div>
        </div>

        <p class="statement">
            Menyatakan dan berjanji akan bersungguh-sungguh berubah dan bersedia mentaati aturan dan tata tertib sekolah. 
            Apabila selama masa pembinaan tidak mengalami perubahan, maka siswa yang bersangkutan dikembalikan kepada orang tua/wali. <br>
            Demikian surat pernyataan ini saya buat dengan sesungguhnya tanpa ada tekanan dari siapapun.
        </p>

        <div class="signature-section">
            <div class="sig-block">
                <div>Mengetahui,</div>
                <div>Orang Tua/Wali siswa</div>
                <!-- menampilkan nama orang tua dari halaman add_perjanjian_siswa -->
                <div class="sig-name-plain"><?= $row_siswa['nama_ortu'] ?></div>
            </div>
            <div class="sig-block sig-right">
                <!-- menampilkan tanggal hari cetak surat menggunakan format tanggal indonesia -->
                <div>Denpasar, <?php echo $tanggal_cetak_perjanjian; ?></div>
                <div>Siswa yang bersangkutan</div>
                <!-- menampilkan nama siswa dari hasil query database -->
                <div class="sig-name-plain"><?php echo $row_siswa['nama_siswa']; ?></div>
            </div>

            <div class="sig-block">
                <div>Guru Bimbingan Konseling</div>
                <!-- menampilkan nama guru bimbingan konseling dari hasil query database -->
                <div class="sig-name" style="margin-top: 70px; border: none; text-decoration: underline;">
                    <?= $row_siswa['guru_bk'] ?>
                </div>
            </div>
            <div class="sig-block sig-right">
                <div>Guru Wali Kelas</div>
                <!-- menampilkan nama guru wali kelas dari hasil query database -->
                <div class="sig-name" style="margin-top: 70px;"><?=$row_siswa['wali_kelas'] ?></div>
            </div>
        </div>

        <div class="footer-sig">
            <div>Mengetahui</div>
            <div>Wakasek Kesiswaan</div>
            <div class="sig-name">
                <!-- menampilkan nama wakasek kesiswaan dari hasil query database -->
                <?= $row_siswa['wakasek_kesiswaan'] ?>
            </div>
        </div>

    </div>
</div>










<script>
    // Menyertakan bagian footer (penutup halaman)
    window.onload = function() {
        window.print();
    }
</script>
<?php 
// Menyertakan bagian footer (penutup halaman)
include "../../includes/footer.php"; 
?>









<!-- penjelasan kode :
  File ini menerima data dari form add_perjanjian_siswa.php, menyimpan data surat perjanjian baru ke database (hanya yang belum pernah ada), lalu langsung mencetak surat perjanjian siswa ke layar lengkap dengan nama siswa, orang tua, guru, wakasek kesiswaan, dan tanggal dalam format Indonesia. -->
