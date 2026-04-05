<?php
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/Poin_Pelanggaran_Siswa_XIIRPL4');
include ROOTPATH . "/config/config.php";
include ROOTPATH . "/includes/header.php";

$id_kelas = isset($_GET['id']) ? $_GET['id'] : '';
$result = null;
if ($id_kelas) {
    $result = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kelas WHERE id_kelas = '$id_kelas'"));
}
?>

<div class="glass-panel" style="max-width: 500px; margin: 40px auto; padding: 40px;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 30px;">Edit Data Kelas</h2>

    <form action="/Poin_Pelanggaran_Siswa_XIIRPL4/process/kelas_process.php" method="POST">
        <input type="hidden" name="action" value="edit" />
        <?php if ($id_kelas): ?>
        <input type="hidden" name="id_kelas" value="<?= htmlspecialchars($id_kelas) ?>" />
        <?php endif; ?>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Tingkat (Kelas)</label>
            <select name="id_tingkat" required>
                <option value="" disabled>Pilih Tingkat</option>
                <?php
                $q_tingkat = mysqli_query($conn, "SELECT * FROM tingkat ORDER BY tingkat ASC");
                while($rt = mysqli_fetch_assoc($q_tingkat)){
                    $selected = ($result && $result['id_tingkat'] == $rt['id_tingkat']) ? 'selected' : '';
                    echo '<option value="'.$rt['id_tingkat'].'" '.$selected.'>'.htmlspecialchars($rt['tingkat']).'</option>';
                }
                ?>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Program Keahlian</label>
            <select name="id_program_keahlian" required>
                <option value="" disabled>Pilih Program Keahlian</option>
                <?php
                $q_prog = mysqli_query($conn, "SELECT * FROM program_keahlian ORDER BY program_keahlian ASC");
                while($rp = mysqli_fetch_assoc($q_prog)){
                    $selected = ($result && $result['id_program_keahlian'] == $rp['id_program_keahlian']) ? 'selected' : '';
                    echo '<option value="'.$rp['id_program_keahlian'].'" '.$selected.'>'.htmlspecialchars($rp['program_keahlian']).' ('.htmlspecialchars($rp['deskripsi']).')</option>';
                }
                ?>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Rombongan Belajar (Rombel)</label>
            <input type="number" name="rombel" autocomplete="off" value="<?= $result ? htmlspecialchars($result['rombel']) : '' ?>" required placeholder="Contoh Angka: 1, 2, atau 3" />
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; color: var(--text-main); font-weight: 500;">Wali Kelas</label>
            <select name="kode_guru" required>
                <option value="" disabled>Pilih Wali Kelas</option>
                <?php
                $q_guru = mysqli_query($conn, "SELECT kode_guru, nama_pengguna FROM guru ORDER BY nama_pengguna ASC");
                while($rg = mysqli_fetch_assoc($q_guru)){
                    $selected = ($result && $result['kode_guru'] == $rg['kode_guru']) ? 'selected' : '';
                    echo '<option value="'.htmlspecialchars($rg['kode_guru']).'" '.$selected.'>'.htmlspecialchars($rg['nama_pengguna']).'</option>';
                }
                ?>
            </select>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 35px;">
            <button type="submit" class="btn btn-primary" style="flex: 1; padding: 12px; font-weight: bold; border-radius: 8px; font-size: 1rem;">Simpan Perubahan</button>
            <button type="button" class="btn" style="flex: 1; padding: 12px; font-weight: bold; border-radius: 8px; font-size: 1rem; background: var(--surface-border); color: var(--text-main);" onclick="window.history.back()">Batal</button>
        </div>
    </form>
</div>

<?php
include ROOTPATH . "/includes/footer.php";
?>
