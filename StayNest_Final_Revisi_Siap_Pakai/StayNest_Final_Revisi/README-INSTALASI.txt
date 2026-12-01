# StayNest — paket perbaikan

## Struktur
- `StayNest/` — source code Laravel.
- `Database_MySQL/staynest.sql` — dump database MySQL terpisah dari source code.

## Menjalankan di Windows (XAMPP)
1. Ekstrak folder `StayNest` ke `C:\\xampp\\htdocs\\staynest`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Buat database bernama `staynest` dengan collation `utf8mb4_unicode_ci`.
5. Pilih database `staynest` → **Import** → pilih `Database_MySQL/staynest.sql` → **Import**.
6. Buka terminal di folder project Laravel, yaitu folder yang berisi file `artisan`
   dan `composer.json`. Jika menjalankan langsung dari arsip hasil ekstrak,
   lokasinya adalah `StayNest_Final_Revisi\\StayNest` (bukan folder pembungkus
   `StayNest_Final_Revisi_Siap_Pakai` atau `StayNest_Final_Revisi`).
   Untuk instalasi XAMPP di atas, jalankan:
   ```powershell
   cd C:\\xampp\\htdocs\\staynest
   Test-Path .\\artisan
   ```
   Hasil `Test-Path` harus `True`.
7. Pastikan PHP 8.3+ aktif di terminal (cek dengan `php -v`) dan Composer tersedia.
   Di workspace VS Code ini, tutup terminal lama lalu buka terminal baru agar PHP
   8.3 dari Laragon diprioritaskan. Jika menjalankan dari terminal PowerShell lain,
   sesuaikan path berikut dengan lokasi PHP 8.3 di komputer Anda:
   ```powershell
   $env:Path = "C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64;$env:Path"
   php -v
   ```
   Setelah versi PHP menunjukkan 8.3 atau lebih baru, jalankan dari folder Laravel:
   ```powershell
   composer install
   npm install
   php artisan key:generate
   php artisan storage:link
   npm run build
   php artisan optimize:clear
   php artisan serve
   ```
8. Buka alamat yang ditampilkan, biasanya `http://127.0.0.1:8000`.

## Konfigurasi database
File `.env` sudah disiapkan untuk XAMPP standar:
- `DB_DATABASE=staynest`
- `DB_USERNAME=root`
- `DB_PASSWORD=` (kosong)

Jika MySQL Anda memakai password, sesuaikan `DB_PASSWORD` di `.env`.

## Perbaikan foto
Dump database berisi referensi foto demo seperti `demo/units/unit-1.jpg`, tetapi file fotonya tidak ada di arsip awal. Tampilan kartu properti, kartu unit, dan detail unit sekarang memakai placeholder lokal bila foto tidak ditemukan, sehingga gambar tidak rusak/blank. Untuk menampilkan foto asli, taruh file di `StayNest/storage/app/public/demo/units/` dengan nama yang sesuai, kemudian jalankan `php artisan storage:link`.

Catatan: file gambar asli tidak disertakan di arsip awal, jadi placeholder tidak menggantikan foto properti sebenarnya.
