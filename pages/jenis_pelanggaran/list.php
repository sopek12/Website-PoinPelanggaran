<?php
// Menentukan lokasi root folder proyek di server
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menghubungkan ke file konfigurasi (koneksi database)
include ROOTPATH . "/config/config.php";

// Menyertakan tampilan header (bagian atas halaman)
include ROOTPATH . "/includes/header.php";

// Mengambil semua data jenis pelanggaran dari tabel 'jenis_pelanggaran'
$result = mysqli_query($conn, "SELECT * FROM jenis_pelanggaran");
?>

<!-- Bagian tampilan daftar jenis pelanggaran --> 
    <div class="glass-panel" style="margin-top: 30px; padding: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 10px;">
            <h2 style="margin: 0; color: var(--primary);">Data Jenis Pelanggaran</h2>
            
            <!-- Tombol untuk menuju halaman tambah data -->
            <a href="add.php" class="btn btn-primary" style="color: #fff; text-decoration: none;">+ Tambah Data</a>
        </div>

        <div class="modern-table-container">
            <!-- Membuat tabel untuk menampilkan daftar jenis pelanggaran -->
            <table class="modern-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="65%">Jenis Pelanggaran</th>
                        <th width="10%">Point</th>
                        <th style="text-align: center; width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Variabel untuk nomor urut
                    $no = 1;

                    // Menampilkan semua data dari hasil query
                    while ($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <!-- Menampilkan nomor urut -->
                        <td style="font-weight: 500; color: var(--text-muted);"><?= $no++?></td>
                        <!-- Menampilkan data, fungsi dari htmlspecialchars() untuk memfilter data agar aman dari XSS -->
                        <td style="font-weight: 600; font-size: 1.05rem;"><?= htmlspecialchars($row['jenis']) ?></td>
                        <td>
                            <div style="background: rgba(255,255,255,0.05); border: 1px solid var(--surface-border); display: inline-block; padding: 4px 12px; border-radius: 8px; font-weight: bold; color: var(--warning);">
                                <?= htmlspecialchars($row['poin']) ?>
                            </div>
                        </td>
                        <td align="center">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="edit.php?id=<?= $row['id_jenis_pelanggaran'] ?>" class="btn" style="background: var(--warning); color: #fff; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem;">Edit</a>
                                
                                <form action="/Poin_Pelanggaran_Siswa_XIIRPL4/process/jenis_pelanggaran_process.php" method="post" style="margin: 0;"
                                    onsubmit="return confirm('Ingin Menghapus data <?= htmlspecialchars($row['jenis'], ENT_QUOTES) ?>?')">
                                    <!-- Kirim id dan action ke file proses -->
                                    <input type="hidden" name="id" value="<?= $row['id_jenis_pelanggaran'] ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button class="btn" type="submit" style="background: var(--danger); color: #fff; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

<?php 
// Menyertakan bagian footer (penutup halaman)
include "../../includes/footer.php"; 
?>
