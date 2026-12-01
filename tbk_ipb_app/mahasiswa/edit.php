<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/_validasi.php';
$judul = 'Ubah Mahasiswa';
$root  = '..';
$aktif = 'mahasiswa';
$mode  = 'edit';

$nim = isset($_GET['nim']) ? trim($_GET['nim']) : '';
$st = $pdo->prepare("SELECT nim, nama, departemen, no_hp FROM mahasiswa WHERE nim = :nim");
$st->execute([':nim' => $nim]);
$lama = $st->fetch();
if (!$lama) {
    flash_set('err', 'Mahasiswa tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$val = [
    'nim'        => trim($lama['nim']),
    'nama'       => $lama['nama'],
    'departemen' => $lama['departemen'],
    'no_hp'      => $lama['no_hp'] === null ? '' : $lama['no_hp'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $val['nama']       = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $val['departemen'] = isset($_POST['departemen']) ? trim($_POST['departemen']) : '';
    $val['no_hp']      = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
    $errors = validasi_mahasiswa($val, false);
    if (!$errors) {
        try {
            $up = $pdo->prepare("UPDATE mahasiswa SET nama = :nama, departemen = :dep, no_hp = :hp WHERE nim = :nim");
            $up->execute([
                ':nama' => $val['nama'],
                ':dep'  => $val['departemen'],
                ':hp'   => $val['no_hp'] === '' ? null : $val['no_hp'],
                ':nim'  => $val['nim'],
            ]);
            flash_set('ok', 'Data mahasiswa ' . $val['nim'] . ' berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            $errors[] = pesan_db($ex, 'simpan');
        }
    }
}
require __DIR__ . '/../layout/header.php';
?>
<h1>Ubah Mahasiswa</h1>
<p class="sub">NIM tidak dapat diubah.</p>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
