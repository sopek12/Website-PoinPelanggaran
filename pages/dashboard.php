<?php
// Menentukan path utama proyek agar mudah memanggil file lain
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');

// Menyertakan file konfigurasi database
include ROOTPATH . "/config/config.php";
include ROOTPATH . "/includes/header.php";



$role_user = $_COOKIE['role'] ?? 'User';
$nama_user = $_COOKIE['nama'] ?? 'User';
?>

<!-- Banner Selamat Datang - Style sesuai Gambar 1 -->
<div class="glass-panel" style="position: relative; overflow: hidden; margin-bottom: 30px; padding: 50px 40px; background: rgba(0,0,0,0.6); border: 1px solid var(--surface-border); border-radius: var(--radius-xl);">
    <div style="position: relative; z-index: 2; max-width: 800px;">
        <h2 style="font-size: 2.2rem; margin-bottom: 15px; color: #fff; font-family: var(--font-heading); font-weight: 800; letter-spacing: -0.5px;">Selamat Datang di Website Sistem Pelanggaran Siswa</h2>
        <p style="color: #94a3b8; font-size: 1.1rem; margin-bottom: 25px; line-height: 1.6;">Kelola data pelanggaran, bimbingan konseling, dan persuratan siswa secara modern, cepat, dan transparan dalam satu platform terpadu.</p>
        <div style="display: inline-block; padding: 6px 14px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: var(--text-muted); font-size: 0.9rem;">
            Anda masuk sebagai: <strong style="color: var(--primary);"><?= htmlspecialchars($role_user) ?></strong>
        </div>
    </div>
    
    <!-- Shield watermark shape to simulate the black shield background -->
    <div style="position: absolute; right: -5%; top: 50%; transform: translateY(-50%) rotate(-15deg); opacity: 0.04; z-index: 1; pointer-events: none;">
         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 450px; height: 450px;" fill="currentColor"><path d="M256 0c-26 0-51 9-71 25.4L37 141.1C13.2 159.9 0 188.7 0 219.2V320c0 102.3 80.5 186.2 181.7 191.8C206.1 513.3 231 512 256 512s49.9 1.3 74.3-.2C431.5 506.2 512 422.3 512 320V219.2c0-30.5-13.2-59.3-37-78.1L327 25.4C307 9 282 0 256 0z"/></svg>
    </div>
</div>

<?php if ($role_user != 'siswa') { ?>
<!-- 4 Shortcut Link Cards - Style sesuai Gambar 1 -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;">
    
    <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/pelanggaran/add.php" class="glass-card" style="padding: 25px 20px; text-align: center; display: block; text-decoration: none; border-radius: var(--radius-lg);">
        <div style="background: rgba(0,0,0,0.3); border: 1px solid var(--surface-border); width: 60px; height: 60px; border-radius: 15px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 15px;">
            <!-- Plus Icon -->
            <svg style="width: 24px; height: 24px; color: var(--text-main);" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        </div>
        <h3 style="color: var(--text-main); font-size: 1.05rem; margin-bottom: 5px;">Entri Pelanggaran</h3>
        <p style="color: var(--text-muted); font-size: 0.8rem; margin: 0;">Input Data Baru</p>
    </a>

    <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/siswa/list.php" class="glass-card" style="padding: 25px 20px; text-align: center; display: block; text-decoration: none; border-radius: var(--radius-lg);">
        <div style="background: rgba(0,0,0,0.3); border: 1px solid var(--surface-border); width: 60px; height: 60px; border-radius: 15px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 15px;">
            <!-- Graduation Cap Icon -->
            <svg style="width: 28px; height: 28px; color: var(--text-main);" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
        </div>
        <h3 style="color: var(--text-main); font-size: 1.05rem; margin-bottom: 5px;">Data Siswa</h3>
        <p style="color: var(--text-muted); font-size: 0.8rem; margin: 0;">Manajemen Database</p>
    </a>

    <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/surat/list.php" class="glass-card" style="padding: 25px 20px; text-align: center; display: block; text-decoration: none; border-radius: var(--radius-lg);">
        <div style="background: rgba(0,0,0,0.3); border: 1px solid var(--surface-border); width: 60px; height: 60px; border-radius: 15px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 15px;">
            <!-- Clipboard Status Icon -->
            <svg style="width: 24px; height: 24px; color: var(--text-main);" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect><path d="M9 14h6"></path><path d="M9 18h6"></path><path d="M9 10h.01"></path></svg>
        </div>
        <h3 style="color: var(--text-main); font-size: 1.05rem; margin-bottom: 5px;">Status Surat</h3>
        <p style="color: var(--text-muted); font-size: 0.8rem; margin: 0;">Pantau Pengajuan</p>
    </a>

    <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/laporan/index.php" class="glass-card" style="padding: 25px 20px; text-align: center; display: block; text-decoration: none; border-radius: var(--radius-lg);">
        <div style="background: rgba(0,0,0,0.3); border: 1px solid var(--surface-border); width: 60px; height: 60px; border-radius: 15px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 15px;">
            <!-- Chart Bar Icon -->
            <svg style="width: 24px; height: 24px; color: var(--text-main);" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
        </div>
        <h3 style="color: var(--text-main); font-size: 1.05rem; margin-bottom: 5px;">Rekap Laporan</h3>
        <p style="color: var(--text-muted); font-size: 0.8rem; margin: 0;">Statistik & Detail</p>
    </a>
</div>
<?php } ?>

<?php
if($_COOKIE['role'] == 'Guru BK'){

    // Ambil semua data yang dibutuhkan terlebih dahulu
    $total_pelanggaran = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pelanggaran_siswa JOIN jenis_pelanggaran USING(id_jenis_pelanggaran)"))[0];

    $query_poin = mysqli_query($conn, "SELECT COUNT(*) as jumlah_siswa FROM (SELECT nis, SUM(poin) as total_poin FROM pelanggaran_siswa JOIN jenis_pelanggaran USING(id_jenis_pelanggaran) GROUP BY nis HAVING total_poin > 10) as subquery");
    $jumlah_siswa_lebih10 = mysqli_fetch_assoc($query_poin)['jumlah_siswa'];

    $total_panggilan = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM surat_keluar JOIN siswa USING(nis) WHERE jenis_surat = 'Panggilan Orang Tua'"))[0];

    // Tampilkan kartu statistik dalam satu echo
    echo '
    <div class="stats-grid">
        <div class="glass-card stat-item danger-stat">
            <div class="stat-label">Total Pelanggaran</div>
            <div class="stat-value">' . ($total_pelanggaran > 0 ? $total_pelanggaran : "0") . '</div>
        </div>
        <div class="glass-card stat-item warning-stat">
            <div class="stat-label">Siswa Poin &gt; 10</div>
            <div class="stat-value">' . ($jumlah_siswa_lebih10 > 0 ? $jumlah_siswa_lebih10 : "0") . '</div>
        </div>
        <div class="glass-card stat-item info-stat">
            <div class="stat-label">Total Panggilan Ortu</div>
            <div class="stat-value">' . ($total_panggilan > 0 ? $total_panggilan : "0") . '</div>
        </div>
    </div>';


}elseif($_COOKIE['role'] == 'siswa'){
   
   $nis = $_COOKIE['username'];
   $query_siswa = mysqli_query($conn, "SELECT nis, nama_siswa, tingkat, program_keahlian, rombel, deskripsi FROM siswa
   JOIN kelas USING(id_kelas)
   JOIN tingkat USING(id_tingkat)
   JOIN program_keahlian USING(id_program_keahlian)
   WHERE nis = '$nis'");
   $row_siswa = mysqli_fetch_assoc($query_siswa);
            ?>


   <div class="stats-grid">
      <div class="glass-card stat-item danger-stat">
         <div class="stat-label">Total Pelanggaran</div>
         <div class="stat-value">
               <?php
               $pelanggaran = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pelanggaran_siswa JOIN jenis_pelanggaran USING(id_jenis_pelanggaran) WHERE nis = '$nis'"))[0];
               echo ($pelanggaran == 0) ? "0" : $pelanggaran;
               ?>
         </div>
      </div>
      <div class="glass-card stat-item warning-stat">
         <div class="stat-label">Total Poin</div>
         <div class="stat-value">
               <?php
               $poin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(poin) FROM pelanggaran_siswa JOIN siswa USING(nis) JOIN jenis_pelanggaran USING(id_jenis_pelanggaran) WHERE nis = '$nis'"))['SUM(poin)'];
               echo ($poin == 0) ? "0" : $poin;
               ?>
         </div>
      </div>
      <div class="glass-card stat-item info-stat">
         <div class="stat-label">Total Panggilan Ortu</div>
         <div class="stat-value">
               <?php
               $panggilan_ortu = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM surat_keluar JOIN siswa USING(nis) WHERE nis = '$nis' AND jenis_surat = 'Panggilan Orang Tua'"))[0];
               echo ($panggilan_ortu == 0) ? "0" : $panggilan_ortu;
               ?>
         </div>
      </div>
   </div>











   <div class="glass-panel" style="margin-top: 40px; padding: 30px;">
      <h2 style="margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 10px;">Informasi Diri Siswa</h2>
      <div class="content">
        <div class="indent">
            <div class="form-row">
                <div class="label" style="color:var(--text-muted); font-weight: 500;">Nama Lengkap</div>
                <div class="separator">:</div>
                <div class="field" style=" font-weight:600; border:none; "><?php echo $row_siswa['nama_siswa']; ?></div>
            </div>
            <div class="form-row">
                <div class="label" style="color:var(--text-muted); font-weight: 500;">Nomor Induk Siswa</div>
                <div class="separator">:</div>
                <div class="field" style=" font-weight:600; border:none; "><?php echo $row_siswa['nis']; ?></div>
            </div>
            <div class="form-row">
                <div class="label" style="color:var(--text-muted); font-weight: 500;">Kelas Terdaftar</div>
                <div class="separator">:</div>
                <div class="field" style=" font-weight:600; border:none; "><?php echo $row_siswa['tingkat'] . ' ' . $row_siswa['program_keahlian'] . ' ' . $row_siswa['rombel'] ?></div>
            </div>
            <div class="form-row">
                <div class="label" style="color:var(--text-muted); font-weight: 500;">Program Keahlian</div>
                <div class="separator">:</div>
                <div class="field" style=" font-weight:600; border:none; "><?php echo $row_siswa['deskripsi']; ?></div>
            </div>
         </div>
      </div>
   </div>
   <div class="glass-panel" style="margin-top: 30px; padding: 30px;">
      <h2 style="margin-bottom: 20px; border-bottom: 1px solid var(--surface-border); padding-bottom: 10px;">Riwayat Pelanggaran</h2>
      <div class="modern-table-container">
            <table class="modern-table">
               <thead>
                  <tr>
                     <th width="5%">No</th>
                     <th width="25%">Hari/Tanggal/Jam</th>
                     <th width="60%">Deskripsi Pelanggaran</th>
                     <th width="10%" style="text-align:center;">Poin</th>
                  </tr>
               </thead>
               <tbody>
                  <?php 
                  $no = 1;
                  $result_pelanggaran = mysqli_query($conn, "SELECT id_pelanggaran_siswa, tanggal, jenis, keterangan, poin FROM pelanggaran_siswa JOIN siswa USING(nis) JOIN jenis_pelanggaran USING(id_jenis_pelanggaran) WHERE nis = '$nis'");
                  
                  if(mysqli_num_rows($result_pelanggaran) == 0) {
                      echo '<tr><td colspan="4" align="center" style="padding: 30px; color: var(--success); font-weight: bold;">Siswa ini belum memiliki catatan pelanggaran. Hebat!</td></tr>';
                  }

                  while ($row_pelanggaran = mysqli_fetch_assoc($result_pelanggaran)){
                  ?>
                  <tr>
                     <td align="center" style="color:var(--text-muted); font-weight:500; font-size:1.1rem;"><?= $no++?></td>
                     <td>
                     <?php
                     $datetime = date("d-m-Y H:i:s", strtotime($row_pelanggaran['tanggal']));
                     $tanggal_array = explode(" ", $datetime);
                     $jam = $tanggal_array[1];
                     $tanggal_split = explode("-", $tanggal_array[0]);
                     $bulan = array(
                           "01" => "Januari", "02" => "Pebruari", "03" => "Maret",
                           "04" => "April", "05" => "Mei", "06" => "Juni",
                           "07" => "Juli", "08" => "Agustus", "09" => "September",
                           "10" => "Oktober", "11" => "November", "12" => "Desember"
                     );
                     $tanggal_str = $tanggal_split[0] . " " . $bulan[$tanggal_split[1]] . " " . $tanggal_split[2];
                     
                     echo '<div style="font-weight:600; color:var(--text-main); margin-bottom:5px;">' . $tanggal_str . '</div>';
                     echo '<div style="display:inline-block; padding: 3px 8px; background:rgba(255,255,255,0.1); border-radius:10px; font-size:0.8rem; letter-spacing:1px;"><i class="ph-clock"></i> Pukul: ' . $jam . '</div>';
                     ?>
                     </td>
                     <td>
                        <div style="font-weight:600; color:var(--danger); font-size:1.05rem; margin-bottom:5px;"><?= htmlspecialchars($row_pelanggaran['jenis']) ?></div>
                        <div style="color:var(--text-muted); font-size:0.95rem;">Catatan Khusus: <?= htmlspecialchars($row_pelanggaran['keterangan']) ?></div>
                     </td>
                     <td align="center">
                        <div style="background:var(--danger);  width:35px; height:35px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; font-weight:bold; box-shadow:0 4px 10px rgba(239,68,68,0.5);">
                            <?= htmlspecialchars($row_pelanggaran['poin']) ?>
                        </div>
                     </td>
                  </tr>
                  <?php
                     } 
                  ?>
                  <tr style="background: var(--surface-border-subtle) !important;">
                     <td colspan="3" align="right" style="font-weight:700; font-size:1.1rem; color:var(--text-main);">Summary Total Poin yang Diperoleh Siswa</td>
                     <td align="center">
                           <div style="background:transparent; border: 2px dashed var(--text-main);  padding:5px 15px; display:inline-block; border-radius:5px; font-weight:bold; font-size:1.2rem;">
                               <?php echo ($poin > 0) ? $poin : "0"; ?>
                           </div>
                     </td>
                  </tr>
               </tbody>
            </table>
         </div> 
   </div>
<?php
} else {
    // Default dashboard untuk Guru, Wakasek, Kepsek
    $total_siswa = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM siswa"))[0];
    $total_guru = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM guru"))[0];
    $total_kelas = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM kelas"))[0];
    ?>

    <div class="stats-grid" style="margin-top: 0;">
        <div class="glass-card stat-item info-stat">
            <div class="stat-label">Total Siswa Aktif</div>
            <div class="stat-value"><?= $total_siswa ?></div>
        </div>
        <div class="glass-card stat-item success-stat">
            <div class="stat-label">Total Tenaga Pendidik</div>
            <div class="stat-value"><?= $total_guru ?></div>
        </div>
        <div class="glass-card stat-item warning-stat">
            <div class="stat-label">Total Kelas/Rombel</div>
            <div class="stat-value"><?= $total_kelas ?></div>
        </div>
    </div>
<?php
}

include ROOTPATH . "/includes/footer.php";
?>
