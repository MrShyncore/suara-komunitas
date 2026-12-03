# Suara Komunitas

Portal berita dan blog komunitas berbasis Laravel. Tugas Pengganti UTS.

## Deskripsi

Informasi kegiatan komunitas (kampus, RT/RW, hobi) sering tersebar di grup chat sehingga mudah tenggelam dan sulit dicari. Suara Komunitas menyediakan satu tempat bagi anggota komunitas untuk menulis, mengelompokkan, dan membaca artikel, serta berdiskusi lewat komentar.

## Fitur Utama

- Autentikasi: register, login, dan logout (laravel/ui + Bootstrap).
- Dua peran: **admin** dan **writer** (penulis).
- CRUD Kategori dan Tag (khusus admin).
- CRUD Artikel dengan kategori, banyak tag, status draft/published, dan gambar sampul.
- Otorisasi dengan Policy dan Gate: penulis hanya bisa mengubah atau menghapus artikelnya sendiri, admin bisa semuanya.
- Validasi form dan proteksi CSRF pada semua form.
- [Halaman publik: beranda, detail artikel, filter kategori/tag, pencarian] (hapus baris ini jika tidak jadi dibuat)
- [Komentar pada artikel] (hapus baris ini jika tidak jadi dibuat)

## Teknologi

- PHP 8.3, Laravel 13
- MySQL
- Blade + Bootstrap 5 (laravel/ui)
- Vite, Node.js, Composer

## Struktur Database

Tabel: `users`, `categories`, `tags`, `articles`, `article_tag` (pivot), `comments`.

- User 1 : N Article
- Category 1 : N Article
- Article N : M Tag (lewat `article_tag`)
- Article 1 : N Comment
- User 1 : N Comment

## Cara Menjalankan

Prasyarat: PHP 8.2+, Composer, Node.js, MySQL (misalnya lewat Laragon), dan Git.

```bash
git clone https://github.com/MrShyncore/suara-komunitas.git
cd suara-komunitas
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
```

Buat database kosong di MySQL (misalnya `suara_komunitas`), lalu sesuaikan `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=suara_komunitas
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun Demo (dari seeder)

| Peran | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Writer | penulis@example.com | password |

Akun demo hanya untuk pengujian.

## Anggota Kelompok

| Nama | NIM | Kelas |
|---|---|---|
| [Handiansyah Pria Atmaja] | [10124089] | [IF3] |
| [Muhammad Nabil Bustami] | [10124081] | [IF3] |