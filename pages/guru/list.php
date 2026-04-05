<?php
// Menentukan lokasi root folder proyek di server
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menghubungkan ke file konfigurasi (koneksi database)
include ROOTPATH . "/config/config.php";

// Menyertakan tampilan header (bagian atas halaman)
include ROOTPATH . "/includes/header.php";

// Mengambil semua data guru dari tabel 'guru' 
$result = mysqli_query($conn, "SELECT * FROM guru WHERE aktif = 'Y'");
$result_nonaktif = mysqli_query($conn, "SELECT * FROM guru WHERE aktif = 'N'");
?>

<!-- Bagian tampilan daftar guru --> 
    <div class="glass-panel" style="margin-top: 30px; padding: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 10px;">
            <h2 style="margin: 0; color: var(--primary);">List Guru</h2>
            <a href="add.php" class="btn btn-primary" style="color: #fff; text-decoration: none;">+ Tambah Data Guru</a>
        </div>

        <div class="modern-table-container">
            <!-- Membuat tabel untuk menampilkan daftar guru -->
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Guru</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Jabatan</th>
                        <th>Telepon</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Variabel untuk nomor urut
                    $no = 1;

                    // Menampilkan semua data guru dari hasil query
                    while ($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <!-- Menampilkan nomor urut -->
                        <td><?= $no++?></td>
                        <!-- Menampilkan data guru, fungsi dari htmlspecialchars() untuk memfilter data agar aman dari XSS -->
                        <td style="font-weight: 600;"><?= htmlspecialchars($row['kode_guru']) ?></td>
                        <td><?= htmlspecialchars($row['nama_pengguna']) ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['jabatan']) ?></td>
                        <td><?= htmlspecialchars($row['telp']) ?></td>
                        <!-- Tombol edit untuk ubah data guru -->
                        <td align="center">
                            <a href="edit.php?kode_guru=<?= $row['kode_guru'] ?>" class="btn" style="background: var(--warning); color: #fff; padding: 8px 16px; border-radius: 6px; font-size: 0.9rem;">Edit</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="glass-panel" style="margin-top: 40px; padding: 30px;">
        <div style="margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 10px;">
            <h2 style="margin: 0; color: var(--text-muted);">List Guru Non-Aktif</h2>
        </div>

        <div class="modern-table-container">
            <!-- Membuat tabel untuk menampilkan daftar guru Non-Aktif -->
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Guru</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Jabatan</th>
                        <th>Telepon</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Variabel untuk nomor urut
                    $no = 1;

                    // Menampilkan semua data guru dari hasil query
                    while ($row = mysqli_fetch_assoc($result_nonaktif)){ ?>
                    <tr>
                        <!-- Menampilkan nomor urut -->
                        <td><?= $no++?></td>
                        <!-- Menampilkan data guru, fungsi dari htmlspecialchars() untuk memfilter data agar aman dari XSS -->
                        <td style="font-weight: 600; color: var(--text-muted);"><?= htmlspecialchars($row['kode_guru']) ?></td>
                        <td style="color: var(--text-muted);"><?= htmlspecialchars($row['nama_pengguna']) ?></td>
                        <td style="color: var(--text-muted);"><?= htmlspecialchars($row['username']) ?></td>
                        <td style="color: var(--text-muted);"><?= htmlspecialchars($row['jabatan']) ?></td>
                        <td style="color: var(--text-muted);"><?= htmlspecialchars($row['telp']) ?></td>
                        <!-- Tombol edit untuk ubah data guru -->
                        <td align="center">
                            <a href="edit.php?kode_guru=<?= $row['kode_guru'] ?>" class="btn" style="background: var(--surface-border); color: var(--text-main); padding: 8px 16px; border-radius: 6px; font-size: 0.9rem;">Edit</a>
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