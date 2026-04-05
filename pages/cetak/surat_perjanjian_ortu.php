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
        $cek_data = mysqli_query($conn, "SELECT id_pelanggaran_siswa, perjanjian_orang_tua.tanggal FROM perjanjian_orang_tua JOIN pelanggaran_siswa USING(id_pelanggaran_siswa) WHERE nis = '$nis' AND id_pelanggaran_siswa = '$id_pelanggaran_siswa[id_pelanggaran_siswa]'");
        if(mysqli_num_rows($cek_data) == 0){
            echo "<script>alert('Siswa melakukan pelanggaran baru, silahkan cetak surat lagi, dengan memilih nis " . $nis . "'); window.location.href = '/Poin_Pelanggaran_Siswa_XIIRPL4/pages/cetak/add_perjanjian_ortu.php';</script>";
            exit;
        }
    }


}else{
    // mengambil nis siswa, nama orang tua, tempat lahir orang tua, pekerjaan orang tua, alamat orang tua, dan nomor telepon orang tua dari file add_perjanjian_siswa.php (dikirim dari file add_perjanjian_siswa.php menggunakan method POST)
    $raw_nis = $_POST['nis'];
$nis = explode(" - ", $raw_nis)[0];
$nis = trim($nis);
    $nama_ortu = $_POST['nama_ortu'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $pekerjaan = $_POST['pekerjaan'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];
    $id_ortu_wali = $_POST['id_ortu_wali'];
    $orang_tua = $_POST['orang_tua'];


    if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pelanggaran_siswa WHERE nis = '$nis'")) == 0){
        echo "<script>alert('Data siswa belum memiliki data pelanggaran ðŸ‘'); window.location.href = '/Poin_Pelanggaran_Siswa_XIIRPL4/pages/cetak/add_perjanjian_ortu.php';</script>";
        exit;
    }



    // update data ortu/wali jika tidak ada di database atau data baru diinput
    $orang_tua = $_POST['orang_tua'];
    $id_ortu_wali = $_POST['id_ortu_wali'];
    if($orang_tua == "ayah"){
        $update_ortu = mysqli_query($conn, "UPDATE ortu_wali SET ayah = '$nama_ortu', pekerjaan_ayah = '$pekerjaan', alamat_ayah = '$alamat', no_telp_ayah = '$no_telp', tanggal_lahir_ayah = '$tanggal_lahir', tempat_lahir_ayah = '$tempat_lahir' WHERE id_ortu_wali = '$id_ortu_wali'");
    }else if($orang_tua == "ibu"){
        $update_ortu = mysqli_query($conn, "UPDATE ortu_wali SET ibu = '$nama_ortu', pekerjaan_ibu = '$pekerjaan', alamat_ibu = '$alamat', no_telp_ibu = '$no_telp', tanggal_lahir_ibu = '$tanggal_lahir', tempat_lahir_ibu = '$tempat_lahir' WHERE id_ortu_wali = '$id_ortu_wali'");
    }else{
        $update_ortu = mysqli_query($conn, "UPDATE ortu_wali SET wali = '$nama_ortu', pekerjaan_wali = '$pekerjaan', alamat_wali = '$alamat', no_telp_wali = '$no_telp', tanggal_lahir_wali = '$tanggal_lahir', tempat_lahir_wali = '$tempat_lahir' WHERE id_ortu_wali = '$id_ortu_wali'");
    }








    // Set zona waktu ke WITA (waktu Bali)
    date_default_timezone_set('Asia/Makassar'); 
    $tanggal = date("Y-m-d H:i:s");

    // mengambil data tingkat kelas
    $data_siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tingkat FROM siswa JOIN kelas USING(id_kelas) JOIN tingkat USING(id_tingkat) WHERE nis = '$nis'"));
    $tingkat = $data_siswa['tingkat'];










    // insert data ke database tabel perjanjian_orang_tua
    $pelanggaran_siswa = mysqli_query($conn, "SELECT id_pelanggaran_siswa FROM pelanggaran_siswa WHERE nis = '$nis'");
    while($id_pelanggaran_siswa = mysqli_fetch_assoc($pelanggaran_siswa)){

        // cek apakah data sudah ada
        $cek_data = mysqli_query($conn, "SELECT id_pelanggaran_siswa, perjanjian_orang_tua.tanggal FROM perjanjian_orang_tua JOIN pelanggaran_siswa USING(id_pelanggaran_siswa) WHERE nis = '$nis' AND id_pelanggaran_siswa = '$id_pelanggaran_siswa[id_pelanggaran_siswa]'");
        if(mysqli_num_rows($cek_data) > 0){
            continue;
        }else{
            $insert_perjanjian = mysqli_query($conn, "INSERT INTO perjanjian_orang_tua VALUES (NULL, '$tanggal', '$id_pelanggaran_siswa[id_pelanggaran_siswa]', 'Masih Proses', NULL, '$tingkat', '$nama_ortu', '$pekerjaan', '$alamat', '$no_telp')");
        }
    }
}






// mengambil data siswa dari database untuk menampilkan di surat perjanjian orang tua/wali di bawah ini
$query_perjanjian = mysqli_query($conn, "SELECT perjanjian_orang_tua.tanggal, perjanjian_orang_tua.nama_ortu, tanggal_lahir_ayah, tanggal_lahir_ibu, tanggal_lahir_wali, tempat_lahir_ayah, tempat_lahir_ibu, tempat_lahir_wali, perjanjian_orang_tua.pekerjaan_ortu, perjanjian_orang_tua.alamat_ortu, perjanjian_orang_tua.no_telp_ortu, siswa.nama_siswa, siswa.nis, kelas.rombel, program_keahlian.program_keahlian, tingkat.tingkat, id_ortu_wali FROM perjanjian_orang_tua
JOIN pelanggaran_siswa USING(id_pelanggaran_siswa)
JOIN siswa USING(nis)
JOIN ortu_wali USING(id_ortu_wali)
JOIN kelas USING(id_kelas)
JOIN tingkat USING(id_tingkat)
JOIN program_keahlian USING(id_program_keahlian)
WHERE nis = '$nis' ORDER BY id_perjanjian_ortu DESC");
$row_ortu_wali = mysqli_fetch_assoc($query_perjanjian);


// buat array bulan (berfungsi untuk mengubah angka bulan menjadi nama bulan, contoh : 2 menjadi Februari)
$bulan_indo = ["", "Januari", "Pebruari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];


// mengubah format tanggal dari database menjadi format tanggal bulan indonesia
$tanggal = explode(" ", $row_ortu_wali['tanggal']);
$tanggal = explode("-", $tanggal[0]);
$tanggal_cetak_perjanjian = $tanggal[2] ." ". $bulan_indo[(int)$tanggal[1]] . " " . $tanggal[0];


// hitung tanggal 3 bulan dari sekarang
$tgl_target = strtotime("+3 months");
// ambil 3 bulan dari sekarang
$bulan = $bulan_indo[date("n", $tgl_target)] . " " . date("Y", $tgl_target);




//ubah format tanggal lahir
$id_ortu_wali = $row_ortu_wali['id_ortu_wali'];
$tanggal_lahir = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tanggal_lahir_$orang_tua AS tanggal_lahir FROM ortu_wali WHERE id_ortu_wali = '$id_ortu_wali'"))['tanggal_lahir'];
$tanggal_lahir = explode("-", $tanggal_lahir);
$tanggal_lahir_ortu = $tanggal_lahir[2] ." ". $bulan_indo[(int)$tanggal_lahir[1]] . " " . $tanggal_lahir[0];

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

    <div class="title">SURAT PERNYATAAN ORANG TUA</div>
    <br> 
    <div class="content">
        <p>Yang bertandatangan di bawah ini orang tua/wali siswa SMK TI Bali Global Denpasar :</p>
        
        <div class="indent">
            <div class="form-row">
                <div class="label">Nama</div>
                <div class="separator">:</div>
                <div class="field"><?=$row_ortu_wali['nama_ortu']?></div>
            </div>
            <div class="form-row">
                <div class="label">Tempat/ tanggal Lahir</div>
                <div class="separator">:</div>
                <div class="field"><?=$row_ortu_wali['tempat_lahir_'.$orang_tua]?>/ <?=$tanggal_lahir_ortu?></div>
            </div>
            <div class="form-row">
                <div class="label">Pekerjaan</div>
                <div class="separator">:</div>
                <div class="field"><?=$row_ortu_wali['pekerjaan_ortu']?></div>
            </div>
            <div class="form-row">
                <div class="label">Alamat Rumah</div>
                <div class="separator">:</div>
                <div class="field"><?=$row_ortu_wali['alamat_ortu']?></div>
            </div>
            <div class="form-row">
                <div class="label">No. Hp./Telp.</div>
                <div class="separator">:</div>
                <div class="field"><?=$row_ortu_wali['no_telp_ortu']?></div>
            </div>
        </div>
        <br> 
        <br> 

        <!-- menampilkan isi surat perjanjian orang tua/wali dengan menampilkan data siswa dari hasil query database -->
        <p class="statement">
            Menyatakan memang benar sanggup membina anak kami yang bernama <b><?php echo $row_ortu_wali['nama_siswa']; ?></b>, Kelas : <b><?php echo $row_ortu_wali['tingkat'] . ' ' . $row_ortu_wali['program_keahlian'] . ' ' . $row_ortu_wali['rombel'] ?></b> untuk lebih disiplin mengikuti proses pembelajaran dan mengikuti Tata Tertib Sekolah. <br><br>
            Demikian pernyataan kami dan jika tidak sesuai dengan pernyataan diatas, anak kami dapat dikeluarkan dari sekolah ini dengan rekomendasi pindah ke SMK lain yang serumpun.
        </p>

        <div class="signature-section">
            <div class="sig-block"></div>
            <div class="sig-block sig-right">
                <!-- menampilkan tanggal hari ini dengan menggunakan bulan bahasa indonesia -->
                <div>Denpasar, <?php echo $tanggal_cetak_perjanjian ?></div>
                <div>
                    Yang membuat pernyataan<br> 
                    Orang Tua/Wali siswa
                </div>
                <!-- menampilkan nama orang tua/wali -->
                <div class="sig-name-plain"><?=$row_ortu_wali['nama_ortu']?></div>
            </div>
        </div>

        <div class="indent">
            <div class="form-row">
                <div><u>NB : <br>
                    <!-- menampilkan bulan hari ini + 3 bulan kedepan -->
                    Jika siswa tidak bisa mengikuti proses pembelajaran sampai bulan <?=$bulan?> maka <br>
                    Siswa dinyatakan mengundurkan diri.</u>
                </div>
            </div>
        </div>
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





<!-- penjelasan kode :
  File ini menerima data dari form add_perjanjian_ortu.php, menyimpan data surat perjanjian baru ke database (hanya yang belum pernah ada), lalu langsung mencetak surat perjanjian orang tua/wali ke layar lengkap dengan nama siswa, orang tua, dll. -->
