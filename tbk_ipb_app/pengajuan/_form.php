<?php
/*
 * Form bersama untuk tambah & ubah pengajuan.
 * Variabel: $mode ('create'|'edit'), $val (nim, id_jadwal, tanggal, kategori, status),
 *           $mhs (create), $mhsInfo (edit), $jadwal, $statusOpsi (edit), $errors
 */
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

    <label for="nim">Mahasiswa *</label>
    <?php if ($mode === 'create'): ?>
        <select id="nim" name="nim" required>
            <option value="">-- pilih mahasiswa --</option>
            <?php foreach ($mhs as $m): ?>
                <option value="<?= e($m['nim']) ?>" <?= $val['nim'] === trim($m['nim']) ? 'selected' : '' ?>>
                    <?= e($m['nim']) ?> &ndash; <?= e($m['nama']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php else: ?>
        <input id="nim" type="text" value="<?= e($mhsInfo) ?>" readonly>
        <div class="hint">Mahasiswa pengaju tidak dapat diubah.</div>
    <?php endif; ?>

    <label for="id_jadwal">Jadwal konselor *</label>
    <select id="id_jadwal" name="id_jadwal" required>
        <option value="">-- pilih jadwal --</option>
        <?php foreach ($jadwal as $j): ?>
            <option value="<?= e($j['id_jadwal']) ?>" <?= (string)$val['id_jadwal'] === (string)$j['id_jadwal'] ? 'selected' : '' ?>>
                <?= e($j['nama_konselor']) ?> (<?= e($j['jenis_konselor']) ?>) &ndash;
                <?= e($j['hari']) ?> <?= e(jam($j['jam_mulai'])) ?>&ndash;<?= e(jam($j['jam_selesai'])) ?>
                &ndash; sisa kuota <?= e($j['sisa_kuota']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <div class="hint">Hanya jadwal yang masih memiliki sisa kuota yang ditampilkan.</div>

    <div class="row2">
        <div>
            <label for="tanggal">Tanggal pengajuan *</label>
            <input id="tanggal" type="date" name="tanggal" value="<?= e($val['tanggal']) ?>" required>
        </div>
        <div>
            <label for="kategori">Kategori masalah *</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- pilih kategori --</option>
                <?php foreach (daftar_kategori() as $k): ?>
                    <option value="<?= e($k) ?>" <?= $val['kategori'] === $k ? 'selected' : '' ?>><?= e($k) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <?php if ($mode === 'edit'): ?>
        <label for="status">Status pengajuan</label>
        <select id="status" name="status">
            <?php foreach ($statusOpsi as $s): ?>
                <option value="<?= e($s) ?>" <?= $val['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
        </select>
        <div class="hint">Urutan status: Menunggu &rarr; Diterima &rarr; Selesai (atau Menunggu &rarr; Ditolak/Dibatalkan).</div>
    <?php else: ?>
        <div class="hint">Status awal pengajuan baru otomatis <strong>Menunggu</strong>.</div>
    <?php endif; ?>

    <div class="actions">
        <button class="btn" type="submit">Simpan</button>
        <a class="btn sec" href="index.php">Batal</a>
    </div>
</form>
