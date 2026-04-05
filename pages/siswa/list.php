<?php
// Pengecekan role user, jika siswa maka tidak bisa mengakses halaman ini
if($_COOKIE['role'] == 'siswa'){
    echo "<script>alert('anda tidak memiliki akses');window.location.href='/Poin_Pelanggaran_Siswa_XIIRPL4/pages/dashboard.php';</script>";
}

// Menentukan lokasi root folder proyek di server
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menghubungkan ke file konfigurasi (koneksi database)
include ROOTPATH . "/config/config.php";

// Menyertakan tampilan header (bagian atas halaman)
include ROOTPATH . "/includes/header.php";

// Mengambil semua data siswa dari tabel 'Siswa' JOIN 'Ortu_Wali', 'Kelas', 'Tingkat', 'Program_Keahlian', 'Guru'
$result = mysqli_query($conn, "SELECT * FROM siswa 
JOIN ortu_wali USING(id_ortu_wali)
JOIN kelas USING(id_kelas)
JOIN tingkat USING(id_tingkat)
JOIN program_keahlian USING(id_program_keahlian)
JOIN guru USING(kode_guru)");

// Prep data Guru BK untuk efisiensi
$guru_bk_data = [];
$q_bk_all = mysqli_query($conn, "SELECT jabatan, nama_pengguna FROM guru WHERE role='bk' AND aktif='Y'");
while ($bk = mysqli_fetch_assoc($q_bk_all)) {
    if ($bk['jabatan'] == 'Guru BK XII') $guru_bk_data['XII'] = $bk['nama_pengguna'];
    if ($bk['jabatan'] == 'Guru BK XI') $guru_bk_data['XI'] = $bk['nama_pengguna'];
    if ($bk['jabatan'] == 'Guru BK X') $guru_bk_data['X'] = $bk['nama_pengguna'];
}
?>

<!-- Bagian tampilan daftar siswa --> 
    <div class="glass-panel" style="margin-top: 30px; padding: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 10px;">
            <h2 style="margin: 0; color: var(--primary);">List Siswa</h2>
            
            <!-- Tombol untuk menuju halaman tambah siswa -->
            <a href="add.php" class="btn btn-primary" style="color: #fff; text-decoration: none;">+ Tambah Data Siswa</a>
        </div>

        <div class="modern-table-container">
            <!-- Membuat tabel untuk menampilkan daftar siswa -->
            <table class="modern-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">NIS</th>
                        <th width="20%">Nama</th>
                        <th width="8%">Tingkat</th>
                        <th width="12%">Kelas</th>
                        <th width="15%">Wali Kelas</th>
                        <th width="15%">Guru BK</th>
                        <th style="text-align: center; width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Variabel untuk nomor urut
                    $no = 1;

                    // Menampilkan semua data kasir dari hasil query
                    while ($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <!-- Menampilkan nomor urut -->
                        <td><?= $no++?></td>
                        <!-- Menampilkan data siswa, fungsi dari htmlspecialchars() untuk memfilter data agar aman dari XSS -->
                        <td style="font-weight: 600;"><?= htmlspecialchars($row['nis']) ?></td>
                        <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                        <td><?= htmlspecialchars($row['tingkat']) ?></td>
                        <td><?= htmlspecialchars($row['tingkat'] . ' ' . $row['program_keahlian'] . ' ' . $row['rombel'] ) ?></td>
                        <td><?= htmlspecialchars($row['nama_pengguna']) ?></td>
                        <td><?= htmlspecialchars($guru_bk_data[$row['tingkat']] ?? '-') ?></td>

                        <!-- Tombol edit & delete untuk ubah data siswa -->
                        <td align="center">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="edit.php?id=<?= $row['nis'] ?>" class="btn" style="background: var(--warning); color: #fff; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem;">Edit</a>
                                
                                <form action="/Poin_Pelanggaran_Siswa_XIIRPL4/process/siswa_process.php" method="post" style="margin: 0;"
                                    onsubmit="return confirm('Ingin Menghapus data <?= htmlspecialchars($row['nama_siswa'], ENT_QUOTES) ?>?')">
                                    <!-- Kirim id dan action ke file proses -->
                                    <input type="hidden" name="nis" value="<?= htmlspecialchars($row['nis']) ?>">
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
