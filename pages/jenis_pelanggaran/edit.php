<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";
include ROOTPATH . "/includes/header.php";

$id_jenis_pelanggaran = isset($_GET['id']) ? $_GET['id'] : '';
$result = null;
if ($id_jenis_pelanggaran) {
    $result = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jenis_pelanggaran WHERE id_jenis_pelanggaran = '$id_jenis_pelanggaran'"));
}
?>

<div class="glass-panel" style="max-width: 600px; margin: 40px auto; padding: 30px;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 30px;">Edit Data Jenis Pelanggaran</h2>

    <form action="/Poin_Pelanggaran_Siswa_XIIRPL4/process/jenis_pelanggaran_process.php" method="POST">
        <input type="hidden" name="action" value="edit" />
        <?php if ($id_jenis_pelanggaran): ?>
        <input type="hidden" name="id_jenis_pelanggaran" value="<?= $id_jenis_pelanggaran ?>" />
        <?php endif; ?>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Nama Pelanggaran</label>
            <input type="text" name="nama_pelanggaran" value="<?= $result ? htmlspecialchars($result['jenis']) : '' ?>" autocomplete="off" required placeholder="Contoh: Terlambat Masuk Kelas" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
        </div>

        <div class="form-group" style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Poin Pelanggaran</label>
            <input type="number" name="poin" value="<?= $result ? htmlspecialchars($result['poin']) : '' ?>" autocomplete="off" required placeholder="Contoh: 10" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--surface-border); background: rgba(0,0,0,0.2); color: var(--text-main);" />
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary" style="flex: 1; padding: 12px; font-weight: bold; border-radius: 8px; font-size: 1rem;">Simpan Perubahan</button>
            <button type="button" class="btn" style="flex: 1; padding: 12px; font-weight: bold; border-radius: 8px; font-size: 1rem; background: var(--surface-border); color: var(--text-main);" onclick="window.location.href='/Poin_Pelanggaran_Siswa_XIIRPL4/pages/jenis_pelanggaran/list.php'">Batal</button>
        </div>
    </form>
</div>

<?php
include ROOTPATH . "/includes/footer.php";
?>