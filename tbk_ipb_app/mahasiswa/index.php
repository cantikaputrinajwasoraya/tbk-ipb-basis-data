<?php
require __DIR__ . '/../config/db.php';
$judul = 'Data Mahasiswa';
$root  = '..';
$aktif = 'mahasiswa';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = "SELECT m.nim, m.nama, m.departemen, m.no_hp, COUNT(p.id_pengajuan) AS jml_pengajuan
          FROM mahasiswa m
          LEFT JOIN pengajuan_konseling p ON p.nim = m.nim";
$params = [];
if ($q !== '') {
    $sql .= " WHERE m.nama ILIKE :q1 OR m.nim ILIKE :q2 OR m.departemen ILIKE :q3";
    $params[':q1'] = '%' . $q . '%';
    $params[':q2'] = '%' . $q . '%';
    $params[':q3'] = '%' . $q . '%';
}
$sql .= " GROUP BY m.nim, m.nama, m.departemen, m.no_hp ORDER BY m.nim";
$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

require __DIR__ . '/../layout/header.php';
?>
<div class="head">
    <div>
        <h1>Data Mahasiswa</h1>
        <p class="sub">Pengguna layanan konseling.</p>
    </div>
    <a class="btn" href="create.php">+ Tambah Mahasiswa</a>
</div>

<form class="filter" method="get">
    <input type="text" name="q" placeholder="Cari nama / NIM / departemen" value="<?= e($q) ?>">
    <button class="btn sec" type="submit">Cari</button>
    <a class="btn sec" href="index.php">Reset</a>
</form>

<div class="tw">
<table>
    <tr><th>NIM</th><th>Nama</th><th>Departemen</th><th>No. HP</th><th>Pengajuan</th><th>Aksi</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
        <td><?= e($r['nim']) ?></td>
        <td><?= e($r['nama']) ?></td>
        <td><?= e($r['departemen']) ?></td>
        <td><?= e($r['no_hp'] !== null ? $r['no_hp'] : '-') ?></td>
        <td><?= e($r['jml_pengajuan']) ?></td>
        <td>
            <a class="btn warn sm" href="edit.php?nim=<?= e(urlencode(trim($r['nim']))) ?>">Edit</a>
            <form class="inline" method="post" action="delete.php"
                  onsubmit="return confirm('Hapus mahasiswa <?= e($r['nama']) ?> (<?= e($r['nim']) ?>)?');">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="nim" value="<?= e(trim($r['nim'])) ?>">
                <button class="btn del sm" type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="muted">Tidak ada data.</td></tr><?php endif; ?>
</table>
</div>
<p class="muted">Total: <?= count($rows) ?> mahasiswa</p>
<?php require __DIR__ . '/../layout/footer.php'; ?>
