<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";
include ROOTPATH . "/includes/header.php";
?>

<div class="glass-panel" style="margin-top: 40px; padding: 50px 40px;">
    <div style="text-align: center; margin-bottom: 50px;">
        <div style="background: rgba(129, 140, 248, 0.1); width: 80px; height: 80px; border-radius: 20px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px; border: 1px solid rgba(129, 140, 248, 0.2);">
            <svg style="width: 40px; height: 40px; color: var(--primary);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
        </div>
        <h2 style="color: var(--primary); font-size: 2.5rem; margin-bottom: 15px; font-weight: 800; letter-spacing: -1px;">Pusat Rekap Laporan</h2>
        <p style="color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto; line-height: 1.6;">Pilih jenis laporan yang ingin Anda pantau. Seluruh data disinkronisasi langsung secara seketika (*real-time*) dari *database* inti sekolah.</p>
    </div>

    <!-- Grid Menu Laporan -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
        
        <!-- Laporan Pelanggaran -->
        <a href="list_pelanggaran.php" class="glass-card" style="display: block; padding: 35px 30px; text-decoration: none; border-radius: var(--radius-xl); text-align: left;">
            <div style="background: rgba(239, 68, 68, 0.1); width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; border: 1px solid rgba(239, 68, 68, 0.2);">
                <svg style="width: 28px; height: 28px; color: var(--danger);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
            </div>
            <h3 style="color: var(--text-main); font-size: 1.3rem; margin-bottom: 10px;">Laporan Pelanggaran</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0; line-height: 1.6;">Rekapitulasi seluruh riwayat teguran, pelanggaran, dan penambahan poin kedisiplinan siswa.</p>
        </a>

        <!-- Panggilan Orang Tua -->
        <a href="list_panggilan_ortu.php" class="glass-card" style="display: block; padding: 35px 30px; text-decoration: none; border-radius: var(--radius-xl); text-align: left;">
            <div style="background: rgba(14, 165, 233, 0.1); width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; border: 1px solid rgba(14, 165, 233, 0.2);">
                <svg style="width: 28px; height: 28px; color: var(--info);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <h3 style="color: var(--text-main); font-size: 1.3rem; margin-bottom: 10px;">Panggilan Orang Tua</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0; line-height: 1.6;">Pantau rekaman permohonan surat panggilan orang tua / wali untuk proses bimbingan konseling.</p>
        </a>

        <!-- Surat Perjanjian -->
        <a href="list_perjanjian.php" class="glass-card" style="display: block; padding: 35px 30px; text-decoration: none; border-radius: var(--radius-xl); text-align: left;">
            <div style="background: rgba(245, 158, 11, 0.1); width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; border: 1px solid rgba(245, 158, 11, 0.2);">
                <svg style="width: 28px; height: 28px; color: var(--warning);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </div>
            <h3 style="color: var(--text-main); font-size: 1.3rem; margin-bottom: 10px;">Surat Perjanjian</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0; line-height: 1.6;">Dokumentasi arsip surat perjanjian siswa (SP) dan komitmen penyelesaian pelanggaran berat.</p>
        </a>

        <!-- Siswa Pindah -->
        <a href="list_pindah.php" class="glass-card" style="display: block; padding: 35px 30px; text-decoration: none; border-radius: var(--radius-xl); text-align: left;">
            <div style="background: rgba(16, 185, 129, 0.1); width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; border: 1px solid rgba(16, 185, 129, 0.2);">
                <svg style="width: 28px; height: 28px; color: var(--success);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14"></path><path d="M12 5l7 7-7 7"></path></svg>
            </div>
            <h3 style="color: var(--text-main); font-size: 1.3rem; margin-bottom: 10px;">Laporan Kepindahan</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0; line-height: 1.6;">Rekap status dan riwayat pengajuan pemindahan data akademik siswa kelaur dari sekolah.</p>
        </a>

    </div>
</div>

<?php 
include ROOTPATH . "/includes/footer.php"; 
?>
