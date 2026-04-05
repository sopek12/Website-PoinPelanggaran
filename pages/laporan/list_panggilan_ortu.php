<?php
// ============================================================
// File   : list_panggilan_ortu.php
// ============================================================

define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";

function formatTanggalIndo($tanggal_database, $tampilkan_jam = false) {
    if (!$tanggal_database || $tanggal_database == '0000-00-00') return '-';
    $nama_bulan = [
        "01" => "Januari",  "02" => "Pebruari", "03" => "Maret",
        "04" => "April",    "05" => "Mei",       "06" => "Juni",
        "07" => "Juli",     "08" => "Agustus",   "09" => "September",
        "10" => "Oktober",  "11" => "November",  "12" => "Desember"
    ];
    $waktu_pecah = explode(" ", $tanggal_database);
    $hanya_tanggal = $waktu_pecah[0];
    
    // Check if the format is correctly yyyy-mm-dd
    if (strpos($hanya_tanggal, '-') !== false) {
        $bagian_tanggal = explode("-", date("d-m-Y", strtotime($hanya_tanggal)));
        if (count($bagian_tanggal) == 3) {
            $hasil = $bagian_tanggal[0] . " " . $nama_bulan[$bagian_tanggal[1]] . " " . $bagian_tanggal[2];
        } else {
            $hasil = $hanya_tanggal;
        }
    } else {
        $hasil = $hanya_tanggal;
    }
    
    if ($tampilkan_jam && isset($waktu_pecah[1]) && $waktu_pecah[1] != '00:00:00') {
        $jam = date("H:i", strtotime($waktu_pecah[1]));
        $hasil .= "<br>Jam : " . $jam;
    }
    return $hasil;
}

// QUERY LOGIC
if (isset($_GET['cari_laporan_panggilan'])) {
    $kata_kunci_laporan = mysqli_real_escape_string($conn, $_GET['cari_laporan_panggilan']);
    $query_laporan = mysqli_query($conn, "SELECT * FROM surat_keluar JOIN siswa USING(nis) WHERE jenis_surat = 'Panggilan Orang Tua' AND (nama_siswa LIKE '%$kata_kunci_laporan%' OR nis LIKE '%$kata_kunci_laporan%') ORDER BY tanggal_pemanggilan DESC");	
} else {
    $query_laporan = mysqli_query($conn, "SELECT * FROM surat_keluar JOIN siswa USING(nis) WHERE jenis_surat = 'Panggilan Orang Tua' ORDER BY tanggal_pemanggilan DESC");
}

include ROOTPATH . "/includes/header.php";
?>

<div class="glass-panel" style="margin-top: 30px; padding: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 20px; flex-wrap: wrap; gap: 15px;">
        <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
            <h2 style="margin: 0; color: var(--primary);">Laporan Data Surat Panggilan Ortu</h2>
            <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/cetak/add_panggilan_ortu.php" class="btn btn-primary" style="color: #fff; text-decoration: none; padding: 8px 15px; border-radius: 8px; font-weight: 500;">+ Cetak Panggilan Manual</a>
        </div>
        <form action="list_panggilan_ortu.php" method="get" style="display: flex; gap: 10px; align-items: center;">
            <datalist id="pilihan_laporan">
                <?php
                if ($query_pilihan_laporan = mysqli_query($conn, "SELECT nama_siswa, nis FROM surat_keluar JOIN siswa USING(nis) WHERE jenis_surat = 'Panggilan Orang Tua' GROUP BY nis, nama_siswa")){
                    while ($baris_laporan = mysqli_fetch_assoc($query_pilihan_laporan)) {
                        echo "<option value='" . htmlspecialchars($baris_laporan['nis']) . "'>";
                        echo "<option value='" . htmlspecialchars($baris_laporan['nama_siswa']) . "'>";
                    }
                }
                ?>
            </datalist>
            <input type="text" name="cari_laporan_panggilan" value="<?= isset($_GET['cari_laporan_panggilan']) ? htmlspecialchars($_GET['cari_laporan_panggilan']) : '' ?>" placeholder="Cari NIS / Nama..." list="pilihan_laporan" style="padding: 8px 15px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); width: 250px;" autocomplete="off">
            <button type="submit" class="btn btn-warning" style="padding: 8px 15px; border-radius: 8px;">Cari</button>
            <a href="list_panggilan_ortu.php" class="btn" style="background: var(--danger); color: #fff; padding: 8px 15px; border-radius: 8px; text-decoration: none;">Reset</a>
        </form>
    </div>

    <div class="modern-table-container">
        <table class="modern-table" style="width: 100%;">
            <thead>
                <tr>
                    <th style="text-align: center;">No</th>
                    <th style="text-align: center;">Tanggal Pembuatan</th>
                    <th style="text-align: center;">Tanggal Pemanggilan</th>
                    <th style="text-align: center;">No Surat</th>
                    <th style="text-align: center;">NIS</th>
                    <th>Nama Siswa</th>
                    <th>Keperluan</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $nomor_urut_laporan = 1;
                if (!$query_laporan || mysqli_num_rows($query_laporan) == 0) {
                    echo "<tr><td colspan='8' align='center' style='padding: 40px; color: var(--text-muted);'>Data Tidak Ditemukan</td></tr>";
                } else {
                    while ($baris_surat = mysqli_fetch_assoc($query_laporan)) {
                ?>
                <tr>
                    <td style="font-weight: 500; color: var(--text-muted); text-align: center;"><?= $nomor_urut_laporan++ ?></td>
                    <td align="center">
                        <div style="font-size: 0.9rem; color: var(--text-main);"><?= formatTanggalIndo($baris_surat['tanggal_pembuatan_surat'], false) ?></div>
                    </td>
                    <td align="center">
                        <div style="background: rgba(255,255,255,0.05); border: 1px solid var(--surface-border); display: inline-block; padding: 6px 12px; border-radius: 8px; font-weight: 600; color: var(--primary); font-size: 0.85rem;">
                            <?= formatTanggalIndo($baris_surat['tanggal_pemanggilan'], true) ?>
                        </div>
                    </td>
                    <td align="center" style="font-weight: bold;"><?= htmlspecialchars($baris_surat['no_surat']) ?></td>
                    <td align="center" style="font-weight: 700; color: var(--text-muted);"><?= htmlspecialchars($baris_surat['nis']) ?></td>
                    <td style="font-weight: 600; font-size: 1.05rem;"><?= htmlspecialchars($baris_surat['nama_siswa']) ?></td>
                    <td>
                        <div style="font-size: 0.9rem; color: var(--text-main);"><?= htmlspecialchars($baris_surat['keperluan']) ?></div>
                    </td>
                    <td align="center">
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/cetak/surat_panggilan_ortu.php?no_surat=<?= urlencode($baris_surat['no_surat']) ?>" class="btn btn-primary" style="padding: 6px 12px; border-radius: 8px; font-size: 0.85rem; text-decoration: none;">Cetak Ulang</a>
                    </td>
                </tr>
                <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
include ROOTPATH . "/includes/footer.php"; 
?>
