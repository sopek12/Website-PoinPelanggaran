<?php
// ============================================================
// File   : list_perjanjian.php
// ============================================================

define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";

function formatTanggalIndo($tanggal_database) {
    if (!$tanggal_database || $tanggal_database == '0000-00-00 00:00:00') return '-';
    $nama_bulan = [
        "01" => "Jan",  "02" => "Feb", "03" => "Mar",
        "04" => "Apr",    "05" => "Mei",       "06" => "Jun",
        "07" => "Jul",     "08" => "Agt",   "09" => "Sep",
        "10" => "Okt",  "11" => "Nov",  "12" => "Des"
    ];
    $waktu_pecah = explode(" ", $tanggal_database);
    $hanya_tanggal = $waktu_pecah[0];
    $bagian_tanggal = explode("-", date("d-m-Y", strtotime($hanya_tanggal)));
    
    // Guard against malformed dates
    if (count($bagian_tanggal) == 3) {
        $hasil = $bagian_tanggal[0] . " " . $nama_bulan[$bagian_tanggal[1]] . " " . $bagian_tanggal[2];
    } else {
        return $hanya_tanggal;
    }
    
    if (isset($waktu_pecah[1]) && $waktu_pecah[1] != '00:00:00') {
        $jam = date("H:i", strtotime($waktu_pecah[1]));
        $hasil .= ", " . $jam;
    }
    return $hasil;
}

if (isset($_POST['upload']) && isset($_FILES["foto_dokumen"])) {
    $nama_file_foto   = $_FILES["foto_dokumen"]['name'];
    $data_file_foto   = $_FILES["foto_dokumen"];
    $folder_tujuan    = ROOTPATH . "/gambar/";
    $lokasi_file_foto = $folder_tujuan . $nama_file_foto;
    $tanggal_surat = mysqli_real_escape_string($conn, $_POST['tanggal_surat']);
    $jenis_upload  = $_POST['jenis_upload'];

    if (move_uploaded_file($data_file_foto["tmp_name"], $lokasi_file_foto)) {
        if ($jenis_upload == "Perjanjian Siswa") {
            $nama_tabel = "perjanjian_siswa";
        } else {
            $nama_tabel = "perjanjian_orang_tua";
        }
        $nama_file_foto_aman  = mysqli_real_escape_string($conn, $nama_file_foto);

        $hasil_update = mysqli_query($conn, "UPDATE $nama_tabel SET foto_dokumen = '$nama_file_foto_aman', status = 'Selesai' WHERE tanggal = '$tanggal_surat'");
        if ($hasil_update) {
            echo "<script>alert('Berhasil Mengunggah Foto Bukti Dokumen');window.location.href='list_perjanjian.php'</script>";
        } else {
            echo "Gagal Mengunggah Foto Dokumen: " . mysqli_error($conn);
        }
    }
}

// UNIFIED QUERY
$where_clause = "WHERE s.status = 'aktif'";
if (isset($_GET['cari_laporan'])) {
    $kata_cari = mysqli_real_escape_string($conn, $_GET['cari_laporan']);
    $where_clause .= " AND (s.nama_siswa LIKE '%$kata_cari%' OR s.nis LIKE '%$kata_cari%')";
}

$sql_unified = "
    SELECT 
        'Perjanjian Siswa' AS jenis_perjanjian,
        ps.tanggal AS tanggal_surat, 
        ps.foto_dokumen, 
        ps.status AS status_dokumen, 
        s.nis, 
        s.nama_siswa,
        CONCAT(t.tingkat, ' ', pk.program_keahlian, ' ', k.rombel) AS nama_kelas
    FROM perjanjian_siswa ps 
    JOIN pelanggaran_siswa pel USING(id_pelanggaran_siswa) 
    JOIN siswa s USING(nis)
    JOIN kelas k ON s.id_kelas = k.id_kelas
    JOIN tingkat t ON k.id_tingkat = t.id_tingkat
    JOIN program_keahlian pk ON k.id_program_keahlian = pk.id_program_keahlian
    $where_clause
    
    UNION ALL
    
    SELECT 
        'Perjanjian Orang Tua' AS jenis_perjanjian,
        po.tanggal AS tanggal_surat, 
        po.foto_dokumen, 
        po.status AS status_dokumen, 
        s.nis, 
        s.nama_siswa,
        CONCAT(t.tingkat, ' ', pk.program_keahlian, ' ', k.rombel) AS nama_kelas
    FROM perjanjian_orang_tua po 
    JOIN pelanggaran_siswa pel USING(id_pelanggaran_siswa) 
    JOIN siswa s USING(nis)
    JOIN kelas k ON s.id_kelas = k.id_kelas
    JOIN tingkat t ON k.id_tingkat = t.id_tingkat
    JOIN program_keahlian pk ON k.id_program_keahlian = pk.id_program_keahlian
    $where_clause
    
    ORDER BY tanggal_surat DESC
";
$query_laporan = mysqli_query($conn, $sql_unified);

include ROOTPATH . "/includes/header.php";
?>

<div class="glass-panel" style="margin-top: 30px; padding: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 20px; flex-wrap: wrap; gap: 15px;">
        <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
            <h2 style="margin: 0; color: var(--primary);">Laporan Rekapitulasi Surat Perjanjian</h2>
            <div style="display: flex; gap: 10px;">
                <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/cetak/add_perjanjian_siswa.php" class="btn btn-primary" style="font-size: 0.85rem; padding: 8px 15px; border-radius: 8px; text-decoration: none;">+ Perjanjian Siswa</a>
                <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/cetak/add_perjanjian_ortu.php" class="btn btn-primary" style="font-size: 0.85rem; padding: 8px 15px; border-radius: 8px; text-decoration: none; background: var(--danger); border-color: var(--danger);">+ Perjanjian Ortu</a>
            </div>
        </div>
        <form action="list_perjanjian.php" method="get" style="display: flex; gap: 10px; align-items: center; justify-content: flex-end;">
            <input type="text" name="cari_laporan" value="<?= isset($_GET['cari_laporan']) ? htmlspecialchars($_GET['cari_laporan']) : '' ?>" placeholder="Cari nama siswa, NIS..." style="padding: 10px 15px; border-radius: 20px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); width: 250px;" autocomplete="off">
            <button type="submit" class="btn btn-warning" style="padding: 10px 20px; border-radius: 20px;">Cari</button>
            <?php if (isset($_GET['cari_laporan'])) { ?>
                <a href="list_perjanjian.php" class="btn" style="background: var(--surface-border); color: #fff; padding: 10px 15px; border-radius: 20px; text-decoration: none;">Reset</a>
            <?php } ?>
        </form>
    </div>

    <div class="modern-table-container">
        <table class="modern-table" style="width: 100%; font-size: 0.9rem;">
            <thead>
                <tr>
                    <th style="text-align: center; width: 5%;">NO</th>
                    <th style="width: 15%;">TANGGAL</th>
                    <th style="text-align: center; width: 15%;">JENIS PERJANJIAN</th>
                    <th style="width: 20%;">SISWA</th>
                    <th style="text-align: center; width: 10%;">KELAS</th>
                    <th style="text-align: center; width: 10%;">STATUS</th>
                    <th style="text-align: center; width: 15%;">BUKTI DOKUMEN</th>
                    <th style="text-align: center; width: 10%;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $nomor_urut = 1;
                if (!$query_laporan || mysqli_num_rows($query_laporan) == 0) {
                    echo "<tr><td colspan='8' align='center' style='padding: 40px; color: var(--text-muted);'>Data Tidak Ditemukan</td></tr>";
                } else {
                    while ($baris = mysqli_fetch_assoc($query_laporan)) {
                        $badge_jenis = ($baris['jenis_perjanjian'] == 'Perjanjian Orang Tua') ? 'rgba(255, 99, 132, 0.1)' : 'rgba(54, 162, 235, 0.1)';
                        $color_jenis = ($baris['jenis_perjanjian'] == 'Perjanjian Orang Tua') ? 'var(--text-main)' : 'var(--text-main)';
                        
                        $badge_status = ($baris['status_dokumen'] == 'Selesai') ? '#2e2e2e' : 'rgba(255,255,255,0.05)';
                        $color_status = ($baris['status_dokumen'] == 'Selesai') ? '#ffffff' : 'var(--text-main)';
                ?>
                <tr>
                    <td align="center" style="font-weight: 500; color: var(--text-muted);"><?= $nomor_urut++ ?></td>
                    <td>
                        <div style="font-size: 0.9rem; color: var(--text-main); font-weight: 500;"><?= formatTanggalIndo($baris['tanggal_surat']) ?></div>
                    </td>
                    <td align="center">
                        <div style="background: <?= $badge_jenis ?>; color: <?= $color_jenis ?>; padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; border: 1px solid rgba(255,255,255,0.1);">
                            <?= htmlspecialchars($baris['jenis_perjanjian']) ?>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 700; font-size: 0.95rem; color: var(--text-main); margin-bottom: 2px;"><?= htmlspecialchars($baris['nama_siswa']) ?></div>
                        <div style="font-size: 0.8rem; color: #7f8fa6;">NIS: <?= htmlspecialchars($baris['nis']) ?></div>
                    </td>
                    <td align="center" style="font-weight: 600; color: var(--text-muted);"><?= htmlspecialchars($baris['nama_kelas']) ?></td>
                    <td align="center">
                        <div style="background: <?= $badge_status ?>; border: 1px solid rgba(255,255,255,0.1); color: <?= $color_status ?>; padding: 6px 15px; border-radius: 20px; font-weight: bold; font-size: 0.8rem; display: inline-block;">
                            <?= htmlspecialchars($baris['status_dokumen']) ?>
                        </div>
                    </td>
                    <td align="center">
                        <?php if ($baris['status_dokumen'] == "Masih Proses") { ?>
                            <form action="" method="post" enctype="multipart/form-data" style="display: flex; align-items: center; justify-content: center; width: 100%;">
                                <input type="hidden" name="tanggal_surat" value="<?= htmlspecialchars($baris['tanggal_surat']) ?>">
                                <input type="hidden" name="jenis_upload" value="<?= htmlspecialchars($baris['jenis_perjanjian']) ?>">
                                <label for="file_upload_<?= $nomor_urut ?>" style="cursor: pointer; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--surface-border); padding: 6px 12px; border-radius: 20px; color: var(--text-main); font-size: 0.8rem; display: inline-flex; align-items: center; justify-content: center; font-weight: 600; transition: 0.3s;">
                                    <span style="display: inline-block; width: 16px; height: 16px; background: currentColor; margin-right: 6px; -webkit-mask: url('data:image/svg+xml;utf8,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 512 512\"><path d=\"M149.1 64.8L138.7 96H64C28.7 96 0 124.7 0 160V416c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V160c0-35.3-28.7-64-64-64H373.3L362.9 64.8C356.4 45.2 338.1 32 317.4 32H194.6c-20.7 0-39 13.2-45.5 32.8zM256 192a96 96 0 1 1 0 192 96 96 0 1 1 0-192z\"/></svg>') center/contain no-repeat;"></span>
                                    Upload Foto
                                </label>
                                <input type="file" id="file_upload_<?= $nomor_urut ?>" name="foto_dokumen" accept="image/*" required style="display: none;" onchange="this.form.submit();">
                            </form>
                        <?php } elseif ($baris['status_dokumen'] == "Selesai") { ?>
                            <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/gambar/<?= htmlspecialchars($baris['foto_dokumen']) ?>" target="_blank" class="btn" style="background: rgba(255, 255, 255, 0.05); border: 1px solid var(--surface-border); color: var(--text-main); padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; font-weight: 600;">
                                <span style="display: inline-block; width: 16px; height: 16px; background: currentColor; margin-right: 6px; -webkit-mask: url('data:image/svg+xml;utf8,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 512 512\"><path d=\"M149.1 64.8L138.7 96H64C28.7 96 0 124.7 0 160V416c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V160c0-35.3-28.7-64-64-64H373.3L362.9 64.8C356.4 45.2 338.1 32 317.4 32H194.6c-20.7 0-39 13.2-45.5 32.8zM256 192a96 96 0 1 1 0 192 96 96 0 1 1 0-192z\"/></svg>') center/contain no-repeat;"></span>
                                Lihat Foto
                            </a>
                        <?php } ?>
                    </td>
                    <td align="center">
                        <div style="background: rgba(0,0,0,0.2); border: 1px solid var(--surface-border); padding: 6px 15px; border-radius: 20px; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                            <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-main);"><?= htmlspecialchars($baris['status_dokumen']) ?></span>
                            <span style="font-size: 0.6rem; color: var(--text-muted);">▼</span>
                        </div>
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

<script>
// Automatically submit form when file is selected for better UX matching the sleek screenshot design (no "Upload Bukti" button needed)
</script>

<?php 
include ROOTPATH . "/includes/footer.php"; 
?>
