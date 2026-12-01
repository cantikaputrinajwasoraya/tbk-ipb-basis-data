<?php
// Variabel yang harus diisi sebelum include: $judul, $root, $aktif
$f = flash_get();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | TBK IPB</title>
    <link rel="stylesheet" href="<?= e($root) ?>/assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="wrap bar">
        <a class="brand" href="<?= e($root) ?>/index.php">
            <span class="logo">TBK</span><strong>IPB</strong>
            <small>Layanan Bimbingan &amp; Konseling Mahasiswa</small>
        </a>
        <nav>
            <a class="<?= $aktif === 'home' ? 'on' : '' ?>" href="<?= e($root) ?>/index.php">Beranda</a>
            <a class="<?= $aktif === 'pengajuan' ? 'on' : '' ?>" href="<?= e($root) ?>/pengajuan/index.php">Pengajuan</a>
            <a class="<?= $aktif === 'mahasiswa' ? 'on' : '' ?>" href="<?= e($root) ?>/mahasiswa/index.php">Mahasiswa</a>
        </nav>
    </div>
</header>
<main class="wrap">
<?php if ($f): ?>
    <div class="alert <?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
<?php endif; ?>
