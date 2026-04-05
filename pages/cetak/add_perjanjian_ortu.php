<?php
define("ROOTPATH", $_SERVER["DOCUMENT_ROOT"] . "/Poin_Pelanggaran_Siswa_XIIRPL4");
include ROOTPATH . "/config/config.php";
include ROOTPATH . "/includes/header.php";

$title = "Surat Perjanjian Orang Tua";
$surat_target = "surat_perjanjian_ortu.php";
?>

<div class="glass-panel" style="max-width: 800px; margin: 40px auto; padding: 30px;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 30px;"><?php echo $title; ?></h2>

    <!-- Form Pilih NIS -->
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

        <h3 style="color: var(--warning); border-bottom: 1px solid var(--surface-border); padding-bottom: 10px; margin-bottom: 20px;">Lengkapi Data Orang Tua/Wali</h3>

        <div style="display: grid; grid-template-columns: 1fr; gap: 20px;">
            <?php foreach(["ayah" => "Ayah", "ibu" => "Ibu", "wali" => "Wali"] as $key => $label) { 
                if(!empty($row_ortu_wali[$key])) { ?>
                <div style="background: rgba(0,0,0,0.1); padding: 20px; border-radius: 8px; border: 1px solid var(--surface-border);">
                    <form action="<?php echo $surat_target; ?>" method="post">
                        <h4 style="color: var(--primary); margin-top: 0; margin-bottom: 15px;">Data <?php echo $label; ?></h4>
                        <input type="hidden" name="nis" value="<?php echo htmlspecialchars($nis); ?>">
                        <input type="hidden" name="id_ortu_wali" value="<?php echo $row_ortu_wali["id_ortu_wali"]; ?>">
                        <input type="hidden" name="orang_tua" value="<?php echo $key; ?>">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Nama <?php echo $label; ?></label>
                                <input type="text" name="nama_ortu" value="<?php echo htmlspecialchars($row_ortu_wali[$key]); ?>" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                            </div>
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Pekerjaan</label>
                                <input type="text" name="pekerjaan" value="<?php echo htmlspecialchars($row_ortu_wali["pekerjaan_".$key]); ?>" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                            </div>
                            <?php if ($surat_target == "surat_perjanjian_ortu.php") { ?>
                                <div class="form-group">
                                    <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" value="<?php echo htmlspecialchars($row_ortu_wali["tempat_lahir_".$key]); ?>" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                                </div>
                                <div class="form-group">
                                    <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" value="<?php echo htmlspecialchars($row_ortu_wali["tanggal_lahir_".$key]); ?>" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                                </div>
                            <?php } ?>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px; margin-bottom: 20px;">
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Alamat</label>
                                <textarea name="alamat" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); resize: vertical;"><?php echo htmlspecialchars($row_ortu_wali["alamat_".$key]); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">No. Hp/Telp</label>
                                <input type="number" name="no_telp" value="<?php echo htmlspecialchars($row_ortu_wali["no_telp_".$key]); ?>" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="padding: 10px 20px; border-radius: 6px; font-weight: bold;">Cetak Surat Berdasarkan <?php echo $label; ?></button>
                    </form>
                </div>
            <?php } 
            } ?>
            
            <?php if(empty($row_ortu_wali["ayah"]) && empty($row_ortu_wali["ibu"]) && empty($row_ortu_wali["wali"])) { ?>
                <div style="background: rgba(0,0,0,0.1); padding: 20px; border-radius: 8px; border: 1px solid var(--surface-border);">
                    <form action="<?php echo $surat_target; ?>" method="post">
                        <h4 style="color: var(--primary); margin-top: 0; margin-bottom: 15px;">Data Orang Tua / Wali Baru</h4>
                        <input type="hidden" name="nis" value="<?php echo htmlspecialchars($nis); ?>">
                        <input type="hidden" name="id_ortu_wali" value="<?php echo $row_ortu_wali["id_ortu_wali"]; ?>">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Nama Lengkap</label>
                                <input type="text" name="nama_ortu" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                            </div>
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Pekerjaan</label>
                                <input type="text" name="pekerjaan" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                            </div>
                            <?php if ($surat_target == "surat_perjanjian_ortu.php") { ?>
                                <div class="form-group">
                                    <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                                </div>
                                <div class="form-group">
                                    <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                                </div>
                            <?php } ?>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Alamat</label>
                                <textarea name="alamat" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); resize: vertical;"></textarea>
                            </div>
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">No. Hp/Telp</label>
                                <input type="number" name="no_telp" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                            </div>
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Hubungan</label>
                                <select name="orang_tua" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                                    <option value="ayah">Ayah</option>
                                    <option value="ibu">Ibu</option>
                                    <option value="wali">Wali</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="padding: 10px 20px; border-radius: 6px; font-weight: bold;">Simpan & Cetak Surat</button>
                    </form>
                </div>
            <?php } ?>
        </div>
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