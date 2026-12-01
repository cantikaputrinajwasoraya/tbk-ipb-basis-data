<?php
require __DIR__ . '/../config/db.php';
$judul = 'Daftar Pengajuan Konseling';
$root  = '..';
$aktif = 'pengajuan';

$status = isset($_GET['status']) ? $_GET['status'] : '';
$q      = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "SELECT p.id_pengajuan, m.nim, m.nama AS mahasiswa, k.nama AS konselor, k.jenis_konselor,
               j.hari, j.jam_mulai, j.jam_selesai, p.tanggal_pengajuan, p.kategori_masalah, p.status_pengajuan
          FROM pengajuan_konseling p
          JOIN mahasiswa m           ON m.nim = p.nim
          JOIN jadwal_ketersediaan j ON j.id_jadwal = p.id_jadwal
          JOIN konselor k            ON k.id_konselor = j.id_konselor
         WHERE 1 = 1";
$params = [];
if (in_array($status, daftar_status(), true)) {
    $sql .= " AND p.status_pengajuan = :status";
    $params[':status'] = $status;
}
if ($q !== '') {
    $sql .= " AND (m.nama ILIKE :q1 OR m.nim ILIKE :q2 OR k.nama ILIKE :q3)";
    $params[':q1'] = '%' . $q . '%';
    $params[':q2'] = '%' . $q . '%';
    $params[':q3'] = '%' . $q . '%';
}
$sql .= " ORDER BY p.tanggal_pengajuan DESC, p.id_pengajuan DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

require __DIR__ . '/../layout/header.php';
?>
<div class="head">
    <div>
        <h1>Pengajuan Konseling</h1>
        <p class="sub">Daftar seluruh pengajuan beserta mahasiswa, konselor, dan jadwalnya.</p>
    </div>
    <a class="btn" href="create.php">+ Tambah Pengajuan</a>
</div>

<form class="filter" method="get">
    <input type="text" name="q" placeholder="Cari nama / NIM / konselor" value="<?= e($q) ?>">
    <select name="status">
        <option value="">Semua status</option>
        <?php foreach (daftar_status() as $s): ?>
            <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn sec" type="submit">Filter</button>
    <a class="btn sec" href="index.php">Reset</a>
</form>

<div class="tw">
<table>
    <tr>
        <th>No</th><th>Mahasiswa</th><th>Konselor</th><th>Jadwal</th>
        <th>Tanggal</th><th>Kategori</th><th>Status</th><th>Aksi</th>
    </tr>
    <?php foreach ($rows as $r): ?>
    <tr>
        <td><?= e($r['id_pengajuan']) ?></td>
        <td><?= e($r['mahasiswa']) ?><br><small class="muted"><?= e($r['nim']) ?></small></td>
        <td><?= e($r['konselor']) ?><br><small class="muted"><?= e($r['jenis_konselor']) ?></small></td>
        <td><?= e($r['hari']) ?>, <?= e(jam($r['jam_mulai'])) ?>&ndash;<?= e(jam($r['jam_selesai'])) ?></td>
        <td><?= e($r['tanggal_pengajuan']) ?></td>
        <td><?= e($r['kategori_masalah']) ?></td>
        <td><span class="badge b-<?= e($r['status_pengajuan']) ?>"><?= e($r['status_pengajuan']) ?></span></td>
        <td>
            <a class="btn warn sm" href="edit.php?id=<?= e($r['id_pengajuan']) ?>">Edit</a>
            <form class="inline" method="post" action="delete.php"
                  onsubmit="return confirm('Hapus pengajuan #<?= e($r['id_pengajuan']) ?> milik <?= e($r['mahasiswa']) ?>?');">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= e($r['id_pengajuan']) ?>">
                <button class="btn del sm" type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="8" class="muted">Tidak ada data.</td></tr><?php endif; ?>
</table>
</div>
<p class="muted">Total: <?= count($rows) ?> pengajuan</p>
<?php require __DIR__ . '/../layout/footer.php'; ?>
