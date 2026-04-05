<?php
// Menentukan lokasi root folder proyek di server
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menghubungkan ke file konfigurasi (koneksi database)
include ROOTPATH . "/config/config.php";


$raw_nis = $_POST['nis'];
$nis = explode(" - ", $raw_nis)[0];
$nis = trim($nis);
if(isset($_GET['no_surat'])){
    $no_surat = $_GET['no_surat'];
}else{
    $no_surat = $_POST['no_surat'];
    

    // ubah format bulan menjadi romawi (untuk bagian no surat)
    $bulan_romawi = ["", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"];
    $bulan_romawi = $bulan_romawi[date("n")];
    $no_surat = $no_surat . "/SMK TI/BG/" . $bulan_romawi . "/" . date("Y");
    
    
    

    // cek apakah data sudah ada di tabel surat_keluar
    $cek_data = mysqli_query($conn, "SELECT no_surat FROM surat_keluar WHERE no_surat = '$no_surat'");
    if(mysqli_num_rows($cek_data) > 0){
        echo "<script>alert('No surat sudah ada di database'); window.location.href = 'add_panggilan_ortu.php';</script>";
    }else{
        $jenis_surat = "Panggilan Orang Tua";
        $tanggal = $_POST['tanggal'];
        $jam = $_POST['jam'];

        // mengubah format tanggal dan jam digabung dan dipisah dengan spasi mengikuti format datetime di database
        $tanggal_pemanggilan = implode(" ", [$tanggal, $jam]);

        $tanggal_pembuatan_surat = date("Y-m-d");
        $id_profil_sekolah = 1;
        $id_tahun_ajaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_tahun_ajaran FROM tahun_ajaran WHERE aktif = 'Y'"))['id_tahun_ajaran'];
        $tingkat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tingkat FROM siswa JOIN kelas USING(id_kelas) JOIN tingkat USING(id_tingkat) WHERE nis = '$nis'"))['tingkat'];
        $keperluan = $_POST['keperluan'];

        // insert data ke database tabel surat_keluar
        $insert_surat_keluar = mysqli_query($conn, "INSERT INTO surat_keluar (no_surat, jenis_surat, nis, tanggal_pembuatan_surat, id_profil_sekolah, id_tahun_ajaran, tingkat, tanggal_pemanggilan, keperluan) VALUES ('$no_surat', '$jenis_surat', '$nis', '$tanggal_pembuatan_surat', '$id_profil_sekolah', '$id_tahun_ajaran', '$tingkat', '$tanggal_pemanggilan', '$keperluan')");
    }    
}











// mengambil data siswa dari database join ke tabel ortu_wali, kelas, tingkat, dan program_keahlian
$query_siswa = mysqli_query($conn, "SELECT surat_keluar.no_surat, siswa.nama_siswa, siswa.nis, program_keahlian.program_keahlian, kelas.rombel, surat_keluar.tingkat, surat_keluar.tanggal_pembuatan_surat, surat_keluar.tanggal_pemanggilan, surat_keluar.keperluan FROM surat_keluar 
JOIN siswa USING(nis)
JOIN kelas USING(id_kelas)
JOIN tingkat USING(id_tingkat)
JOIN program_keahlian USING(id_program_keahlian) WHERE no_surat = '$no_surat'");
$row_siswa = mysqli_fetch_assoc($query_siswa);


// query untuk menampilkan data guru BK
$tingkat = $row_siswa['tingkat'];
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


// pisah format tanggal dan jam nya
$tanggal_pemanggilan = explode(" ", $row_siswa['tanggal_pemanggilan']);
$tanggal_input = $tanggal_pemanggilan[0];
$jam = $tanggal_pemanggilan[1];

// pisah format tanggal dan hari nya
$ambil_tanggal = explode("-",$tanggal_input);
// ambil tanggal nya
$hari = date("l", strtotime($tanggal_input));
// ubah format hari menjadi nama hari indonesia
$hari_indo = ["Monday"=>"Senin", "Tuesday"=>"Selasa", "Wednesday"=>"Rabu", "Thursday"=>"Kamis", "Friday"=>"Jumat", "Saturday"=>"Sabtu", "Sunday"=>"Minggu"];
$hari = $hari_indo[$hari];

// buat array bulan (berfungsi untuk mengubah angka bulan menjadi nama bulan, contoh : 2 menjadi Februari)
$bulan_indo = ["", "Januari", "Pebruari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

// ubah format tanggal input menjadi nama bulan
$tanggal_pemanggilan = date("d", strtotime($tanggal_input)) ." ". $bulan_indo[date("n", strtotime($tanggal_input))] . " " . date("Y", strtotime($tanggal_input));



// mengubah format tanggal dari database menjadi format tanggal bulan indonesia
$tanggal_surat = explode("-", $row_siswa['tanggal_pembuatan_surat']);
$tanggal_cetak_surat = $tanggal_surat[2] ." ". $bulan_indo[(int)$tanggal_surat[1]] . " " . $tanggal_surat[0];



// // Menyertakan tampilan header (bagian atas halaman)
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







<center class="no-print" style="margin-bottom: 30px;">
    <div style="display: flex; justify-content: center; align-items: center; gap: 15px;">
        <button class="btn btn-secondary" style="padding: 10px 20px; font-weight: bold; border-radius: 8px; color: var(--text-main); background: rgba(0,0,0,0.2); border: 1px solid var(--surface-border);" onclick="window.history.back()">Kembali</button>
        <button class="btn btn-primary" style="padding: 10px 20px; font-weight: bold; border-radius: 8px;" onclick="window.print()">Cetak Surat</button>
    </div>
</center>










<div class="page">
    <!-- Header / Kop Surat -->
    <div class="header">
        <img src="/Poin_Pelanggaran_Siswa_XIIRPL4/gambar/kop.jpg" alt="kepala surat" width="100%">
    </div><br>

    <!-- Body Surat -->
    <div class="body-surat">
        <table class="table-info" style="width: 100%; margin-bottom: 25px;">
            <tr>
                <td style="width: 90px;">No.</td>
                <td style="width: 15px;">:</td>
                <!-- 
                Pada nomor surat contoh : 230/SMK TI/BG/II/2026, bagian angka Romawi â€œIIâ€ biasanya menunjukkan bulan diterbitkannya surat, bukan tanggal lengkap, bagian angka 2026 merujuk ke tahun pembuatan surat.

                Penjelasan Struktur Umum Nomor Surat :
                Nomor Surat Keluar / Kode Sekolah / Kode Perihal / Bulan (Romawi) / Tahun
                Jadi:
                    â€¢	230 â†’ Nomor urut surat keluar (surat ke-230 yang dicatat di buku agenda).
                    â€¢	SMK TI â†’ Kode nama sekolah.
                    â€¢	BG â†’ Bali Global.
                    â€¢	II â†’ Bulan surat dibuat (Pebruari).
                    â€¢	2026 â†’ Tahun pembuatan surat. 
                -->
                <td><?=$no_surat?></td>
            </tr>
            <tr>
                <td>Lamp.</td>
                <td>:</td>
                <td>-</td>
            </tr>
            <tr>
                <td>Perihal</td>
                <td>:</td>
                <td><b>Pemanggilan Orang Tua / Wali Siswa</b></td>
            </tr>
        </table>

        <p style="margin: 0; margin-bottom: 5px;">
            Kepada<br>
            Yth. Bapak/ Ibu
        </p>
        <table class="table-info" style="width: 100%; margin-left: 35px; margin-bottom: 25px;">
            <tr>
                <td style="width: 190px;">Orang Tua / Wali dari</td>
                <td style="width: 15px;">:</td>
                <td><?=$row_siswa['nama_siswa']?></td>
            </tr>
            <tr>
                <td>Kelas / Nis</td>
                <td>:</td>
                <!-- menampilkan data kelas, program keahlian, rombel, dan nis -->
                <td><?=$row_siswa['tingkat'] . ' ' . $row_siswa['program_keahlian'] . ' ' . $row_siswa['rombel']?> / <?=$row_siswa['nis']?></td>
            </tr>
        </table>

        <p style="margin: 0; margin-bottom: 5px;">
            Dengan hormat,
        </p>
        <p style="margin: 0; margin-bottom: 10px;">
            Bersama surat ini, kami mengharapkan kehadiran Bapak / Ibu pada :
        </p>

        <table class="table-info" style="width: 100%; margin-left: 35px; margin-bottom: 25px;">
            <tr>
                <td style="width: 160px;">Hari / Tanggal</td>
                <td style="width: 15px;">:</td>
                <!-- menampilkan hari dan tanggal berdasarkan dari data yang di input dari file add_panggilan_ortu -->
                <td><?php echo $hari; ?> / <?=$tanggal_pemanggilan?></td>
            </tr>
            <tr>
                <td>Pukul</td>
                <td>:</td>
                <!-- menampilkan jam berdasarkan dari data yang di input dari file add_panggilan_ortu -->
                <td><?=date("H:i", strtotime($jam))?> WITA</td>
            </tr>
            <tr>
                <td>Tempat</td>
                <td>:</td>
                <td>SMK TI Bali Global Denpasar</td>
            </tr>
            <tr>
                <td>Keperluan</td>
                <td>:</td>
                <!-- menampilkan keperluan berdasarkan dari data yang di input dari file add_panggilan_ortu -->
                <td><?=$row_siswa['keperluan']?></td>
            </tr>
        </table>

        <p style="margin:0;">
            <span style="display:inline-block; width: 45px;"></span>Demikian surat ini kami sampaikan, besar harapan kami pertemuan ini agar tidak diwakilkan.<br>
            Atas perhatian dan kerjasamanya, kami ucapkan terimakasih.
        </p>

        <br><br><br>
        <table class="table-info" style="width: 100%; text-align: left;margin-left: 40px;">
            <tr>
                <td style="width: 55%;">Mengetahui,</td>
                <td style="width: 45%;">Denpasar, <?= $tanggal_cetak_surat ?></td>
            </tr>
            <tr>
                <td>Waka Kesiswaan</td>
                <td>Guru BK</td>
            </tr>
            <tr>
                <td colspan="2"><br><br><br></td>
            </tr>
            <tr>
                <!-- menampilkan nama waka kesiswaan dari database -->
                <td><u><?= $waka_kesiswaan ?></u></td>
                <!-- menampilkan nama guru bk dari database -->
                <td><u><?= $guru_bk ?></u></td>
            </tr>
        </table>
    </div>
</div>







<script>
    // ketika halaman selesai loading maka halaman akan otomatis di print
    window.onload = function() {
        window.print();
    }
</script>
<?php 
// Menyertakan bagian footer (penutup halaman)
include "../../includes/footer.php"; 
?>

