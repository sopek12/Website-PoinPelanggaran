<?php
// Menentukan path utama proyek agar mudah memanggil file lain
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menyertakan file konfigurasi database
include ROOTPATH . "/config/config.php";

// Mengecek apakah permintaan berasal dari metode POST (bukan GET)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $action = $_POST['action'];
    $kode_guru = $_POST['kode_guru'];
    
    // Proses tambah data guru
    if($action == 'add'){
        $nama_guru = $_POST['nama_guru'];
        $username = $_POST['username'];
        $jabatan = $_POST['jabatan'];
        $telp = $_POST['telp'];
        $password_input = password_hash("Guru12345*!", PASSWORD_DEFAULT);
        $role = $_POST["role"];
        
        $query = mysqli_query($conn, "INSERT INTO guru (kode_guru, nama_pengguna, role, username, password, aktif, jabatan, telp) VALUES ('$kode_guru', '$nama_guru', '$role', '$username', '$password_input', 'Y', '$jabatan', '$telp')");
        if($query){
            header("Location: ../pages/guru/list.php");
        }else{
            echo "Gagal Menambah Data Guru";
        }
    }
    
    // Proses edit data guru
    if($action == 'edit'){
        $nama_guru = filter_var($_POST['nama_guru'], FILTER_SANITIZE_STRING);
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $jabatan = filter_var($_POST['jabatan'], FILTER_SANITIZE_STRING);
        $telp = filter_var($_POST['telp'], FILTER_SANITIZE_STRING);
        $role = filter_var($_POST['role'], FILTER_SANITIZE_STRING);
        $aktif = $_POST['aktif'] === 'Y' ? 'Y' : 'N';
        $password = $_POST['password'];

        if (!empty($password)) {
            // Jika password diisi, update dengan password baru
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $query = mysqli_query($conn, "UPDATE guru SET nama_pengguna='$nama_guru', role='$role', username='$username', password='$password_hash', aktif='$aktif', jabatan='$jabatan', telp='$telp' WHERE kode_guru='$kode_guru'");
        } else {
            // Jika password kosong, jangan ubah passwordnya
            $query = mysqli_query($conn, "UPDATE guru SET nama_pengguna='$nama_guru', role='$role', username='$username', aktif='$aktif', jabatan='$jabatan', telp='$telp' WHERE kode_guru='$kode_guru'");
        }

        if($query){
            header("Location: /Poin_Pelanggaran_Siswa_XIIRPL4/pages/guru/list.php");
        }else{
            echo "Gagal Mengubah Data Guru";
        }
    }

}
?>