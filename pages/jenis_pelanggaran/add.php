<?php
// Menentukan lokasi folder utama proyek di server
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menghubungkan ke file konfigurasi (koneksi database)
include ROOTPATH . "/config/config.php";

// Menyertakan file header (biasanya berisi tampilan atas halaman dan koneksi dasar)
include ROOTPATH . "/includes/header.php";
?>

<div class="glass-panel" style="max-width: 500px; margin: 40px auto; padding: 40px;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 30px;">Tambah Data Jenis Pelanggaran</h2>

    <!-- Form untuk mengirim data jenis pelanggaran baru ke file proses -->
    <form action="/Poin_Pelanggaran_Siswa_XIIRPL4/process/jenis_pelanggaran_process.php" method="POST">
        <!-- Menyembunyikan input action agar file proses tahu ini adalah aksi 'add' -->
        <input type="hidden" name="action" value="add" />

        <div class="form-group">
            <label>Nama Pelanggaran</label>
            <input type="text" name="nama_pelanggaran" autocomplete="off" required placeholder="Contoh: Terlambat Masuk Sekolah"/>
        </div>

        <div class="form-group">
            <label>Poin Pelanggaran</label>
            <input type="number" name="poin" autocomplete="off" required placeholder="Bobot Poin (Contoh: 10)"/>
        </div>

        <div class="form-group" style="margin-top: 35px; margin-bottom: 0;">
            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.05rem;">+ Tambah Data</button>
        </div>
    </form>
</div>

<?php
// Menyertakan file footer (biasanya berisi bagian bawah halaman)
include ROOTPATH . "/includes/footer.php";
?>

<!-- 
    🧠 Penjelasan Singkat:
	•	File ini digunakan untuk menampilkan form tambah jenis pelanggaran.
	•	Setelah pengguna mengisi data jenis pelanggaran, data akan dikirim ke /Poin_Pelanggaran_Siswa_XIIRPL4/process/jenis_pelanggaran_process.php menggunakan metode POST.
	•	File header dan footer dipakai agar tampilan halaman tetap konsisten di seluruh situs. 
-->