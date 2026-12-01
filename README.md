# TBK IPB – Aplikasi Web CRUD (Proyek Basis Data Fase 4)

Aplikasi web sederhana (PHP native + PostgreSQL/PDO) untuk proses bisnis utama
**Pengajuan Konseling Mahasiswa**. Basis data memakai rancangan dan skrip Fase 3 (`database/konseling_ipb.sql`).

## Prasyarat
- PHP 7.4 atau lebih baru dengan ekstensi `pdo_pgsql` aktif (di `php.ini`: `extension=pdo_pgsql`)
- PostgreSQL 14+ dan pgAdmin 4

## Cara menjalankan
1. Buat database: `CREATE DATABASE konseling_ipb ENCODING 'UTF8' TEMPLATE template0;`
2. Buka Query Tool pada database `konseling_ipb`, jalankan seluruh isi `database/konseling_ipb.sql` (F5).
3. Edit `config/db.php` (host, port, nama database, user, password).
4. Dari folder proyek jalankan: `php -S localhost:8080` lalu buka http://localhost:8080
   (atau salin folder ke `htdocs`/`www` Apache lalu buka lewat browser).

## Fitur
| Entitas | Create | Read | Update | Delete |
|---|---|---|---|---|
| Pengajuan konseling | `pengajuan/create.php` | `pengajuan/index.php` | `pengajuan/edit.php` | `pengajuan/delete.php` |
| Mahasiswa | `mahasiswa/create.php` | `mahasiswa/index.php` | `mahasiswa/edit.php` | `mahasiswa/delete.php` |

Keamanan: prepared statement (PDO), escape output, token CSRF pada form POST, konfirmasi sebelum hapus.
Aturan bisnis (kuota jadwal, pengajuan aktif ganda, urutan status, syarat konselor sebaya) dijaga trigger database
dan pesannya ditampilkan di form.
