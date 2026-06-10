# Dashboard Analitik Data Mahasiswa

File ini adalah paket kode sederhana untuk Laravel yang berisi dashboard EDA dengan tampilan tema baru.

## Struktur
- `eda.blade.php` - halaman dashboard dengan UI/UX tema baru.
- `GrafikMahasiswaController.php` - controller yang menghitung korelasi dan mendeteksi outlier.
- `PerformaMahasiswa.php` - model Eloquent untuk tabel `performa_mahasiswa`.
- `web.php` - routing sederhana untuk membuka dashboard.
- `performa_mahasiswa.sql` - file SQL untuk mengimpor tabel dan data contoh.

## Cara pakai di Laragon
1. Tempatkan folder `laravel_app` di `C:/laragon/www/`.
2. Jalankan terminal di `C:/laragon/www/laravel_app`.
3. Pastikan file `.env` sudah berisi:
   - `DB_CONNECTION=mysql`
   - `DB_DATABASE=analitik`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=`
4. Buat database `analitik` di MariaDB atau phpMyAdmin.
5. Jalankan migrasi dan seeder:
   - `php artisan migrate`
   - `php artisan db:seed`
6. Buka aplikasi di browser:
   - `http://localhost/laravel_app/public/praktikum-eda`

## Import database
Jika ingin memakai SQL langsung, gunakan `database/performa_mahasiswa.sql`.

## Catatan
- Pastikan tabel `performa_mahasiswa` berhasil terisi sebelum membuka dashboard.
- Tema dashboard sudah disesuaikan agar mirip gaya modern dengan latar gelap dan komponen UI profesional.
