<?php
// Menentukan lokasi root folder proyek di server
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menghubungkan ke file konfigurasi (koneksi database)
include ROOTPATH . "/config/config.php";

// Menyertakan tampilan header (bagian atas halaman)
include ROOTPATH . "/includes/header.php";

// Mengambil semua data kelas dari tabel 'kelas' JOIN 'Tingkat', 'Program_Keahlian', 'Guru'
$result = mysqli_query($conn, "SELECT id_kelas, tingkat, program_keahlian, rombel, nama_pengguna FROM kelas JOIN tingkat using(id_tingkat) JOIN program_keahlian using(id_program_keahlian) JOIN guru using(kode_guru) ORDER BY id_tingkat DESC, id_program_keahlian ASC, rombel ASC");
?>

<!-- Bagian tampilan daftar kelas --> 
    <div class="glass-panel" style="margin-top: 30px; padding: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 10px;">
            <h2 style="margin: 0; color: var(--primary);">Data Kelas</h2>
            
            <!-- Tombol untuk menuju halaman tambah data -->
            <a href="add.php" class="btn btn-primary" style="color: #fff; text-decoration: none;">+ Tambah Data</a>
        </div>

        <div class="modern-table-container">
            <!-- Membuat tabel untuk menampilkan daftar kelas -->
            <table class="modern-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kelas</th>
                        <th width="30%">Wali Kelas</th>
                        <th width="30%">Guru BK</th>
                        <th style="text-align: center; width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Variabel untuk nomor urut
                    $no = 1;

                    // Menampilkan semua data kelas dari hasil query
                    while ($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <!-- Menampilkan nomor urut -->
                        <td style="font-weight: 500; color: var(--text-muted);"><?= $no++?></td>
                        <!-- Menampilkan data kelas, fungsi dari htmlspecialchars() untuk memfilter data agar aman dari XSS -->
                        <td style="font-weight: 600; font-size: 1.05rem;"><?= htmlspecialchars($row['tingkat'] . ' ' . $row['program_keahlian'] . ' ' . $row['rombel'] ) ?></td>
                        <td><?= htmlspecialchars($row['nama_pengguna']) ?></td>
                        <td style="color: var(--text-muted);">
                            <?php
                            if( $row['tingkat'] == 'XII'){
                                $row2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_pengguna FROM guru WHERE jabatan = 'Guru BK XII'"));
                                echo htmlspecialchars($row2['nama_pengguna'] ?? 'Belum Diatur');
                            }else if( $row['tingkat'] == 'XI'){
                                $row2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_pengguna FROM guru WHERE jabatan = 'Guru BK XI'"));
                                echo htmlspecialchars($row2['nama_pengguna'] ?? 'Belum Diatur');
                            }else{
                                $row2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_pengguna FROM guru WHERE jabatan = 'Guru BK X'"));
                                echo htmlspecialchars($row2['nama_pengguna'] ?? 'Belum Diatur');
                            }
                            ?>
                        </td>
                        <td align="center">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="edit.php?id=<?= $row['id_kelas'] ?>" class="btn" style="background: var(--warning); color: #fff; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem;">Edit</a>
                                
                                <form action="/Poin_Pelanggaran_Siswa_XIIRPL4/process/kelas_process.php" method="post" style="margin: 0;"
                                    onsubmit="return confirm('Ingin Menghapus data <?= htmlspecialchars($row['tingkat'] . ' ' . $row['program_keahlian'] . ' ' . $row['rombel'], ENT_QUOTES) ?>?')">
                                    <!-- Kirim id dan action ke file proses -->
                                    <input type="hidden" name="id" value="<?= $row['id_kelas'] ?>">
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
