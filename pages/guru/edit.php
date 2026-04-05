<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";
include ROOTPATH . "/includes/header.php";

$kode_guru = $_GET["kode_guru"];
$result = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM guru WHERE kode_guru = '$kode_guru'"));
?>

<div class="glass-panel" style="max-width: 600px; margin: 40px auto; padding: 30px;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 30px;">Edit Data Guru</h2>

    <form action="/Poin_Pelanggaran_Siswa_XIIRPL4/process/guru_process.php" method="POST">
        <input type="hidden" name="action" value="edit" />
        
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Kode Guru</label>
            <input type="text" name="kode_guru" autocomplete="off" value="<?=$result['kode_guru']?>" required placeholder="Kode Guru" readonly style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-muted); cursor: not-allowed;" />
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Nama Guru</label>
            <input type="text" name="nama_guru" autocomplete="off" value="<?=$result['nama_pengguna']?>" required placeholder="Nama guru" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Username</label>
            <input type="text" name="username" autocomplete="off" value="<?=$result['username']?>" required placeholder="Username" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Ganti Password (Biarkan kosong jika tidak diganti)</label>
            <input type="password" name="password" autocomplete="off" placeholder="********" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Jabatan</label>
            <input type="text" name="jabatan" autocomplete="off" value="<?=$result['jabatan']?>" required placeholder="Jabatan" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Telepon / No. HP</label>
            <input type="number" name="telp" autocomplete="off" value="<?=$result['telp']?>" required placeholder="Telepon" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Role / Peran</label>
            <select name="role" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: var(--surface-bg); color: var(--text-main); cursor: pointer;">
                <option <?php if($result['role'] == 'guru'){ echo "selected"; } ?> value="guru">Guru</option>
                <option <?php if($result['role'] == 'bk'){ echo "selected"; } ?> value="bk">BK</option>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Status Aktif</label>
            <select name="aktif" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: var(--surface-bg); color: var(--text-main); cursor: pointer;">
                <option <?php if($result['aktif'] == 'Y'){ echo "selected"; } ?> value="Y">Aktif</option>
                <option <?php if($result['aktif'] == 'N'){ echo "selected"; } ?> value="N">Non-Aktif</option>
            </select>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary" style="flex: 1; padding: 12px; font-weight: bold; border-radius: 8px; font-size: 1rem;">Simpan Perubahan</button>
            <button type="button" class="btn" style="flex: 1; padding: 12px; font-weight: bold; border-radius: 8px; font-size: 1rem; background: var(--surface-border); color: var(--text-main);" onclick="window.location.href='/Poin_Pelanggaran_Siswa_XIIRPL4/pages/guru/list.php'">Batal</button>
        </div>
    </form>
</div>

<?php
include ROOTPATH . "/includes/footer.php";
?>