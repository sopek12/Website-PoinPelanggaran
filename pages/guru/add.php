<?php
// Menentukan lokasi folder utama proyek di server
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menghubungkan ke file konfigurasi (koneksi database)
include ROOTPATH . "/config/config.php";

// Menyertakan file header (biasanya berisi tampilan atas halaman dan koneksi dasar)
include ROOTPATH . "/includes/header.php";
?>

<div class="glass-panel" style="max-width: 500px; margin: 40px auto; padding: 40px;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 30px;">Tambah Data Guru</h2>

    <!-- Form untuk mengirim data guru baru ke file proses -->
    <form action="/Poin_Pelanggaran_Siswa_XIIRPL4/process/guru_process.php" method="POST">
        <!-- Menyembunyikan input action agar file proses tahu ini adalah aksi 'add' -->
        <input type="hidden" name="action" value="add" />
        
        <?php
        // Mengambil kode guru terakhir
        $result = mysqli_query($conn, "SELECT kode_guru FROM guru ORDER BY kode_guru DESC LIMIT 1");
        $row = mysqli_fetch_assoc($result);
        $kode_guru = $row['kode_guru'];
        $kode_guru = explode(".", $kode_guru);
        $kode_guru = str_pad($kode_guru[1] + 1, 3, "0", STR_PAD_LEFT);
        ?>

        <div class="form-group">
            <label>Kode Guru</label>
            <input type="text" name="kode_guru" autocomplete="off" value="0021.<?=$kode_guru?>" required readonly style="opacity: 0.6; cursor: not-allowed;"/>
        </div>

        <div class="form-group">
            <label>Nama Guru</label>
            <input type="text" name="nama_guru" autocomplete="off" required placeholder="Masukkan Nama Lengkap"/>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" autocomplete="off" required placeholder="Buat Username"/>
        </div>

        <div class="form-group">
            <label>Jabatan</label>
            <select name="jabatan" required>
                <option value="" disabled selected>Pilih Jabatan</option>
                <option value="Guru Mapel">Guru Mapel</option>
                <option value="Kepala Sekolah">Kepala Sekolah</option>
                <option value="Waka Kurikulum">Waka Kurikulum</option>
                <option value="Waka Kesiswaan">Waka Kesiswaan</option>
                <option value="Waka Sarana Prasarana">Waka Sarana Prasarana</option>
                <option value="Waka Humas">Waka Humas</option>
                <option value="Komka AN">Komka AN</option>
                <option value="Komka RPL">Komka RPL</option>
                <option value="Komka DKV">Komka DKV</option>
                <option value="Komka TKJ">Komka TKJ</option>
                <option value="Komka BD">Komka BD</option>
                <option value="Guru BK XII">Guru BK XII</option>
                <option value="Guru BK XI">Guru BK XI</option>
                <option value="Guru BK X">Guru BK X</option>                            
            </select>
        </div>

        <div class="form-group">
            <label>Telepon</label>
            <input type="number" name="telp" autocomplete="off" required placeholder="Contoh: 081234567890"/>
        </div>

        <div class="form-group">
            <label>Role Akses Sistem</label>
            <select name="role" required>
                <option value="" disabled selected>Pilih Role</option>
                <option value="guru">Guru Biasa & Wali Kelas</option>
                <option value="bk">Guru BK / Wakil Kepala / Kepsek</option>
            </select>
        </div>

        <div class="form-group" style="margin-top: 35px; margin-bottom: 0;">
            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.05rem;">+ Tambah Data Guru</button>
        </div>
    </form>
</div>

<?php
// Menyertakan file footer (biasanya berisi bagian bawah halaman)
include ROOTPATH . "/includes/footer.php";
?>

<!-- 
    🧠 Penjelasan Singkat:
	•	File ini digunakan untuk menampilkan form tambah guru.
	•	Setelah pengguna mengisi data guru, data akan dikirim ke /Poin_Pelanggaran_Siswa_XIIRPL4/process/guru_process.php menggunakan metode POST.
	•	File header dan footer dipakai agar tampilan halaman tetap konsisten di seluruh situs. 
-->