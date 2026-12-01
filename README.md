# PlayPort

Website pusat rilis untuk memasarkan gim 3D milik studio Juan PA.
Pengunjung dapat melihat katalog, membaca detail, menyimpan favorit, memberi ulasan, lalu memainkan gim lewat itch.io.
Admin mengelola produk, kategori, pengguna, dan laporan.

> Proyek ASAS Ganjil PPLG - Pemrograman Web, PTGM, Gim, dan Basis Data.

- **Nama**: [NAMA LENGKAP]
- **Kelas / No. Absen**: [XI PPLG/15]
- **Kelompok Gim**: [KELOMPOK 6] - Maze Escape

## Tautan Penting

| Keterangan | Tautan |
| --- | --- |
| Use Case, Flowchart, ERD (draw.io) | [ISI LINK] |
| Desain Figma | [https://www.figma.com/design/VUtrJLhsUxZsr4dSFJ8AWp/Web-ASAS?node-id=0-1&t=OWLbOgQ5YI0iiZWq-0] |
| Repositori gim kelompok (GitHub) | [https://github.com/juanPB00/Escape-Maze-6] |
| Gim Maze Escape di itch.io | [https://juanpraba.itch.io/maze-escape] |

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Framework | Laravel 12 (PHP 8.2+), tampilan Blade |
| Styling | Tailwind CSS 4 + Vite (palet: deep blue `#092D8C`, putih `#FFFFFF`, pink `#FB8FCA`) |
| Basis data | PostgreSQL |
| Desain | Figma, draw.io |

## Aktor dan Fitur

|                Fitur                                                           | Admin | User |
|
| Registrasi                                                                         | - | ✓ |
| Login dan Logout                                                                   | ✓ | ✓ |
| Lihat katalog, detail, cari, dan filter kategori (tanpa login)                     | ✓ | ✓ |
| Buka link itch.io dan GitHub                                                       | ✓ | ✓ |
| Simpan produk ke Favorit dan halaman Favorit Saya                                  | - | ✓ |
| Beri ulasan dan rating (1-5), ubah, dan hapus ulasan sendiri                       | - | ✓ |
| Kelola profil (nama, email, ganti password)                                        | ✓ | ✓ |
| Tambah, ubah, hapus produk (cover, screenshot, kontrol, status)                    | ✓ | - |
| Kelola kategori (tambah, ubah, hapus)                                              | ✓ | - |
| Kelola pengguna (ubah role, hapus)                                                 | ✓ | - |
| Hapus ulasan siapa pun (moderasi)                                                  | ✓ | - |
| Dashboard dan Pelaporan (rekap, cetak / ekspor PDF)                                | ✓ | - |

Status produk: **Rilis** atau **Segera Hadir**. Produk "Segera Hadir" tampil dengan label khusus dan tombol Mainkan dinonaktifkan.

## Halaman

| URL | Keterangan | Akses |
| --- | --- | --- |
| `/` | Beranda | Publik |
| `/catalog` | Katalog (cari, filter, pagination) | Publik |
| `/game/{slug}` | Detail produk, ulasan | Publik |
| `/about` | Tentang | Publik |
| `/login`, `/register` | Masuk dan daftar | Tamu |
| `/profile` | Profil | Login |
| `/favorites` | Favorit Saya | Login |
| `/admin` | Dashboard | Admin |
| `/admin/products` | Kelola produk | Admin |
| `/admin/categories` | Kelola kategori | Admin |
| `/admin/users` | Kelola pengguna | Admin |
| `/admin/report` | Pelaporan | Admin |

## Prasyarat

- PHP >= 8.2 (ekstensi `pdo_pgsql`, `pgsql`, `fileinfo` aktif) dan Composer
- Node.js >= 18 dan npm
- PostgreSQL

## Cara Menjalankan

```bash
composer install
npm install
cp .env.example .env          # Windows PowerShell: copy .env.example .env
php artisan key:generate
```

Buat database `playport`, lalu atur `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=playport
DB_USERNAME=postgres
DB_PASSWORD=[PASSWORD POSTGRES]
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

```bash
php artisan migrate --seed
php artisan storage:link
npm run dev                   # terminal 1
php artisan serve             # terminal 2 -> http://127.0.0.1:8000
```

Untuk produksi / pengumpulan: `npm run build` (menggantikan `npm run dev`).

### Alternatif: impor `database/dump.sql`

```bash
createdb -U postgres playport
psql -U postgres -d playport -f database/dump.sql
```

Pilih salah satu cara (migrate atau dump), jangan keduanya.

## Akun Uji

| Peran | Email | Password |
| --- | --- | --- |
| Admin | admin@playport.test | Admin123! |
| User | user@playport.test | User123! |


## REST API (untuk aplikasi Android)

Autentikasi memakai Bearer token (tabel `api_tokens`). Semua respons JSON. Kirim header `Accept: application/json`.

| Method | Endpoint | Keterangan | Akses |
| --- | --- | --- | --- |
| POST | `/api/register` | Registrasi, mengembalikan token | Publik |
| POST | `/api/login` | Login, mengembalikan token | Publik |
| POST | `/api/logout` | Logout (hapus token) | Token |
| GET | `/api/products?search=&category=` | Daftar produk | Publik |
| GET | `/api/products/{id}` | Detail produk | Publik |
| POST | `/api/products` | Tambah produk (multipart, `cover` opsional) | Token |
| POST | `/api/products/{id}` | Ubah produk (multipart) | Pemilik / Admin |
| DELETE | `/api/products/{id}` | Hapus produk | Pemilik / Admin |
| GET | `/api/categories` | Daftar kategori | Publik |
| POST / PUT / DELETE | `/api/categories[/{id}]` | Kelola kategori | Token |

## Aplikasi Android

Proyek Android Studio ada di folder `android/PlayPort` (Kotlin, Jetpack Compose, Retrofit).
Langkah menjalankan: lihat `android/PlayPort/README.md`. Aplikasi terhubung ke API di atas
(`http://10.0.2.2:8000/` dari emulator), sehingga `php artisan serve` harus berjalan.

## Basis Data

Tabel: `users` (role admin/user), `categories`, `products` (status rilis/segera), `favorites`, `reviews`, `api_tokens`.
Relasi: kategori 1:N produk, user 1:N produk, user N:N produk (favorit), user 1:N ulasan, produk 1:N ulasan.
Diagram ada di `docs/erd.drawio`.

## Pengembang

[JuanPraba] - [XIPPLG]
