# Suara Komunitas

Portal berita dan blog komunitas berbasis Laravel. Dibuat sebagai Tugas Pengganti UTS.

## Deskripsi

Informasi kegiatan komunitas (kampus, RT/RW, kelompok hobi) sering tersebar di grup chat sehingga mudah tenggelam dan sulit dicari. Suara Komunitas menyediakan satu tempat bagi anggota komunitas untuk menulis, mengelompokkan, dan membaca artikel, serta berdiskusi lewat komentar.

## Fitur Utama

- Autentikasi: register, login, dan logout (laravel/ui + Bootstrap).
- Dua peran pengguna: **admin** dan **writer** (penulis).
- Halaman publik: beranda artikel, detail artikel, filter kategori dan tag, serta pencarian judul.
- CRUD Artikel dengan kategori, banyak tag, status draft/published, dan gambar sampul.
- CRUD Kategori dan Tag (khusus admin).
- Komentar pada artikel (tambah dan hapus).
- Otorisasi dengan Policy dan Gate: penulis hanya bisa mengubah atau menghapus artikel dan komentarnya sendiri, admin dapat mengelola semuanya.
- Validasi pada semua form dan proteksi CSRF.
- Seeder untuk data demo.

## Teknologi

- PHP 8.3 dan Laravel 13
- MySQL
- Blade dan Bootstrap 5 (laravel/ui)
- Vite, Node.js, Composer
- Git dan GitHub

## Struktur Database

Tabel: `users`, `categories`, `tags`, `articles`, `article_tag` (pivot), `comments`.

- User 1 : N Article
- Category 1 : N Article
- Article N : M Tag (melalui `article_tag`)
- Article 1 : N Comment
- User 1 : N Comment

## Cara Menjalankan

Prasyarat: PHP 8.2 atau lebih baru, Composer, Node.js, HeidiSQL lewat Laragon, dan Git.

1. Clone repository dan pasang dependensi:

```bash
git clone https://github.com/MrShyncore/suara-komunitas.git
cd suara-komunitas
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
```

(Di Linux atau macOS, ganti `copy` dengan `cp`.)

2. Buat database kosong di HeidiSQL ,`suara_komunitas`.

3. Buka file `.env`, lalu pastikan bagian database seperti ini (ubah `DB_CONNECTION` ke `mysql` jika masih `sqlite`):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=suara_komunitas
DB_USERNAME=root
DB_PASSWORD=
```

4. Buat tabel, isi data demo, dan jalankan:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

5. Buka `http://127.0.0.1:8000`.

## Akun Demo (dari seeder)

| Peran | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Writer | penulis@example.com | password |

Akun ini hanya untuk pengujian.

## Catatan

- File `.env` tidak disertakan di repository. Gunakan `.env.example` sebagai dasar.
- Gambar sampul disimpan di `storage/app/public`, sehingga `php artisan storage:link` wajib dijalankan.
- Database tidak ikut di repository. Struktur tabel dibuat lewat migration dan data awal lewat seeder.

## Anggota Kelompok

| Nama | NIM | Kelas |
|---|---|---|
| Handiansyah Pria Atmaja | [10124089] | [IF3] |
| [Muhammad Nabil Bustami] | [10124081] | [IF3] |