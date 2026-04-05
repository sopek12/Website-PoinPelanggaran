<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";
include ROOTPATH . "/includes/header.php";
?>

<div class="glass-panel" style="max-width: 800px; margin: 40px auto; padding: 30px;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 30px;">Surat Pindah Sekolah</h2>

    <form action="" method="post" style="display: flex; gap: 10px; align-items: center; justify-content: center; margin-bottom: 40px;">
        <datalist id="nis" name="nis">
            <?php 
            $result = mysqli_query($conn, "SELECT nis, nama_siswa FROM siswa");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . htmlspecialchars($row['nis']) . "'>" . htmlspecialchars($row['nis']) . " - " . htmlspecialchars($row['nama_siswa']) . "</option>";
            }
            ?>
        </datalist>
        <input type="text" name="nis" value="<?= isset($_POST['nis']) ? htmlspecialchars($_POST['nis']) : '' ?>" list="nis" placeholder="Pilih NIS Siswa" autocomplete="off" style="padding: 12px 20px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); width: 300px;">
        <button type="submit" class="btn btn-warning" style="padding: 12px 25px; font-weight: bold; border-radius: 8px;">Cek Data Pribadi</button>
    </form>

    <?php
    if(isset($_POST['nis'])) {
        $raw_nis = $_POST['nis'];
        $nis = explode(" - ", $raw_nis)[0];
        $nis = trim($nis);
        
        $result_ortu_wali = mysqli_query($conn, "SELECT * FROM siswa JOIN ortu_wali USING(id_ortu_wali) WHERE nis = '$nis'");
        $row_ortu_wali = mysqli_fetch_assoc($result_ortu_wali);
        
        if($row_ortu_wali) {
    ?>

        <form action="surat_pindah_sekolah.php" method="post">
            <h3 style="color: var(--warning); border-bottom: 1px solid var(--surface-border); padding-bottom: 10px; margin-bottom: 20px;">Input Data Pindah</h3>
            
            <input type="hidden" name="nis" value="<?= htmlspecialchars($nis) ?>">
            <input type="hidden" name="id_ortu_wali" value="<?= htmlspecialchars($row_ortu_wali['id_ortu_wali'] ?? '') ?>">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">No Surat</label>
                    <input type="number" name="no_surat" required placeholder="Contoh: 021" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Pindah Ke</label>
                    <input type="text" name="pindah_ke" required placeholder="Nama Sekolah Tujuan" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Alasan Pindah</label>
                <textarea name="alasan_pindah" required rows="3" placeholder="Alasan utama pindah..." style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); resize: vertical;"></textarea>
            </div>

            <h3 style="color: var(--warning); border-bottom: 1px solid var(--surface-border); padding-bottom: 10px; margin-bottom: 20px; margin-top: 40px;">Pilih Penanggung Jawab Pindah</h3>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                
            <?php if(!empty($row_ortu_wali["ayah"])) { ?>
                <div style="background: rgba(0,0,0,0.1); padding: 20px; border-radius: 8px; border: 1px solid var(--surface-border); text-align: center;">
                    <h4 style="color: var(--primary); margin-top: 0; margin-bottom: 15px;">Data Ayah</h4>
                    <p style="margin: 0 0 10px 0; font-size: 0.9em; color: var(--text-muted);"><strong>Nama:</strong> <?= htmlspecialchars($row_ortu_wali['ayah']) ?></p>
                    <button type="submit" name="btn_cetak" value="ayah" class="btn btn-primary" style="width: 100%; padding: 10px; border-radius: 6px;">Cetak via Ayah</button>
                    <!-- using hidden fields array mapping for server -->
                    <input type="hidden" name="nama_ortu_ayah" value="<?= htmlspecialchars($row_ortu_wali['ayah']) ?>">
                    <input type="hidden" name="alamat_ayah" value="<?= htmlspecialchars($row_ortu_wali['alamat_ayah']) ?>">
                </div>
            <?php } ?>

            <?php if(!empty($row_ortu_wali["ibu"])) { ?>
                <div style="background: rgba(0,0,0,0.1); padding: 20px; border-radius: 8px; border: 1px solid var(--surface-border); text-align: center;">
                    <h4 style="color: var(--primary); margin-top: 0; margin-bottom: 15px;">Data Ibu</h4>
                    <p style="margin: 0 0 10px 0; font-size: 0.9em; color: var(--text-muted);"><strong>Nama:</strong> <?= htmlspecialchars($row_ortu_wali['ibu']) ?></p>
                    <button type="submit" name="btn_cetak" value="ibu" class="btn btn-primary" style="width: 100%; padding: 10px; border-radius: 6px;">Cetak via Ibu</button>
                    <input type="hidden" name="nama_ortu_ibu" value="<?= htmlspecialchars($row_ortu_wali['ibu']) ?>">
                    <input type="hidden" name="alamat_ibu" value="<?= htmlspecialchars($row_ortu_wali['alamat_ibu']) ?>">
                </div>
            <?php } ?>

            <?php if(!empty($row_ortu_wali["wali"])) { ?>
                <div style="background: rgba(0,0,0,0.1); padding: 20px; border-radius: 8px; border: 1px solid var(--surface-border); text-align: center;">
                    <h4 style="color: var(--primary); margin-top: 0; margin-bottom: 15px;">Data Wali</h4>
                    <p style="margin: 0 0 10px 0; font-size: 0.9em; color: var(--text-muted);"><strong>Nama:</strong> <?= htmlspecialchars($row_ortu_wali['wali']) ?></p>
                    <button type="submit" name="btn_cetak" value="wali" class="btn btn-primary" style="width: 100%; padding: 10px; border-radius: 6px;">Cetak via Wali</button>
                    <input type="hidden" name="nama_ortu_wali" value="<?= htmlspecialchars($row_ortu_wali['wali']) ?>">
                    <input type="hidden" name="alamat_wali" value="<?= htmlspecialchars($row_ortu_wali['alamat_wali']) ?>">
                </div>
            <?php } ?>

            <?php if(empty($row_ortu_wali["ayah"]) && empty($row_ortu_wali["ibu"]) && empty($row_ortu_wali["wali"])) { ?>
                <div style="background: rgba(0,0,0,0.1); padding: 20px; border-radius: 8px; border: 1px solid var(--surface-border); grid-column: 1 / -1;">
                    <h4 style="color: var(--warning); margin-top: 0; margin-bottom: 15px; text-align: center;">Tidak Ada Data Orang Tua / Wali - Input Manual</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Nama Orang Tua / Wali</label>
                            <input type="text" name="nama_ortu_manual" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Status Hubungan</label>
                            <select name="orang_tua_manual" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: var(--surface-bg); color: var(--text-main);">
                                <option value="ayah">Ayah</option>
                                <option value="ibu">Ibu</option>
                                <option value="wali">Wali</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Alamat</label>
                        <textarea name="alamat_manual" rows="2" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); resize: vertical;"></textarea>
                    </div>
                    <button type="submit" name="btn_cetak" value="manual" class="btn btn-warning" style="width: 100%; padding: 12px; border-radius: 8px; margin-top: 20px; font-weight: bold;">Cetak Surat</button>
                </div>
            <?php } ?>
            </div>
            
        </form>

    <?php 
        } else {
            echo "<div style='color: var(--danger); text-align: center; padding: 20px;'>Data siswa dengan NIS '$nis' tidak ditemukan. Pastikan NIS benar.</div>";
        }
    } 
    ?>
    
    <script>
    // Menyertakan input 'orang_tua', 'nama_ortu', dan 'alamat' secara dinamis berdasarkan tombol yang ditekan 
    // agar kompatibel dengan file surat_pindah_sekolah.php versi lama tanpa error
    document.querySelector("form[action='surat_pindah_sekolah.php']").addEventListener("submit", function(e) {
        var clickedBtn = e.submitter;
        var mode = clickedBtn.value;
        
        var hiddenOrangTua = document.createElement("input");
        hiddenOrangTua.type = "hidden";
        hiddenOrangTua.name = "orang_tua";
        hiddenOrangTua.value = mode;
        this.appendChild(hiddenOrangTua);

        if(mode !== 'manual') {
            var namaOrtu = document.querySelector("input[name='nama_ortu_" + mode + "']").value;
            var alamatOrtu = document.querySelector("input[name='alamat_" + mode + "']").value;

            var hiddenNama = document.createElement("input");
            hiddenNama.type = "hidden";
            hiddenNama.name = "nama_ortu";
            hiddenNama.value = namaOrtu;
            this.appendChild(hiddenNama);

            var hiddenAlamat = document.createElement("input");
            hiddenAlamat.type = "hidden";
            hiddenAlamat.name = "alamat";
            hiddenAlamat.value = alamatOrtu;
            this.appendChild(hiddenAlamat);
        } else {
            // Mode manual merename field
            document.querySelector("input[name='nama_ortu_manual']").name = "nama_ortu";
            document.querySelector("select[name='orang_tua_manual']").name = "orang_tua";
            document.querySelector("textarea[name='alamat_manual']").name = "alamat";
        }
    });
    </script>
</div>

<?php 
include "../../includes/footer.php"; 
?>
