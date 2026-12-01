<?php
/* Form bersama tambah & ubah mahasiswa. Variabel: $mode, $val (nim, nama, departemen, no_hp), $errors */
?>
<?php if (!empty($errors)): ?>
    <div class="alert err">
        <strong>Data belum bisa disimpan:</strong>
        <ul style="margin:6px 0 0 18px;padding:0">
            <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="card" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <label for="nim">NIM *</label>
    <input id="nim" type="text" name="nim" maxlength="11" value="<?= e($val['nim']) ?>"
           placeholder="mis. G6401241001" <?= $mode === 'edit' ? 'readonly' : 'required' ?>>
    <div class="hint">Format NIM IPB: 1 huruf kapital + 10 angka.</div>

    <label for="nama">Nama lengkap *</label>
    <input id="nama" type="text" name="nama" maxlength="100" value="<?= e($val['nama']) ?>" required>

    <div class="row2">
        <div>
            <label for="departemen">Departemen *</label>
            <input id="departemen" type="text" name="departemen" maxlength="50" value="<?= e($val['departemen']) ?>" required>
        </div>
        <div>
            <label for="no_hp">No. HP (opsional)</label>
            <input id="no_hp" type="text" name="no_hp" maxlength="15" value="<?= e($val['no_hp']) ?>" placeholder="10-15 digit angka">
        </div>
    </div>

    <div class="actions">
        <button class="btn" type="submit">Simpan</button>
        <a class="btn sec" href="index.php">Batal</a>
    </div>
</form>
