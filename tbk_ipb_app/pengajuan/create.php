<?php
require __DIR__ . '/../config/db.php';
$judul = 'Tambah Pengajuan';
$root  = '..';
$aktif = 'pengajuan';
$mode  = 'create';

$val    = ['nim' => '', 'id_jadwal' => '', 'tanggal' => date('Y-m-d'), 'kategori' => '', 'status' => 'Menunggu'];
$errors = [];

$mhs = $pdo->query("SELECT nim, nama FROM mahasiswa ORDER BY nama")->fetchAll();
$jadwal = $pdo->query(
    "SELECT id_jadwal, nama_konselor, jenis_konselor, hari, jam_mulai, jam_selesai, sisa_kuota
       FROM v_jadwal_sisa_kuota
      WHERE sisa_kuota > 0
      ORDER BY nama_konselor, array_position(ARRAY['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'], hari::text), jam_mulai"
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $val['nim']       = isset($_POST['nim']) ? trim($_POST['nim']) : '';
    $val['id_jadwal'] = isset($_POST['id_jadwal']) ? trim($_POST['id_jadwal']) : '';
    $val['tanggal']   = isset($_POST['tanggal']) ? trim($_POST['tanggal']) : '';
    $val['kategori']  = isset($_POST['kategori']) ? trim($_POST['kategori']) : '';

    // Validasi sederhana (field wajib & format)
    if ($val['nim'] === '')       $errors[] = 'Mahasiswa wajib dipilih.';
    if ($val['id_jadwal'] === '' || !ctype_digit($val['id_jadwal'])) $errors[] = 'Jadwal konselor wajib dipilih.';
    $d = DateTime::createFromFormat('Y-m-d', $val['tanggal']);
    if (!$d || $d->format('Y-m-d') !== $val['tanggal']) $errors[] = 'Tanggal pengajuan wajib diisi dengan format yang benar.';
    if (!in_array($val['kategori'], daftar_kategori(), true)) $errors[] = 'Kategori masalah wajib dipilih.';

    if (!$errors) {
        try {
            $st = $pdo->prepare(
                "INSERT INTO pengajuan_konseling (nim, id_jadwal, tanggal_pengajuan, kategori_masalah, status_pengajuan)
                 VALUES (:nim, :jadwal, :tgl, :kat, 'Menunggu')"
            );
            $st->execute([
                ':nim'    => $val['nim'],
                ':jadwal' => (int)$val['id_jadwal'],
                ':tgl'    => $val['tanggal'],
                ':kat'    => $val['kategori'],
            ]);
            flash_set('ok', 'Pengajuan konseling berhasil ditambahkan dengan status Menunggu.');
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            $errors[] = pesan_db($ex, 'simpan');   // mis. kuota penuh / pengajuan aktif ganda (trigger)
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>
<h1>Tambah Pengajuan Konseling</h1>
<p class="sub">Isi data pengajuan. Aturan kuota, pengajuan ganda, dan syarat konselor sebaya dicek otomatis oleh database.</p>
<?php require __DIR__ . '/_form.php'; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
