<?php
// Menentukan lokasi folder utama proyek di server
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menghubungkan ke file konfigurasi (koneksi database)
include ROOTPATH . "/config/config.php";

// Menyertakan file header
include ROOTPATH . "/includes/header.php";
?>

<div class="glass-panel" style="max-width: 500px; margin: 40px auto; padding: 40px;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 30px;">Tambah Data Kelas</h2>

    <!-- Form untuk mengirim data kelas baru ke file proses -->
    <form action="/Poin_Pelanggaran_Siswa_XIIRPL4/process/kelas_process.php" method="POST">
        <!-- Menyembunyikan input action agar file proses tahu ini adalah aksi 'add' -->
        <input type="hidden" name="action" value="add" />

        <div class="form-group">
            <label>Tingkat (Kelas)</label>
            <select name="id_tingkat" required>
                <option value="" disabled selected>Pilih Tingkat</option>
                <?php
                $q_tingkat = mysqli_query($conn, "SELECT * FROM tingkat ORDER BY tingkat ASC");
                while($rt = mysqli_fetch_assoc($q_tingkat)){
                    echo '<option value="'.$rt['id_tingkat'].'">'.htmlspecialchars($rt['tingkat']).'</option>';
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Program Keahlian</label>
            <select name="id_program_keahlian" required>
                <option value="" disabled selected>Pilih Program Keahlian</option>
                <?php
                $q_prog = mysqli_query($conn, "SELECT * FROM program_keahlian ORDER BY program_keahlian ASC");
                while($rp = mysqli_fetch_assoc($q_prog)){
                    echo '<option value="'.$rp['id_program_keahlian'].'">'.htmlspecialchars($rp['program_keahlian']).' ('.htmlspecialchars($rp['deskripsi']).')</option>';
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Rombongan Belajar (Rombel)</label>
            <input type="number" name="rombel" autocomplete="off" required placeholder="Contoh Angka: 1, 2, atau 3"/>
        </div>

        <div class="form-group">
            <label>Wali Kelas</label>
            <select name="kode_guru" required>
                <option value="" disabled selected>Pilih Wali Kelas</option>
                <?php
                $q_guru = mysqli_query($conn, "SELECT kode_guru, nama_pengguna FROM guru ORDER BY nama_pengguna ASC");
                while($rg = mysqli_fetch_assoc($q_guru)){
                    echo '<option value="'.htmlspecialchars($rg['kode_guru']).'">'.htmlspecialchars($rg['nama_pengguna']).'</option>';
                }
                ?>
            </select>
        </div>

        <div class="form-group" style="margin-top: 35px; margin-bottom: 0;">
            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.05rem;">+ Tambah Data</button>
        </div>
    </form>
</div>

<?php
// Menyertakan file footer
include ROOTPATH . "/includes/footer.php";
?>
