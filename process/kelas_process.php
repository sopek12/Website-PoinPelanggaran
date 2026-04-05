<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";

$action = $_POST['action'] ?? '';

if ($action == 'add') {
    $id_tingkat = mysqli_real_escape_string($conn, $_POST['id_tingkat']);
    $id_program_keahlian = mysqli_real_escape_string($conn, $_POST['id_program_keahlian']);
    $rombel = mysqli_real_escape_string($conn, $_POST['rombel']);
    $kode_guru = mysqli_real_escape_string($conn, $_POST['kode_guru']);

    $query = "INSERT INTO kelas (id_tingkat, id_program_keahlian, rombel, kode_guru) 
              VALUES ('$id_tingkat', '$id_program_keahlian', '$rombel', '$kode_guru')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data Kelas berhasil ditambahkan.'); window.location.href='/Poin_Pelanggaran_Siswa_XIIRPL4/pages/kelas/list.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!'); window.history.back();</script>";
    }
} elseif ($action == 'edit') {
    $id_kelas = mysqli_real_escape_string($conn, $_POST['id_kelas']);
    $id_tingkat = mysqli_real_escape_string($conn, $_POST['id_tingkat']);
    $id_program_keahlian = mysqli_real_escape_string($conn, $_POST['id_program_keahlian']);
    $rombel = mysqli_real_escape_string($conn, $_POST['rombel']);
    $kode_guru = mysqli_real_escape_string($conn, $_POST['kode_guru']);

    $query = "UPDATE kelas SET id_tingkat='$id_tingkat', id_program_keahlian='$id_program_keahlian', rombel='$rombel', kode_guru='$kode_guru' WHERE id_kelas='$id_kelas'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data Kelas berhasil diubah.'); window.location.href='/Poin_Pelanggaran_Siswa_XIIRPL4/pages/kelas/list.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data!'); window.history.back();</script>";
    }

} elseif ($action == 'delete') {
    $id_kelas = mysqli_real_escape_string($conn, $_POST['id']);
    
    // Cek apakah ada siswa yang masih terdaftar di kelas ini
    $cek_siswa = mysqli_query($conn, "SELECT COUNT(*) as total FROM siswa WHERE id_kelas='$id_kelas'");
    $total_siswa = mysqli_fetch_assoc($cek_siswa)['total'];

    if ($total_siswa > 0) {
        echo "<script>alert('GAGAL MENGHAPUS! Kelas ini tidak bisa dihapus karena masih ada "."$total_siswa"." data siswa yang terdaftar di dalamnya. Silahkan pindahkan atau hapus siswa tersebut terlebih dahulu.'); window.location.href='/Poin_Pelanggaran_Siswa_XIIRPL4/pages/kelas/list.php';</script>";
    } else {
        $query = "DELETE FROM kelas WHERE id_kelas = '$id_kelas'";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Data Kelas berhasil dihapus.'); window.location.href='/Poin_Pelanggaran_Siswa_XIIRPL4/pages/kelas/list.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data! Pastikan kelas tidak sedang dipakai.'); window.history.back();</script>";
        }
    }
}
?>
