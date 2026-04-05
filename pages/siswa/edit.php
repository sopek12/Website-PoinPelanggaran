<?php
// Pengecekan role user, jika siswa maka tidak bisa mengakses halaman ini
if($_COOKIE['role'] == 'siswa'){
    echo "<script>alert('anda tidak memiliki akses');window.location.href='/Poin_Pelanggaran_Siswa_XIIRPL4/pages/dashboard.php';</script>";
}

define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";
include ROOTPATH . "/includes/header.php";

$nis = $_GET['id'];
$query = "SELECT * FROM siswa JOIN ortu_wali USING(id_ortu_wali) JOIN kelas USING(id_kelas) JOIN tingkat USING(id_tingkat) JOIN program_keahlian USING(id_program_keahlian) WHERE nis = '$nis'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$kelas_sekarang = $row['tingkat'] . ' ' . $row['program_keahlian'] . ' ' . $row['rombel'];
?>

<div class="glass-panel" style="max-width: 800px; margin: 40px auto; padding: 30px;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 30px;">Edit Data Siswa</h2>

    <form action="/Poin_Pelanggaran_Siswa_XIIRPL4/process/siswa_process.php" method="POST">
        <input type="hidden" name="action" value="edit" />
        <input type="hidden" name="nis_lama" value="<?= htmlspecialchars($row['nis']) ?>" />
        <input type="hidden" name="id_ortu_wali" value="<?= htmlspecialchars($row['id_ortu_wali']) ?>" />

        <h3 style="color: var(--warning); border-bottom: 1px solid var(--surface-border); padding-bottom: 10px; margin-bottom: 20px;">Data Siswa</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div class="form-group">
                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">NIS</label>
                <input type="text" name="nis" autocomplete="off" required value="<?= htmlspecialchars($row['nis']) ?>" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
            </div>
            
            <div class="form-group">
                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Nama Siswa</label>
                <input type="text" name="nama_siswa" autocomplete="off" required value="<?= htmlspecialchars($row['nama_siswa']) ?>" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div class="form-group">
                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Jenis Kelamin</label>
                <div style="display: flex; gap: 20px; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2);">
                    <label style="color: var(--text-main); cursor: pointer;"><input type="radio" name="jenis_kelamin" value="Laki - Laki" required style="margin-right: 8px;" <?= $row['jenis_kelamin'] == 'Laki - Laki' ? 'checked' : '' ?> />Laki - Laki</label>
                    <label style="color: var(--text-main); cursor: pointer;"><input type="radio" name="jenis_kelamin" value="Perempuan" required style="margin-right: 8px;" <?= $row['jenis_kelamin'] == 'Perempuan' ? 'checked' : '' ?> />Perempuan</label>
                </div>
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Kelas</label>
                <datalist id="kelas">
                <?php
                    $query_kelas = mysqli_query($conn, "SELECT * FROM kelas JOIN program_keahlian USING(id_program_keahlian) JOIN tingkat USING(id_tingkat)");
                    while ($kelas = mysqli_fetch_assoc($query_kelas)) { 
                        $val = $kelas['tingkat'] . ' ' . $kelas['program_keahlian'] . ' ' . $kelas['rombel'];
                        echo "<option value='" . htmlspecialchars($val) . "'></option>"; 
                    }
                ?>
                </datalist>
                <input list="kelas" id="kelas_input" name="kelas" autocomplete="off" required value="<?= htmlspecialchars($kelas_sekarang) ?>" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 40px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Alamat Siswa</label>
            <textarea name="alamat_siswa" rows="3" autocomplete="off" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); resize: vertical;"><?= htmlspecialchars($row['alamat']) ?></textarea>
        </div>


        <h3 style="color: var(--warning); border-bottom: 1px solid var(--surface-border); padding-bottom: 10px; margin-bottom: 20px;">Data Orang Tua / Wali (Opsional)</h3>
        
        <div style="background: rgba(0,0,0,0.1); padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid var(--surface-border);">
            <h4 style="color: var(--primary); margin-top: 0; margin-bottom: 15px;">Ayah</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <input type="text" name="ayah" autocomplete="off" placeholder="Nama Ayah" value="<?= htmlspecialchars($row['ayah']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <input type="text" name="tempat_lahir_ayah" autocomplete="off" placeholder="Tempat Lahir Ayah" value="<?= htmlspecialchars($row['tempat_lahir_ayah']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <input type="date" name="tanggal_lahir_ayah" autocomplete="off" value="<?= $row['tanggal_lahir_ayah'] ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                <input type="text" name="pekerjaan_ayah" autocomplete="off" placeholder="Pekerjaan Ayah" value="<?= htmlspecialchars($row['pekerjaan_ayah']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <input type="number" name="telp_ayah" autocomplete="off" placeholder="No Telp Ayah" value="<?= htmlspecialchars($row['no_telp_ayah']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <textarea name="alamat_ayah" rows="1" placeholder="Alamat Ayah" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); resize: vertical;"><?= htmlspecialchars($row['alamat_ayah']) ?></textarea>
            </div>
        </div>

        <div style="background: rgba(0,0,0,0.1); padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid var(--surface-border);">
            <h4 style="color: var(--primary); margin-top: 0; margin-bottom: 15px;">Ibu</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <input type="text" name="ibu" autocomplete="off" placeholder="Nama Ibu" value="<?= htmlspecialchars($row['ibu']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <input type="text" name="tempat_lahir_ibu" autocomplete="off" placeholder="Tempat Lahir Ibu" value="<?= htmlspecialchars($row['tempat_lahir_ibu']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <input type="date" name="tanggal_lahir_ibu" autocomplete="off" value="<?= $row['tanggal_lahir_ibu'] ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                <input type="text" name="pekerjaan_ibu" autocomplete="off" placeholder="Pekerjaan Ibu" value="<?= htmlspecialchars($row['pekerjaan_ibu']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <input type="number" name="telp_ibu" autocomplete="off" placeholder="No Telp Ibu" value="<?= htmlspecialchars($row['no_telp_ibu']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <textarea name="alamat_ibu" rows="1" placeholder="Alamat Ibu" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); resize: vertical;"><?= htmlspecialchars($row['alamat_ibu']) ?></textarea>
            </div>
        </div>

        <div style="background: rgba(0,0,0,0.1); padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid var(--surface-border);">
            <h4 style="color: var(--primary); margin-top: 0; margin-bottom: 15px;">Wali</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <input type="text" name="wali" autocomplete="off" placeholder="Nama Wali" value="<?= htmlspecialchars($row['wali']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <input type="text" name="tempat_lahir_wali" autocomplete="off" placeholder="Tempat Lahir Wali" value="<?= htmlspecialchars($row['tempat_lahir_wali']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <input type="date" name="tanggal_lahir_wali" autocomplete="off" value="<?= $row['tanggal_lahir_wali'] ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                <input type="text" name="pekerjaan_wali" autocomplete="off" placeholder="Pekerjaan Wali" value="<?= htmlspecialchars($row['pekerjaan_wali']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <input type="number" name="telp_wali" autocomplete="off" placeholder="No Telp Wali" value="<?= htmlspecialchars($row['no_telp_wali']) ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
                <textarea name="alamat_wali" rows="1" placeholder="Alamat Wali" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main); resize: vertical;"><?= htmlspecialchars($row['alamat_wali']) ?></textarea>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <button type="button" class="btn" style="padding: 12px 25px; font-weight: bold; border-radius: 8px; font-size: 1rem; background: var(--surface-border); color: var(--text-main);" onclick="window.history.back()">Batal</button>
            <button type="submit" class="btn btn-primary" style="padding: 12px 25px; font-weight: bold; border-radius: 8px; font-size: 1rem;">Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php
include ROOTPATH . "/includes/footer.php";
?>
