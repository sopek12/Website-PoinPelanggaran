<?php
// ============================================================
// File   : list_rekapitulasi_surat_perjanjian.php
// ============================================================

define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";

$sql_unified = "
    SELECT  
        'Perjanjian Siswa' AS jenis_perjanjian,
        data_utama.tanggal_surat, 
        data_utama.status_dokumen, 
        data_utama.nis, 
        data_utama.nama_siswa,
        data_utama.nama_kelas,
        total_pelanggaran.total_poin
    FROM (
        SELECT 
            s.nis, 
            s.nama_siswa,
            CONCAT(t.tingkat, ' ', pk.program_keahlian, ' ', k.rombel) AS nama_kelas,
            ps.tanggal AS tanggal_surat,
            ps.status AS status_dokumen
        FROM perjanjian_siswa ps
        JOIN pelanggaran_siswa pel USING(id_pelanggaran_siswa)
        JOIN siswa s USING(nis)
        JOIN kelas k ON s.id_kelas = k.id_kelas
        JOIN tingkat t ON k.id_tingkat = t.id_tingkat
        JOIN program_keahlian pk ON k.id_program_keahlian = pk.id_program_keahlian
        WHERE s.status = 'aktif'
        GROUP BY s.nis, s.nama_siswa, nama_kelas, ps.tanggal, ps.status
    ) AS data_utama
    JOIN (
        SELECT nis, SUM(poin) AS total_poin FROM pelanggaran_siswa JOIN jenis_pelanggaran USING(id_jenis_pelanggaran) GROUP BY nis
    ) AS total_pelanggaran USING(nis)
    
    UNION ALL
    
    SELECT 
        'Perjanjian Orang Tua' AS jenis_perjanjian,
        data_utama.tanggal_surat, 
        data_utama.status_dokumen, 
        data_utama.nis, 
        data_utama.nama_siswa,
        data_utama.nama_kelas,
        total_pelanggaran.total_poin
    FROM (
        SELECT 
            s.nis, 
            s.nama_siswa,
            CONCAT(t.tingkat, ' ', pk.program_keahlian, ' ', k.rombel) AS nama_kelas,
            po.tanggal AS tanggal_surat,
            po.status AS status_dokumen
        FROM perjanjian_orang_tua po
        JOIN pelanggaran_siswa pel USING(id_pelanggaran_siswa)
        JOIN siswa s USING(nis)
        JOIN kelas k ON s.id_kelas = k.id_kelas
        JOIN tingkat t ON k.id_tingkat = t.id_tingkat
        JOIN program_keahlian pk ON k.id_program_keahlian = pk.id_program_keahlian
        WHERE s.status = 'aktif'
        GROUP BY s.nis, s.nama_siswa, nama_kelas, po.tanggal, po.status
    ) AS data_utama
    JOIN (
        SELECT nis, SUM(poin) AS total_poin FROM pelanggaran_siswa JOIN jenis_pelanggaran USING(id_jenis_pelanggaran) GROUP BY nis
    ) AS total_pelanggaran USING(nis)
    
    ORDER BY tanggal_surat DESC
";

$query_cetak = mysqli_query($conn, $sql_unified);

// Menampilkan desain header berupa navigasi atau menu bagian atas halaman
include ROOTPATH . "/includes/header.php";

?>

<!-- Kumpulan blok kode gaya (CSS) untuk merias tampilan tombol cetak dan halaman kertas -->
<style>
/* Memaksa kertas cetak memiliki warna dasar putih transparan agak berbeda dari dark theme */
.page {
    background-color: #ffffff;
    color: #000000 !important;
    padding: 40px;
    margin: 20px auto;
    border-radius: 10px;
    max-width: 900px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.page * {
    color: #000000 !important; /* Paksa semua teks di dalam kertas jadi hitam */
}

/* Mempercantik tombol cetak di luar kertas */
.btn-print-styled {
    display: inline-flex;
    align-items: center;
    background-color: var(--primary);
    color: #ffffff !important;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}
.btn-print-styled:hover {
    transform: translateY(-2px);
    background-color: #5c52d8;
}

/* Tabel cetak rapi */
.cetak-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.cetak-table th, .cetak-table td {
    border: 1px solid #333333;
    padding: 10px;
    text-align: left;
    font-size: 0.9rem;
}
.cetak-table th {
    background-color: #f2f2f2;
    font-weight: bold;
    text-align: center;
}

/* Sembunyikan elemen tidak penting saat masuk ke layar "print" sungguhan */
@media print {
    .no-print, .sidebar, .header-navbar {
        display: none !important;
    }
    .page {
        box-shadow: none;
        margin: 0;
        padding: 0;
        max-width: 100%;
    }
    body {
        background: #ffffff !important;
    }
}
</style>

<!-- Tombol Cetak Dokumen -->
<center class="no-print" style="margin-top: 30px; margin-bottom: 20px;">
    <button class="btn-print-styled" onclick="window.print()">
        <i class="fas fa-print" style="margin-right: 8px;"></i> Cetak Laporan
    </button>
</center>

<!-- Elemen utama yang memuat konten laporan yang akan dicetak -->
<div class="page">
    <!-- Header -->
    <div class="header">
        <!-- Menarik gambar logo dan teks kop surat menggunakan elemen <img> -->
        <img src="/Poin_Pelanggaran_Siswa_XIIRPL4/gambar/kop.jpg" alt="kepala surat" width="100%">
    </div>
    
    <div style="text-align: center; font-size: 1.3rem; font-weight: bold; margin-top: 20px; margin-bottom: 20px;">
        LAPORAN REKAPITULASI SURAT PERJANJIAN
    </div>
    
    <div class="content">
        <table class="cetak-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Tanggal</th>
                    <th width="15%">Jenis Perjanjian</th>
                    <th width="20%">Nama Siswa</th>
                    <th width="10%">Kelas</th>
                    <th width="15%">Status</th>
                    <th width="10%">Total Poin</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $nomor_urut = 1;
                if (!$query_cetak || mysqli_num_rows($query_cetak) == 0) {
                    echo "<tr><td colspan='7' align='center' style='padding: 20px;'>Data Tidak Ditemukan</td></tr>";
                } else {
                    while ($baris = mysqli_fetch_assoc($query_cetak)){
                        // Format Tanggal
                        if($baris['tanggal_surat']) {
                            $waktu_lengkap = date("d-m-Y H:i", strtotime($baris['tanggal_surat']));
                            $pecah_waktu = explode(" ", $waktu_lengkap);
                            $pecah_tanggal = explode("-", $pecah_waktu[0]);
                            $nama_bulan_indonesia = array("01" => "Jan", "02" => "Feb", "03" => "Mar", "04" => "Apr", "05" => "Mei", "06" => "Jun", "07" => "Jul", "08" => "Agt", "09" => "Sep", "10" => "Okt", "11" => "Nov", "12" => "Des");
                            $tanggal_bersih = $pecah_tanggal[0] . " " . $nama_bulan_indonesia[$pecah_tanggal[1]] . " " . $pecah_tanggal[2] . "<br><small>" . $pecah_waktu[1] . "</small>";
                        } else {
                            $tanggal_bersih = "-";
                        }
                ?>
                <tr>
                    <td align="center"><?= $nomor_urut++ ?></td>
                    <td align="center"><?= $tanggal_bersih ?></td>
                    <td align="center"><?= htmlspecialchars($baris['jenis_perjanjian']) ?></td>
                    <td>
                        <strong><?= htmlspecialchars($baris['nama_siswa']) ?></strong><br>
                        <small>NIS: <?= htmlspecialchars($baris['nis']) ?></small>
                    </td>
                    <td align="center"><?= htmlspecialchars($baris['nama_kelas']) ?></td>
                    <td align="center"><?= htmlspecialchars($baris['status_dokumen']) ?></td>
                    <td align="center"><?= htmlspecialchars($baris['total_poin']) ?></td>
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
// Menyisipkan template footer
include ROOTPATH . "/includes/footer.php"; 
?>
