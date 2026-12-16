# UAS Praktikum Rekayasa Web — Data Menu Dessert (`crud_uas_251011700790`)

Aplikasi web berbasis **Laravel 12** untuk menampilkan katalog dan mengelola **Data Menu Dessert** (Kategori Digit Terakhir NIM `0`).

## Identitas Mahasiswa

| Keterangan | Isi |
|---|---|
| Nama | Muhammad Mahdi Mahda Fiqia |
| NIM | 251011700790 |
| Kategori Data | 0 — Data Menu Dessert |
| Mata Kuliah | Rekayasa Web |
| Program Studi | Sistem Informasi S-1, Fakultas Ilmu Komputer, Universitas Pamulang |
| Dosen Pengampu | Afif Efendi, S.Kom., M.Kom. |
| Nama Project | `crud_uas_251011700790` |
| Nama Database | `db_uas_251011700790` |

## Fitur Utama

1. **Halaman Publik (Tanpa Login)**
   - `GET /` — Katalog menu dessert responsif dengan fitur pencarian (`q`) dan filter kategori (`Cake`, `Pudding`, `Es Krim`, `Minuman Dessert`, `Tradisional`).
   - `GET /menu/{dessert}` — Halaman detail lengkap menu dessert (gambar, ID Dessert, kategori, harga, daftar komposisi, dan menu lainnya).
2. **Autentikasi Manual (Tanpa Breeze/Jetstream/Filament)**
   - `GET /login` & `POST /login` — Login menggunakan tabel `users` (`username` dan `password`) dengan `Auth::attempt()`.
   - `POST /logout` — Keluar dan menghapus sesi.
   - Seluruh halaman `/admin/*` dilindungi middleware `auth`.
3. **Halaman Admin CRUD Lengkap & DataTables**
   - `GET /admin/desserts` — Daftar data menu dessert dengan ringkasan statistik dan **DataTables** (pencarian, pengurutan, paginasi).
   - `GET /admin/desserts/create` & `POST /admin/desserts` — Form tambah data dengan validasi input di Controller, pratinjau gambar langsung, dan unggah gambar (JPG/JPEG/PNG, maks. 2 MB).
   - `GET /admin/desserts/{dessert}` — Detail data menu dessert.
   - `GET /admin/desserts/{dessert}/edit` & `PUT /admin/desserts/{dessert}` — Edit data (gambar opsional; otomatis menghapus gambar lama jika diganti).
   - `DELETE /admin/desserts/{dessert}` — Hapus data beserta file gambarnya dari storage.
4. **Export Laporan PDF**
   - `GET /admin/laporan/pdf` — Unduh laporan seluruh data menu dessert dalam format PDF (`barryvdh/laravel-dompdf`).

## Akun Admin Default

- **Username:** `admin`
- **Password:** `admin123`

## Cara Menjalankan Secara Lokal

1. Pastikan **MySQL** (Laragon atau XAMPP) berjalan dan database `db_uas_251011700790` tersedia (atau impor file `database/db_uas_251011700790.sql`).
2. Pastikan konfigurasi `.env` mengarah ke MySQL lokal:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_251011700790
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan migrasi & seeder (jika belum mengimpor SQL) dan hubungkan storage:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
4. Jalankan server pengembangan Laravel:
   ```bash
   php artisan serve
   ```
5. Buka di browser:
   - Katalog Publik: `http://127.0.0.1:8000`
   - Login Admin: `http://127.0.0.1:8000/login`
   - Dashboard Admin: `http://127.0.0.1:8000/admin/desserts`
