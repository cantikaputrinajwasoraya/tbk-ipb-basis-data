<?php
/**
 * Konfigurasi koneksi database (PostgreSQL) - TBK IPB
 * Sesuaikan nilai di bawah dengan PostgreSQL di komputer Anda.
 */
$DB_HOST = 'localhost';
$DB_PORT = '5432';
$DB_NAME = 'konseling_ipb';
$DB_USER = 'postgres';
$DB_PASS = 'cantika231106@';

try {
    $pdo = new PDO(
        "pgsql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $ex) {
    http_response_code(500);
    die('Koneksi database gagal. Periksa config/db.php. Detail: ' . htmlspecialchars($ex->getMessage()));
}

session_start();

/* ---------- fungsi bantu ---------- */

// Escape output agar aman dari XSS
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

// Jam 13:00:00 -> 13:00
function jam($t) {
    return substr((string)$t, 0, 5);
}

// Pesan sekali tampil (flash) setelah redirect
function flash_set($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}
function flash_get() {
    $f = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
    unset($_SESSION['flash']);
    return $f;
}

// Token CSRF untuk form POST
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function csrf_check() {
    $ok = isset($_POST['csrf']) && isset($_SESSION['csrf'])
          && hash_equals($_SESSION['csrf'], $_POST['csrf']);
    if (!$ok) {
        http_response_code(400);
        die('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// Ubah error PostgreSQL menjadi pesan yang mudah dipahami pengguna.
// Pesan RAISE EXCEPTION dari trigger fase 3 (SQLSTATE P0001) ditampilkan apa adanya.
function pesan_db(PDOException $ex, $konteks = 'simpan') {
    $info  = $ex->errorInfo;
    $state = isset($info[0]) ? $info[0] : '';
    $msg   = isset($info[2]) ? $info[2] : $ex->getMessage();
    if ($state === 'P0001') {
        $baris = strtok($msg, "\n");
        return trim(preg_replace('/^ERROR:\s*/', '', $baris));
    }
    if ($state === '23505') return 'Data sudah ada (nilai harus unik).';
    if ($state === '23503') {
        return $konteks === 'hapus'
            ? 'Data tidak dapat dihapus karena masih dipakai oleh data lain (aturan RESTRICT).'
            : 'Data yang dirujuk tidak ditemukan.';
    }
    if ($state === '23514') return 'Isian melanggar aturan constraint database (cek format data).';
    if ($state === '22007' || $state === '22008') return 'Format tanggal tidak valid.';
    return 'Terjadi kesalahan pada database.';
}

// Pilihan tetap sesuai skema fase 3
function daftar_kategori() {
    return ['Akademik', 'Karier', 'Kesehatan Mental', 'Pribadi', 'Keluarga'];
}
function daftar_status() {
    return ['Menunggu', 'Diterima', 'Selesai', 'Ditolak', 'Dibatalkan'];
}
// Status berikutnya yang boleh dipilih (sesuai trigger: Menunggu->Diterima->Selesai, atau Menunggu->Ditolak/Dibatalkan)
function status_berikutnya($sekarang) {
    $map = [
        'Menunggu'  => ['Menunggu', 'Diterima', 'Ditolak', 'Dibatalkan'],
        'Diterima'  => ['Diterima', 'Selesai'],
        'Selesai'   => ['Selesai'],
        'Ditolak'   => ['Ditolak'],
        'Dibatalkan'=> ['Dibatalkan'],
    ];
    return isset($map[$sekarang]) ? $map[$sekarang] : [$sekarang];
}
