<?php
require __DIR__ . '/config/db.php';
$judul = 'Beranda';
$root  = '.';
$aktif = 'home';

$total_mhs = (int)$pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
$per_status = [];
foreach (daftar_status() as $s) { $per_status[$s] = 0; }
foreach ($pdo->query("SELECT status_pengajuan, COUNT(*) AS n FROM pengajuan_konseling GROUP BY status_pengajuan") as $r) {
    $per_status[$r['status_pengajuan']] = (int)$r['n'];
}
$total_pengajuan = array_sum($per_status);

// Jadwal yang masih punya sisa kuota (view fase 3)
$jadwal = $pdo->query(
    "SELECT nama_konselor, jenis_konselor, hari, jam_mulai, jam_selesai, kuota, sisa_kuota
       FROM v_jadwal_sisa_kuota
      WHERE sisa_kuota > 0
      ORDER BY array_position(ARRAY['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'], hari::text), jam_mulai
      LIMIT 8"
)->fetchAll();

require __DIR__ . '/layout/header.php';
?>
<div class="head">
    <div>
        <h1>TBK IPB</h1>
        <p class="sub">Proses utama: <strong>Pengajuan Konseling Mahasiswa</strong> &mdash; mahasiswa memilih jadwal konselor, lalu pengajuan diproses hingga selesai.</p>
    </div>
    <a class="btn" href="pengajuan/create.php">+ Ajukan Konseling</a>
</div>

<div class="grid">
    <div class="stat"><b><?= e($total_pengajuan) ?></b><span>Total pengajuan</span></div>
    <div class="stat"><b><?= e($per_status['Menunggu']) ?></b><span>Menunggu</span></div>
    <div class="stat"><b><?= e($per_status['Diterima']) ?></b><span>Diterima</span></div>
    <div class="stat"><b><?= e($per_status['Selesai']) ?></b><span>Selesai</span></div>
    <div class="stat"><b><?= e($total_mhs) ?></b><span>Mahasiswa terdaftar</span></div>
</div>

<h2 style="color:#14306b;font-size:18px">Jadwal konselor yang masih tersedia</h2>
<div class="tw">
<table>
    <tr><th>Konselor</th><th>Jenis</th><th>Hari</th><th>Jam</th><th>Kuota</th><th>Sisa</th></tr>
    <?php foreach ($jadwal as $j): ?>
    <tr>
        <td><?= e($j['nama_konselor']) ?></td>
        <td><?= e($j['jenis_konselor']) ?></td>
        <td><?= e($j['hari']) ?></td>
        <td><?= e(jam($j['jam_mulai'])) ?> &ndash; <?= e(jam($j['jam_selesai'])) ?></td>
        <td><?= e($j['kuota']) ?></td>
        <td><strong><?= e($j['sisa_kuota']) ?></strong></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$jadwal): ?><tr><td colspan="6" class="muted">Belum ada jadwal dengan sisa kuota.</td></tr><?php endif; ?>
</table>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
