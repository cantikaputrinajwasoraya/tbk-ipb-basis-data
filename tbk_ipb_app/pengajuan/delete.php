<?php
require __DIR__ . '/../config/db.php';

// Hapus hanya lewat POST + token CSRF (konfirmasi confirm() ada di halaman daftar)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
csrf_check();

$id = isset($_POST['id']) ? $_POST['id'] : '';
if ($id === '' || !ctype_digit((string)$id)) {
    flash_set('err', 'ID pengajuan tidak valid.');
    header('Location: index.php');
    exit;
}

try {
    $st = $pdo->prepare("DELETE FROM pengajuan_konseling WHERE id_pengajuan = :id");
    $st->execute([':id' => (int)$id]);
    if ($st->rowCount() > 0) {
        flash_set('ok', 'Pengajuan #' . (int)$id . ' berhasil dihapus.');
    } else {
        flash_set('err', 'Pengajuan tidak ditemukan.');
    }
} catch (PDOException $ex) {
    // Pengajuan yang sudah punya sesi konseling ditolak oleh FK ON DELETE RESTRICT
    if ($ex->errorInfo[0] === '23503') {
        flash_set('err', 'Pengajuan #' . (int)$id . ' tidak dapat dihapus karena sudah memiliki sesi konseling.');
    } else {
        flash_set('err', pesan_db($ex, 'hapus'));
    }
}
header('Location: index.php');
exit;
