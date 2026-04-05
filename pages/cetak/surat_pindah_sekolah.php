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
        echo "<script>alert('No surat sudah ada di database'); window.location.href = 'add_pindah_sekolah.php';</script>";
    }else{
        $id_ortu_wali = $_POST['id_ortu_wali'];
        $orang_tua = $_POST['orang_tua'];
        $nama_ortu = $_POST['nama_ortu'];
        $alamat_ortu = $_POST['alamat'];
        $jenis_surat = "Pindah Sekolah";

        // update data ortu/wali jika tidak ada di database atau data baru diinput
        $orang_tua = $_POST['orang_tua'];
        $id_ortu_wali = $_POST['id_ortu_wali'];
        if($orang_tua == "ayah"){
            $update_ortu = mysqli_query($conn, "UPDATE ortu_wali SET ayah = '$nama_ortu', alamat_ayah = '$alamat_ortu' WHERE id_ortu_wali = '$id_ortu_wali'");
        }else if($orang_tua == "ibu"){
            $update_ortu = mysqli_query($conn, "UPDATE ortu_wali SET ibu = '$nama_ortu', alamat_ibu = '$alamat_ortu' WHERE id_ortu_wali = '$id_ortu_wali'");
        }else{
            $update_ortu = mysqli_query($conn, "UPDATE ortu_wali SET wali = '$nama_ortu', alamat_wali = '$alamat_ortu' WHERE id_ortu_wali = '$id_ortu_wali'");
        }

        $sekolah_tujuan = $_POST['pindah_ke'];
        $alasan_pindah = $_POST['alasan_pindah'];

        // insert data ke database tabel surat_pindah
        $insert_surat_pindah = mysqli_query($conn, "INSERT INTO surat_pindah VALUES (NULL, '$sekolah_tujuan', '$alasan_pindah', '$nama_ortu', '$alamat_ortu')");

        // Mengambil ID terakhir yang di-generate oleh tabel surat_pindah
        $id_surat_pindah = mysqli_insert_id($conn); 

        
        
        $tanggal_pembuatan_surat = date("Y-m-d");
        $id_profil_sekolah = 1;
        $id_tahun_ajaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_tahun_ajaran FROM tahun_ajaran WHERE aktif = 'Y'"))['id_tahun_ajaran'];
        $tingkat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tingkat FROM siswa JOIN kelas USING(id_kelas) JOIN tingkat USING(id_tingkat) WHERE nis = '$nis'"))['tingkat'];


        // insert data ke database tabel surat_keluar
        $insert_surat_keluar = mysqli_query($conn, "INSERT INTO surat_keluar (no_surat, jenis_surat, id_surat_pindah, nis, tanggal_pembuatan_surat, id_profil_sekolah, id_tahun_ajaran, tingkat) VALUES ('$no_surat', '$jenis_surat', '$id_surat_pindah', '$nis', '$tanggal_pembuatan_surat', '$id_profil_sekolah', '$id_tahun_ajaran', '$tingkat')");
    }
       
}











// mengambil data siswa dari database join ke tabel ortu_wali, kelas, tingkat, dan program_keahlian
$query_siswa = mysqli_query($conn, "SELECT surat_keluar.no_surat, surat_pindah.sekolah_tujuan, surat_pindah.alasan_pindah, siswa.nama_siswa, siswa.nis, siswa.jenis_kelamin, siswa.alamat, surat_pindah.nama_ortu, surat_pindah.alamat_ortu, kelas.rombel, program_keahlian.program_keahlian, surat_keluar.tingkat, surat_keluar.tanggal_pembuatan_surat FROM surat_keluar 
JOIN surat_pindah USING(id_surat_pindah)
JOIN siswa USING(nis)
JOIN kelas USING(id_kelas)
JOIN tingkat USING(id_tingkat)
JOIN program_keahlian USING(id_program_keahlian) WHERE no_surat = '$no_surat'");
$row_siswa = mysqli_fetch_assoc($query_siswa);



// mengambil data wakasek kesiswaan dari database
$waka_kesiswaan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_pengguna FROM guru WHERE jabatan = 'Waka Kesiswaan' AND aktif = 'Y'"))['nama_pengguna'];

// mengambil data kepala sekolah dari database
$kepala_sekolah = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_pengguna FROM guru WHERE jabatan = 'Kepala Sekolah' AND aktif = 'Y'"))['nama_pengguna'];



// buat array bulan (berfungsi untuk mengubah angka bulan menjadi nama bulan, contoh : 2 menjadi Februari)
$bulan_indo = ["", "Januari", "Pebruari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];


// mengubah format tanggal dari database menjadi format tanggal bulan indonesia
$tanggal = explode("-", $row_siswa['tanggal_pembuatan_surat']);
$tanggal_cetak_surat = $tanggal[2] ." ". $bulan_indo[(int)$tanggal[1]] . " " . $tanggal[0];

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
        <img src="/Poin_Pelanggaran_Siswa_XIIRPL4/gambar/kop.jpg" alt="kepala surat" width="100%">
    </div>
    <br>

    <div class="title">
        <u style="text-underline-offset: 3px;">KETERANGAN PINDAH SEKOLAH</u><br>
        <?=$no_surat?>
    </div>
    <br> 
    <div class="content">
        <p>Yang bertandatangan di bawah ini Kepala SMK TI BALI GLOBAL Denpasar, kecamatan Denpasar Selatan, Kota Denpasar, Provinsi Bali, Menerangkan bahwa :</p>
        
        <div class="indent">
            <div class="form-row">
                <div class="label">Nama Siswa</div>
                <div class="separator">:</div>
                <!-- mengambil data siswa dari database line: 16 -->
                <div class="field"><?php echo $row_siswa['nama_siswa']; ?></div>
            </div>
            <div class="form-row">
                <div class="label">Kelas/Program</div>
                <div class="separator">:</div>
                <!-- mengambil data siswa dari database line: 16 join ke kelas, tingkat, program_keahlian -->
                <div class="field"><?php echo $row_siswa['tingkat'] . ' ' . $row_siswa['program_keahlian'] . ' ' . $row_siswa['rombel'] ?></div>
            </div>
            <div class="form-row">
                <div class="label">NIS</div>
                <div class="separator">:</div>
                <!-- mengambil data nis siswa dari database line: 16 -->
                <div class="field"><?php echo $row_siswa['nis']; ?></div>
            </div>
            <div class="form-row">
                <div class="label">Jenis Kelamin</div>
                <div class="separator">:</div>
                <!-- mengambil data jenis kelamin siswa dari database line: 16 -->
                <div class="field"><?php echo $row_siswa['jenis_kelamin']; ?></div>
            </div>
            <div class="form-row">
                <div class="label">Alamat</div>
                <div class="separator">:</div>
                <!-- mengambil data alamat siswa dari database line: 16 -->
                <div class="field"><?php echo $row_siswa['alamat']; ?></div>
            </div>
        </div>

        <p>
            Sesuai dengan surat permohonan pindah sekolah dari Orang Tua/Wali siswa
        </p>

        <div class="indent">
            <div class="form-row">
                <div class="label">Nama</div>
                <div class="separator">:</div>
                <!-- menampilkan nama orang tua dari halaman add_pindah_sekolah line : 11 -->
                <div class="field"><?php echo $row_siswa['nama_ortu']; ?></div>
            </div>
            <div class="form-row">
                <div class="label">Alamat</div>
                <div class="separator">:</div>  
                <!-- menampilkan alamat_ortu dari halaman add_pindah_sekolah line : 12 -->
                <div class="field"><?php echo $row_siswa['alamat_ortu']; ?></div>
            </div>
        </div>

        <p>
            Telah mengajukan surat permohonan pindah ke <?php echo $row_siswa['sekolah_tujuan']; ?>, dengan alasan <?php echo $row_siswa['alasan_pindah']; ?> dan untuk kelengkapan administrasi sudah diselesaikan. <br>
            Demikian surat pindah ini dibuat untuk dipergunakan sebagaimana mestinya.
        </p>
        <br>

        <div class="signature-section">
            <div class="sig-block"></div>
            <div class="sig-block sig-right">
                <div>Denpasar, <?php echo $tanggal_cetak_surat; ?></div>
                <div>
                    Kepala SMK TI Bali Global Denpasar
                </div>
                <!-- menampilkan nama kepala sekolah dari database tabel guru line : 29 -->
                <div class="sig-name-plain"><?=$kepala_sekolah?></div>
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

