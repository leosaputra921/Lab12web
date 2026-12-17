# Lab10Web — Praktikum 11

Project Praktikum 11 melanjutkan base project Praktikum 10. Modul artikel dan routing whitelist tetap digunakan; fitur autentikasi menambahkan registrasi, login, logout, session, dan dashboard.

## Struktur

```text
Lab10Web_PHP_OOP/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── api/
│   └── artikel.php
├── assets/
│   ├── js/
│   │   └── artikel-api.js
│   └── style.css
├── module/
│   ├── artikel/
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   └── dashboard/
│       └── index.php
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php
```

## Menjalankan aplikasi

1. Pastikan project berada di `C:\xampp\htdocs\Lab10Web_PHP_OOP` dan jalankan Apache serta MySQL.
2. Buat database dan tabel dengan mengimpor `database.sql` ke MySQL/phpMyAdmin.
3. Sesuaikan kredensial database pada `config.php`.
4. Buka `http://localhost/Lab10Web_PHP_OOP/`.

Untuk database Praktikum 10 yang tabel `users`-nya sudah berisi data, jangan menjalankan `CREATE TABLE IF NOT EXISTS` sebagai migrasi. Tambahkan kolom terlebih dahulu:

```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Tetapkan password hash yang sah melalui proses reset password yang tepercaya untuk setiap akun lama. Jangan mengisi kolom dengan password teks biasa. Setelah setiap akun memiliki hash, ubah kolom menjadi wajib:

```sql
ALTER TABLE users
    MODIFY password_hash VARCHAR(255) NOT NULL;
```

Kolom `email` harus memiliki indeks `UNIQUE`. Skema akhir `users`: `id`, `nama`, `email`, `password_hash`, dan `role`. Registrasi publik selalu menetapkan role `user`.

## Route

| Route | Akses |
| --- | --- |
| `/artikel/index` | Publik |
| `/artikel/tambah` | Login |
| `/artikel/ubah` | Login |
| `/artikel/hapus` | Login |
| `/auth/register` | Publik |
| `/auth/login` | Publik |
| `/auth/logout` | Mengakhiri session |
| `/dashboard/index` | Login |

`Auth::requireRole($role)` tersedia untuk membatasi route berdasarkan role apabila route admin ditambahkan.

## API artikel

Endpoint `GET /api/artikel.php` menampilkan semua artikel; tambahkan `?id=1` untuk satu artikel. Endpoint mendukung `POST` (buat), `PUT` (ubah), dan `DELETE` (hapus) dengan body JSON. Operasi tulis memerlukan session login.

Contoh body `POST` dan `PUT`:

```json
{
  "id": 1,
  "judul": "Contoh artikel",
  "kategori": "Teknologi",
  "status": "Draft",
  "tag": "php, api",
  "isi": "Isi artikel"
}
```

JavaScript pada daftar artikel mengambil data dari endpoint API dan mempertahankan hasil render awal jika permintaan API gagal.

## Pemeriksaan

- Registrasi memvalidasi nama, email, panjang password minimal 8 karakter, dan konfirmasi password.
- Password disimpan sebagai hash menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Login meregenerasi session ID; session tidak menyimpan password atau hash.
- Route yang mengubah artikel serta dashboard dicek di server oleh front controller.
