<?php
// Menentukan lokasi root folder proyek di server
define("ROOTPATH", $_SERVER["DOCUMENT_ROOT"] . "/Poin_Pelanggaran_Siswa_XIIRPL4");
include ROOTPATH . "/config/config.php";
include ROOTPATH . "/includes/header.php";
?>

<div class="glass-panel" style="max-width: 600px; margin: 40px auto; padding: 30px;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 30px;">Surat Panggilan Orang Tua</h2>

    <form action="" method="post" style="display: flex; gap: 10px; margin-bottom: 30px;">
        <datalist id="nis" name="nis">
            <?php 
            $result = mysqli_query($conn, "SELECT nis, nama_siswa FROM siswa");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . htmlspecialchars($row["nis"]) . "'>" . htmlspecialchars($row["nis"]) . " - " . htmlspecialchars($row["nama_siswa"]) . "</option>";
            }
            ?>
        </datalist>
        <input type="text" name="nis" value="<?php echo isset($_POST["nis"]) ? htmlspecialchars($_POST["nis"]) : ""; ?>" list="nis" placeholder="Pilih NIS Siswa" autocomplete="off" style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" required>
        <button type="submit" class="btn btn-warning" style="padding: 12px 25px; border-radius: 8px; font-weight: bold;">Cek</button>
    </form>

    <?php
    if(isset($_POST["nis"])) {
        $raw_nis = $_POST["nis"];
        $nis = explode(" - ", $raw_nis)[0];
        $nis = trim($nis);
        
        $result_ortu_wali = mysqli_query($conn, "SELECT * FROM siswa JOIN ortu_wali USING(id_ortu_wali) WHERE nis = '$nis'");
        $row_ortu_wali = mysqli_fetch_assoc($result_ortu_wali);
        
        if($row_ortu_wali) {
    ?>
        <h3 style="color: var(--warning); border-bottom: 1px solid var(--surface-border); padding-bottom: 10px; margin-bottom: 20px;">Lengkapi Data Surat</h3>
        <form action="surat_panggilan_ortu.php" method="post">
            <input type="hidden" name="nis" value="<?php echo htmlspecialchars($nis); ?>">
            
            <div class="form-group" style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">No Surat</label>
                <input type="number" name="no_surat" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Tanggal</label>
                    <input type="date" name="tanggal" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Jam</label>
                    <input type="time" name="jam" value="08:00" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Keperluan</label>
                <textarea name="keperluan" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); resize: vertical; min-height: 100px;"></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; border-radius: 8px; font-weight: bold; font-size: 1.05rem;">Cetak Surat</button>
        </form>
    <?php 
        } else {
            echo "<div style='color: var(--danger); text-align: center; padding: 20px;'>Data siswa dengan NIS '$nis' tidak ditemukan. Pastikan NIS benar.</div>";
        }
    } 
    ?>
</div>

<?php 
include "../../includes/footer.php"; 
?>