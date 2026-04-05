<?php
// Menentukan lokasi folder utama proyek di server
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menghubungkan ke file konfigurasi (koneksi database)
include ROOTPATH . "/config/config.php";

// Menyertakan file header (biasanya berisi tampilan atas halaman dan koneksi dasar)
include ROOTPATH . "/includes/header.php";
?>

<!-- Membuat tampilan form untuk menambah data jenis pelanggaran -->
<div class="glass-panel" style="max-width: 500px; margin: 40px auto; padding: 40px;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 30px;">Input Pelanggaran Siswa</h2>

    <!-- form input data pelanggaran siswa-->
    <form action="/Poin_Pelanggaran_Siswa_XIIRPL4/process/pelanggaran_process.php" method="post">
        <!-- Menyembunyikan input action agar file proses tahu ini adalah aksi 'add' -->
        <input type="hidden" name="action" value="add" />

        <div class="form-group">
            <label>Nomor Induk Siswa (NIS)</label>
            <!-- datalist ini berfungsi untuk menampilkan data nis dan nama siswa yang akan dipilih -->
            <datalist id="nis" name="nis">
                <?php 
                $result = mysqli_query($conn, "SELECT nis, nama_siswa FROM siswa");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . htmlspecialchars($row['nis']) . "'>" . htmlspecialchars($row['nis']) . " - " . htmlspecialchars($row['nama_siswa']) . "</option>";
                }
                ?>
            </datalist>
            <!-- input ini berfungsi untuk menampilkan data nis dan nama siswa yang akan dipilih -->
            <input type="text" name="nis" value="<?php echo isset($_POST['nis']) ? htmlspecialchars($_POST['nis']) : ''; ?>" list="nis" placeholder="Pilih atau Ketik NIS / Nama" required autocomplete="off">
        </div>

        <div class="form-group">
            <label>Jenis Pelanggaran</label>
            <!-- datalist ini berfungsi untuk menampilkan data jenis pelanggaran dan poin yang akan dipilih -->
            <datalist id="jenis_pelanggaran" name="jenis_pelanggaran">
            <?php 
            $result = mysqli_query($conn, "SELECT * FROM jenis_pelanggaran");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . htmlspecialchars($row['jenis']) . "'> + ". htmlspecialchars($row['poin']) . " poin</option>";
            }
            ?>
            </datalist>
            <!-- input ini berfungsi untuk menampilkan data jenis pelanggaran dan poin yang akan dipilih -->
            <input type="text" name="jenis_pelanggaran" value="<?php echo isset($_POST['jenis']) ? htmlspecialchars($_POST['jenis']) : ''; ?>" list="jenis_pelanggaran" placeholder="Pilih atau Ketik Jenis Pelanggaran" required autocomplete="off">
        </div>

        <div class="form-group">
            <label>Keterangan / Catatan Khusus</label>
            <!-- input ini berfungsi untuk menyimpan data keterangan -->
            <textarea name="keterangan" required placeholder="Tambahkan rincian / detail pelanggaran..." style="min-height: 100px; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); width: 100%;"></textarea>
        </div>

        <div class="form-group" style="margin-top: 35px; margin-bottom: 0;">
            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.05rem;">Simpan Data Pelanggaran</button>
        </div>
    </form>
</div>

<?php
// Menyertakan file footer (biasanya berisi bagian bawah halaman)
include ROOTPATH . "/includes/footer.php";
?>

<!-- 
    ðŸ§  Penjelasan Singkat:
	â€¢	File ini digunakan untuk menampilkan form tambah pelanggaran siswa.
	â€¢	Setelah pengguna mengisi data pelanggaran siswa, data akan dikirim ke /Poin_Pelanggaran_Siswa_XIIRPL4/process/pelanggaran_process.php menggunakan metode POST.
	â€¢	File header dan footer dipakai agar tampilan halaman tetap konsisten di seluruh situs. 
-->
