<?php
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
csrf_check();

$nim = isset($_POST['nim']) ? trim($_POST['nim']) : '';
try {
    $st = $pdo->prepare("DELETE FROM mahasiswa WHERE nim = :nim");
    $st->execute([':nim' => $nim]);
    if ($st->rowCount() > 0) {
        flash_set('ok', 'Mahasiswa ' . $nim . ' berhasil dihapus.');
    } else {
        flash_set('err', 'Mahasiswa tidak ditemukan.');
    }
} catch (PDOException $ex) {
    // FK ON DELETE RESTRICT: masih punya pengajuan atau terdaftar sebagai konselor sebaya
    if ($ex->errorInfo[0] === '23503') {
        flash_set('err', 'Mahasiswa ' . $nim . ' tidak dapat dihapus karena masih memiliki pengajuan konseling atau terdaftar sebagai konselor sebaya.');
    } else {
        flash_set('err', pesan_db($ex, 'hapus'));
    }
}
header('Location: index.php');
exit;
