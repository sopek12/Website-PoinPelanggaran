<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";

function formatTanggalIndoSurat($tanggal_database) {
    if (!$tanggal_database || $tanggal_database == '0000-00-00' || $tanggal_database == '0000-00-00 00:00:00') return '-';
    $nama_bulan = [
        "01" => "Jan",  "02" => "Peb", "03" => "Mar",
        "04" => "Apr",  "05" => "Mei", "06" => "Jun",
        "07" => "Jul",  "08" => "Agu", "09" => "Sep",
        "10" => "Okt",  "11" => "Nov", "12" => "Des"
    ];
    $waktu_pecah = explode(" ", $tanggal_database);
    $hanya_tanggal = $waktu_pecah[0];
    $bagian_tanggal = explode("-", $hanya_tanggal);
    
    $jam = '';
    if (isset($waktu_pecah[1]) && $waktu_pecah[1] != '00:00:00') {
        $jam = " " . date("H:i", strtotime($waktu_pecah[1]));
    }
    
    return $bagian_tanggal[2] . " " . $nama_bulan[$bagian_tanggal[1]] . " " . $bagian_tanggal[0] . $jam;
}

$query = "SELECT sk.*, s.nama_siswa FROM surat_keluar sk LEFT JOIN siswa s ON sk.nis = s.nis ORDER BY sk.tanggal_pembuatan_surat DESC, sk.id_surat_keluar DESC";
$result = mysqli_query($conn, $query);

include ROOTPATH . "/includes/header.php";
?>

<div class="glass-panel" style="margin-top: 30px; padding: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 15px;">
        <h2 style="margin: 0; color: var(--primary);">Pusat Pemantauan Status Surat</h2>
        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/dashboard.php" class="btn" style="background: var(--surface-border); color: var(--text-main); text-decoration: none;">&laquo; Kembali ke Dasbor</a>
    </div>

    <div class="modern-table-container">
        <table class="modern-table" style="width: 100%;">
            <thead>
                <tr>
                    <th width="3%" style="text-align: center;">No</th>
                    <th width="12%">No Register Surat</th>
                    <th width="15%">Tanggal Terbit</th>
                    <th width="18%">Klasifikasi Surat</th>
                    <th width="20%">Tujuan (Siswa)</th>
                    <th width="32%">Status / Keperluan / Keterangan Tambahan</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                if (!$result || mysqli_num_rows($result) == 0) {
                    echo '<tr><td colspan="6" align="center" style="padding: 40px; color: var(--text-muted);">Belum ada riwayat surat keluar yang diterbitkan oleh sistem.</td></tr>';
                } else {
                    while ($row = mysqli_fetch_assoc($result)){ 
                        
                        // Menentukan warna badge berdasarkan jenis surat secara dinamis
                        $jenis = $row['jenis_surat'];
                        $badge_color = "var(--info)";
                        $bg_color = "rgba(14, 165, 233, 0.1)";
                        
                        if (strpos(strtolower($jenis), 'perjanjian') !== false) {
                            $badge_color = "var(--warning)";
                            $bg_color = "rgba(245, 158, 11, 0.1)";
                        } elseif (strpos(strtolower($jenis), 'pindah') !== false || strpos(strtolower($jenis), 'mutasi') !== false) {
                            $badge_color = "var(--success)";
                            $bg_color = "rgba(16, 185, 129, 0.1)";
                        } elseif (strpos(strtolower($jenis), 'panggilan') !== false) {
                            $badge_color = "var(--danger)";
                            $bg_color = "rgba(239, 68, 68, 0.1)";
                        }
                ?>
                <tr>
                    <td style="font-weight: 500; color: var(--text-muted); text-align: center;"><?= $no++?></td>
                    <td style="font-weight: 800; color: var(--text-main); font-size: 0.95rem;">
                        <?= htmlspecialchars($row['no_surat'] ? $row['no_surat'] : '(Draf / Tanpa Nomor)') ?>
                    </td>
                    <td>
                        <div style="font-size: 0.9rem; color: var(--text-muted); font-weight: 500;">
                            <?= formatTanggalIndoSurat($row['tanggal_pembuatan_surat']) ?>
                        </div>
                    </td>
                    <td>
                        <div style="background: <?= $bg_color ?>; display: inline-block; padding: 6px 12px; border-radius: 8px; font-weight: 600; color: <?= $badge_color ?>; font-size: 0.85rem; border: 1px solid rgba(255,255,255,0.05);">
                            <?= htmlspecialchars($jenis) ?>
                        </div>
                    </td>
                    <td>
                        <?php if ($row['nis']): ?>
                            <div style="font-weight: 700; color: var(--primary); font-size: 0.9rem; margin-bottom: 2px;"><?= htmlspecialchars($row['nis']) ?></div>
                            <div style="font-weight: 600; color: var(--text-main); font-size: 1.05rem;"><?= htmlspecialchars($row['nama_siswa'] ?? 'Siswa Terhapus') ?></div>
                        <?php else: ?>
                            <span style="color: var(--text-muted); font-style: italic;">Tidak Spesifik Siswa</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="color: var(--text-main); font-size: 0.9rem; line-height: 1.6;">
                            <?php 
                                if ($row['tanggal_pemanggilan'] && $row['tanggal_pemanggilan'] != '0000-00-00 00:00:00') {
                                    echo "<div style='margin-bottom: 5px;'><strong style='color:var(--danger);'>Jadwal Temu:</strong> " . formatTanggalIndoSurat($row['tanggal_pemanggilan']) . "</div>";
                                }
                                if ($row['keperluan']) {
                                    echo "<div style='color: var(--text-muted);'><strong>Hal:</strong> " . htmlspecialchars($row['keperluan']) . "</div>";
                                }
                            ?>
                        </div>
                    </td>
                </tr>
                <?php } 
                } ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
include ROOTPATH . "/includes/footer.php"; 
?>
