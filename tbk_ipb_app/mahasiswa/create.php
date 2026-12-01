<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/_validasi.php';
$judul = 'Tambah Mahasiswa';
$root  = '..';
$aktif = 'mahasiswa';
$mode  = 'create';
$val   = ['nim' => '', 'nama' => '', 'departemen' => '', 'no_hp' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($val as $k => $v) {
        $val[$k] = isset($_POST[$k]) ? trim($_POST[$k]) : '';
    }
    $errors = validasi_mahasiswa($val, true);
    if (!$errors) {
        try {
            $st = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, departemen, no_hp) VALUES (:nim, :nama, :dep, :hp)");
            $st->execute([
                ':nim'  => $val['nim'],
                ':nama' => $val['nama'],
                ':dep'  => $val['departemen'],
                ':hp'   => $val['no_hp'] === '' ? null : $val['no_hp'],
            ]);
            flash_set('ok', 'Mahasiswa ' . $val['nama'] . ' berhasil ditambahkan.');
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            $errors[] = $ex->errorInfo[0] === '23505' ? 'NIM sudah terdaftar.' : pesan_db($ex, 'simpan');
        }
    }
}
require __DIR__ . '/../layout/header.php';
?>
<h1>Tambah Mahasiswa</h1>
<p class="sub">Daftarkan mahasiswa pengguna layanan konseling.</p>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
