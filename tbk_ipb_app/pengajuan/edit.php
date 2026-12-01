<?php
require __DIR__ . '/../config/db.php';
$judul = 'Ubah Pengajuan';
$root  = '..';
$aktif = 'pengajuan';
$mode  = 'edit';

$id = isset($_GET['id']) ? $_GET['id'] : '';
if ($id === '' || !ctype_digit((string)$id)) {
    flash_set('err', 'ID pengajuan tidak valid.');
    header('Location: index.php');
    exit;
}
$id = (int)$id;

$st = $pdo->prepare(
    "SELECT p.id_pengajuan, p.nim, m.nama, p.id_jadwal, p.tanggal_pengajuan, p.kategori_masalah, p.status_pengajuan
       FROM pengajuan_konseling p JOIN mahasiswa m ON m.nim = p.nim
      WHERE p.id_pengajuan = :id"
);
$st->execute([':id' => $id]);
$lama = $st->fetch();
if (!$lama) {
    flash_set('err', 'Pengajuan tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$mhsInfo    = trim($lama['nim']) . ' - ' . $lama['nama'];
$statusOpsi = status_berikutnya($lama['status_pengajuan']);
$errors     = [];
// Data lama ditampilkan dulu di form (Update: tampilkan data lama -> ubah -> simpan)
$val = [
    'nim'       => trim($lama['nim']),
    'id_jadwal' => (string)$lama['id_jadwal'],
    'tanggal'   => $lama['tanggal_pengajuan'],
    'kategori'  => $lama['kategori_masalah'],
    'status'    => $lama['status_pengajuan'],
];

// Jadwal yang masih ada sisa kuota + jadwal yang sedang dipakai pengajuan ini
$js = $pdo->prepare(
    "SELECT id_jadwal, nama_konselor, jenis_konselor, hari, jam_mulai, jam_selesai, sisa_kuota
       FROM v_jadwal_sisa_kuota
      WHERE sisa_kuota > 0 OR id_jadwal = :cur
      ORDER BY nama_konselor, array_position(ARRAY['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'], hari::text), jam_mulai"
);
$js->execute([':cur' => (int)$lama['id_jadwal']]);
$jadwal = $js->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $val['id_jadwal'] = isset($_POST['id_jadwal']) ? trim($_POST['id_jadwal']) : '';
    $val['tanggal']   = isset($_POST['tanggal']) ? trim($_POST['tanggal']) : '';
    $val['kategori']  = isset($_POST['kategori']) ? trim($_POST['kategori']) : '';
    $val['status']    = isset($_POST['status']) ? trim($_POST['status']) : '';

    if ($val['id_jadwal'] === '' || !ctype_digit($val['id_jadwal'])) $errors[] = 'Jadwal konselor wajib dipilih.';
    $d = DateTime::createFromFormat('Y-m-d', $val['tanggal']);
    if (!$d || $d->format('Y-m-d') !== $val['tanggal']) $errors[] = 'Tanggal pengajuan wajib diisi dengan format yang benar.';
    if (!in_array($val['kategori'], daftar_kategori(), true)) $errors[] = 'Kategori masalah wajib dipilih.';
    if (!in_array($val['status'], $statusOpsi, true)) $errors[] = 'Status tidak diperbolehkan dari status saat ini.';

    if (!$errors) {
        try {
            $up = $pdo->prepare(
                "UPDATE pengajuan_konseling
                    SET id_jadwal = :jadwal, tanggal_pengajuan = :tgl,
                        kategori_masalah = :kat, status_pengajuan = :st
                  WHERE id_pengajuan = :id"
            );
            $up->execute([
                ':jadwal' => (int)$val['id_jadwal'],
                ':tgl'    => $val['tanggal'],
                ':kat'    => $val['kategori'],
                ':st'     => $val['status'],
                ':id'     => $id,
            ]);
            flash_set('ok', 'Pengajuan #' . $id . ' berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            $errors[] = pesan_db($ex, 'simpan');
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>
<h1>Ubah Pengajuan #<?= e($id) ?></h1>
<p class="sub">Ubah jadwal, tanggal, kategori, atau perbarui status pengajuan.</p>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
