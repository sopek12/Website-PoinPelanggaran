<?php
// Menentukan path utama proyek agar mudah memanggil file lain
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menyertakan file konfigurasi database
include ROOTPATH . "/config/config.php";

// Mengecek apakah permintaan berasal dari metode POST (bukan GET)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $action = $_POST['action'];
    
    // Proses tambah data jenis pelanggaran
    if($action == 'add'){
        $pelanggaran = $_POST['nama_pelanggaran'];
        $poin = $_POST['poin'];
        
        $query = mysqli_query($conn, "INSERT INTO jenis_pelanggaran (jenis, poin) VALUES ('$pelanggaran', '$poin')");
        if($query){
            echo "<script>alert('Berhasil Menambah Data Jenis Pelanggaran'); window.location.href = '../pages/jenis_pelanggaran/list.php';</script>";
        }else{
            echo "<script>alert('Gagal Menambah Data Jenis Pelanggaran'); window.location.href = '../pages/jenis_pelanggaran/add.php';</script>";
        }
    } elseif ($action == 'edit') {
        $id_jenis_pelanggaran = $_POST['id_jenis_pelanggaran'];
        $pelanggaran = $_POST['nama_pelanggaran'];
        $poin = $_POST['poin'];
        
        $query = mysqli_query($conn, "UPDATE jenis_pelanggaran SET jenis='$pelanggaran', poin='$poin' WHERE id_jenis_pelanggaran='$id_jenis_pelanggaran'");
        if($query){
            echo "<script>alert('Berhasil Mengubah Data Jenis Pelanggaran'); window.location.href = '/Poin_Pelanggaran_Siswa_XIIRPL4/pages/jenis_pelanggaran/list.php';</script>";
        }else{
            echo "<script>alert('Gagal Mengubah Data Jenis Pelanggaran'); window.history.back();</script>";
        }

    } elseif ($action == 'delete') {
        $id_jenis_pelanggaran = filter_var($_POST['id'], FILTER_SANITIZE_STRING);

        // Sebelum menghapus, kita amankan database dari fatal error Foreign Key.
        // Jika ada anak yang sudah pernah tercatat melakukan jenis pelanggaran ini, database akan error jika jenis pelanggaran ini dihapus.
        $cek_riwayat = mysqli_query($conn, "SELECT COUNT(*) as total FROM pelanggaran_siswa WHERE id_jenis_pelanggaran='$id_jenis_pelanggaran'");
        $total_riwayat = mysqli_fetch_assoc($cek_riwayat)['total'];

        if ($total_riwayat > 0) {
            echo "<script>alert('GAGAL MENGHAPUS! Jenis pelanggaran ini sudah memiliki "."$total_riwayat"." riwayat data siswa. Hapus riwayat siswanya terlebih dahulu jika ingin menghapus pengaturan jenis pelanggaran ini.'); window.location.href = '/Poin_Pelanggaran_Siswa_XIIRPL4/pages/jenis_pelanggaran/list.php';</script>";
        } else {
            $query = mysqli_query($conn, "DELETE FROM jenis_pelanggaran WHERE id_jenis_pelanggaran='$id_jenis_pelanggaran'");
            if($query){
                echo "<script>alert('Berhasil Menghapus Data Jenis Pelanggaran'); window.location.href = '/Poin_Pelanggaran_Siswa_XIIRPL4/pages/jenis_pelanggaran/list.php';</script>";
            }else{
                echo "<script>alert('Gagal Menghapus Data Jenis Pelanggaran'); window.history.back();</script>";
            }
        }
    }

}
?>