<?php

if(!isset($_COOKIE['username'])){
    echo "<script>alert('anda belum login');window.location.href='/Poin_Pelanggaran_Siswa_XIIRPL4/login.php';</script>";
}
?>

<!-- Menandakan bahwa ini adalah dokumen HTML5 -->
<!DOCTYPE html>

<!-- Tag utama pembungkus seluruh halaman, dengan bahasa Indonesia -->
<html lang="id">

<head>
    <!-- Mengatur karakter huruf agar teks tampil dengan benar -->
    <meta charset="UTF-8" />
    
    <!-- Agar tampilan responsif di HP/Tablet -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Judul halaman yang tampil di tab browser -->
    <title>Poin Pelanggaran Siswa</title>
    <link rel="stylesheet" href="/Poin_Pelanggaran_Siswa_XIIRPL4/assets/css/style.css?v=<?= time(); ?>">

    <!-- Bagian untuk menulis style (CSS) -->
    <style>

    /* Layout utilities lokal jika diperlukan */
    .scroll { overflow-x: scroll; max-height: 700px; }
    .lebar { width: 600px; }

    /* bagian css template cetak dokumen */
    @page {
        size: A4;
        margin: 0;
    }
    .page {
        width: 210mm;
        min-height: 297mm;
        padding: 20mm;
        margin: 10mm auto;
        border: 1px solid #D3D3D3;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        box-sizing: border-box;
        position: relative;
    }
    @media print {
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            margin: 0;
            padding: 0;
            background-color: transparent;
        }
        body, .page {
            margin: 0;
            box-shadow: none;
            border: none;
            width: auto;
            height: auto; 
            background: none;
            margin-top: -100px;
        }
        .page {
            padding: 10mm 20mm; /* Adjust margins for print */
            margin-top: -180px;
        }
        .no-print{
            display: none;
        }
    }

    /* Header Style */
    .header {
        width: 100%;
        margin-top: -10px;
    }

    /* Content Style */
    .title {
        text-align: center;
        font-weight: bold;
        font-size: 14pt;
        text-transform: uppercase;
    }
    .content {
        text-align: justify;
    }
    .form-row {
        display: flex;
    }
    .label {
        width: 160px;
        flex-shrink: 0;
    }
    .separator {
        width: 10px;
        flex-shrink: 0;
    }
    .field {
        flex-grow: 1;
        border-bottom: 1px dotted black;
        position: relative;
        top: -5px; /* Adjust alignment with text */
    }
    .field-masalah {
        flex-grow: 1;
        border-bottom: 1px dotted black;
        position: relative;
        top: -5px; /* Adjust alignment with text */
        text-decoration: underline 1px dotted black;
        text-underline-offset: 7px;
    }
    .dotted-line {
        width: 100%;
        border-bottom: 1px dotted black;
        height: 20px;
        margin-bottom: 5px;
    }
    .indent {
        padding-left: 30px;
    }
    .statement {
        margin-top: 5px;
        margin-bottom: 5px;
        text-indent: 30px;
    }

    /* bagian tanda tangan */
    .signature-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 20px;
    }
    .sig-block {
        text-align: left;
        margin-bottom: 20px;
    }
    .sig-right {
        text-align: left;
        padding-left: 40px;
    }
    .sig-name {
        text-decoration: underline;
        margin-top: 60px;
    }
    .sig-name-plain {
        margin-top: 60px;
        text-decoration: underline;
        display: inline-block;
    }
    .footer-sig {
        text-align: center;
        margin-top: 10px;
    }
    .footer-sig .sig-name {
        display: inline-block;
        margin-top: 70px;
    }
    /* bagian css template cetak dokumen */

    /* button/tombol digantikan oleh assets/css/style.css */



    /* animasi icon panah kembali dan icon printer dalam tombol*/ 
    button {
    display: flex;
    height: 3em;
    align-items: center;
    justify-content: center;
    background-color: #eeeeee4b;
    border-radius: 3px;
    letter-spacing: 1px;
    transition: all 0.2s linear;
    cursor: pointer;
    border: none;
    background: #fff;
    }
    button > svg {
    margin-right: 5px;
    margin-left: 5px;
    font-size: 20px;
    transition: all 0.4s ease-in;
    }
    button:hover > svg {
    font-size: 1.2em;
    transform: translateX(-5px);
    }
    button:hover {
    box-shadow: 9px 9px 33px #d1d1d1, -9px -9px 33px #ffffff;
    transform: translateY(-2px);
    }

    
    .printer-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 20px;
    height: 100%;
    }
    .printer-container {
    height: 50%;
    width: 100%;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    }
    .printer-container svg {
    width: 100%;
    height: auto;
    transform: translateY(4px);
    }
    .printer-page-wrapper {
    width: 100%;
    height: 50%;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    }
    .printer-page {
    width: 70%;
    height: 10px;
    border: 1px solid black;
    background-color: white;
    transform: translateY(0px);
    transition: all 0.3s;
    transform-origin: top;
    }
    .print-btn:hover .printer-page {
    height: 16px;
    }
    /* animasi icon printer */
    </style>
</head>

<body>
    <!-- Bagian header (bagian atas halaman) -->
    <header class="modern-header no-print">
        <nav>
            <div style="display: flex; align-items: center; gap: 12px; cursor: pointer;" onclick="window.location.href='/Poin_Pelanggaran_Siswa_XIIRPL4/pages/dashboard.php'">
                <div style="background: linear-gradient(135deg, var(--primary), #a855f7); color: white; padding: 8px; border-radius: 10px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>
                </div>
                <h1 style="margin: 0; font-size: 1.4rem; font-weight: 800; background: linear-gradient(135deg, var(--primary), #a855f7); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: 0.5px; white-space: nowrap;">Sistem Poin Pelanggaran</h1>
            </div>
            
            <ul class="modern-nav-links">
            <?php
            if($_COOKIE['role'] == 'Guru BK' || $_COOKIE['role'] == 'Guru' || $_COOKIE['role'] == 'Wakasek' || $_COOKIE['role'] == 'Kepsek'){
            ?>
                <li><a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/dashboard.php" style="display: flex; align-items: center; gap: 6px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg> Dashboard</a></li>
                <li class="nav-dropdown">
                    <a href="#" style="display: flex; align-items: center; gap: 6px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path></svg> Data ▼</a>
                    <div class="nav-dropdown-content">
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/guru/list.php">Data Guru</a>
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/siswa/list.php">Data Siswa</a>
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/jenis_pelanggaran/list.php">Data Pelanggaran</a>
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/kelas/list.php">Data Kelas</a>
                    </div>
                </li>
                <li><a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/pelanggaran/add.php" style="display: flex; align-items: center; gap: 6px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg> Entri Pelanggaran</a></li>
                <li class="nav-dropdown">
                    <a href="#" style="display: flex; align-items: center; gap: 6px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16h16V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg> Laporan ▼</a>
                    <div class="nav-dropdown-content">
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/laporan/list_pelanggaran.php">Laporan Pelanggaran Siswa</a>
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/laporan/list_panggilan_ortu.php">Laporan Surat Panggilan Ortu</a>
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/laporan/list_perjanjian.php">Laporan Surat Perjanjian</a>
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/laporan/list_pindah.php">Laporan Surat Pindah</a>
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/laporan/list_rekapitulasi_surat_perjanjian.php">Rekapitulasi Surat Perjanjian</a>
                    </div>
                </li>
                <li class="nav-dropdown"> 
                    <a style="display: flex; align-items: center; gap: 6px; font-weight:700; color:var(--primary)" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg> <?php echo $_COOKIE['nama'];?> ▼</a>
                    <div class="nav-dropdown-content">
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/process/profil_process.php?action=edit">Edit Profil</a>
                        <div class="logout-btn"><a href="/Poin_Pelanggaran_Siswa_XIIRPL4/logout.php">Logout</a></div>
                    </div>
                </li>
            <?php
            } elseif($_COOKIE['role'] == 'siswa') {
            ?>
                <li><a href="/Poin_Pelanggaran_Siswa_XIIRPL4/pages/dashboard.php" style="display: flex; align-items: center; gap: 6px;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg> Dashboard</a></li>
                <li class="nav-dropdown"> 
                    <a style="display: flex; align-items: center; gap: 6px; font-weight:700; color:var(--primary)" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg> <?php echo $_COOKIE['nama'];?> ▼</a>
                    <div class="nav-dropdown-content">
                        <a href="/Poin_Pelanggaran_Siswa_XIIRPL4/process/profil_process.php?action=edit">Edit Profil</a>
                        <div class="logout-btn"><a href="/Poin_Pelanggaran_Siswa_XIIRPL4/logout.php">Logout</a></div>
                    </div>
                </li>
            <?php
            }
            ?>
            </ul>
        </nav>
    </header>

    <!-- Bagian utama halaman, tempat isi konten ditampilkan -->
    <main>


    <!-- 
    💡 Penjelasan ringkas struktur HTML-nya:
	•	<!DOCTYPE html> → Menentukan dokumen ini memakai standar HTML5.
	•	<html lang="id"> → Bahasa halaman adalah bahasa Indonesia.
	•	<head> → Bagian kepala, berisi pengaturan halaman (judul, karakter, style).
	•	<body> → Bagian isi tampilan halaman.
	•	<header> → Bagian atas, biasanya berisi judul dan menu navigasi.
	•	<nav> → Area navigasi untuk berpindah ke halaman lain.
	•	<ul> dan <li> → Menyusun daftar menu.
	•	<main> → Area utama yang nanti berisi konten dari halaman lain. 
    -->