<?php
/* Validasi sisi server untuk form mahasiswa. Mengembalikan array pesan error. */
function validasi_mahasiswa($val, $cek_nim) {
    $errors = [];
    if ($cek_nim && !preg_match('/^[A-Z][0-9]{10}$/', $val['nim'])) {
        $errors[] = 'NIM wajib diisi: 1 huruf kapital diikuti 10 angka (contoh G6401241001).';
    }
    if ($val['nama'] === '' || mb_strlen($val['nama']) > 100) {
        $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
    }
    if ($val['departemen'] === '' || mb_strlen($val['departemen']) > 50) {
        $errors[] = 'Departemen wajib diisi (maksimal 50 karakter).';
    }
    if ($val['no_hp'] !== '' && !preg_match('/^[0-9]{10,15}$/', $val['no_hp'])) {
        $errors[] = 'No. HP harus 10-15 digit angka, atau dikosongkan.';
    }
    return $errors;
}
