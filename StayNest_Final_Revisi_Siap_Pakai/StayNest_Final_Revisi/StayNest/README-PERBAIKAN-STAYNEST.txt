STAYNEST - PETUNJUK INSTALASI DAN FITUR YANG DIPERBAIKI
======================================================

VERSI
- Laravel 13
- PHP minimal 8.3 (disarankan PHP 8.4)
- MySQL 8 / MariaDB yang kompatibel
- Node.js dan NPM untuk membangun tampilan

INSTALASI DI WINDOWS / XAMPP
1. Ekstrak folder staynest.
2. Buka folder project di VS Code.
3. Salin .env.example menjadi .env.
4. Pastikan MySQL XAMPP aktif dan buat database bernama: staynest
5. Import database/staynest.sql melalui phpMyAdmin ke database staynest.
6. Buka terminal pada folder project, lalu jalankan:

   composer install
   php artisan key:generate
   npm install
   npm run build
   php artisan migrate
   php artisan storage:link

7. Jalankan aplikasi:

   php artisan serve

8. Buka http://127.0.0.1:8000

PENTING TENTANG DATABASE
- SQL yang disertakan merupakan dump database awal yang dikirim.
- Setelah import, WAJIB jalankan `php artisan migrate` agar perubahan role admin,
  data periode sewa, pembayaran, pengeluaran, pengaturan, dan bukti pembayaran
  terbaru dibuat oleh migration Laravel.
- Jangan menghapus tabel migrations.
- Jika database sudah berisi data, lakukan backup sebelum menjalankan migration.
- Bila MySQL Anda memakai password, sesuaikan DB_USERNAME dan DB_PASSWORD di .env.

ALUR PENYEWAAN
1. Penyewa daftar/login dan memilih unit.
2. Penyewa mengirim pengajuan sewa.
3. Pemilik/admin meninjau pengajuan.
4. Pemilik menyetujui dan mengisi tanggal mulai serta tanggal selesai.
5. Pemilik mengubah status menjadi Menunggu Pembayaran.
6. Penyewa membuka Riwayat Sewa lalu memilih Bayar Sekarang.
7. Penyewa transfer ke rekening/QRIS yang diatur pemilik dan mengunggah bukti.
8. Admin/pemilik membuka menu Pembayaran dan memeriksa bukti.
9. Jika diverifikasi, status sewa menjadi Aktif dan unit menjadi Tidak Tersedia.
10. Jika ditolak, penyewa dapat mengirim bukti baru.

PENGATURAN PEMBAYARAN
Login sebagai PEMILIK, buka Dashboard Pemilik > Pengaturan Sistem.
Isi nama bank, nomor rekening, nama pemilik rekening, dan unggah gambar QRIS resmi.
Informasi tersebut akan ditampilkan pada halaman pembayaran penyewa.

CATATAN PEMBAYARAN
- Fitur yang disediakan adalah transfer bank/QRIS dengan unggah bukti dan verifikasi
  manual oleh admin/pemilik.
- Ini belum terhubung ke payment gateway, jadi sistem belum menerima notifikasi
  otomatis dari bank/QRIS dan tidak membuat QRIS dinamis.
- Jangan menyetujui pembayaran hanya berdasarkan tampilan gambar; cocokkan dengan
  mutasi/rekening penerima terlebih dahulu.

AKUN DEMO
Data akun demo pada dump SQL menggunakan password hash. Bila password demo tidak
diketahui, gunakan fitur registrasi untuk membuat akun baru, atau buat/reset akun
melalui database/command Laravel. Role admin baru dibuat oleh pemilik melalui
menu Akun Admin (atau atur role admin secara manual oleh pengelola database).

PERUBAHAN UTAMA
- Dashboard Admin dan Dashboard Pemilik dipisahkan.
- Dashboard dibuat lebih lapang dengan navigasi berbentuk daftar, bukan kumpulan
  kotak statistik.
- Pembayaran penyewa: unggah bukti, status menunggu verifikasi, verifikasi/penolakan.
- Pembayaran yang terverifikasi mengaktifkan sewa dan mengubah status unit.
- Pengaturan rekening bank dan gambar QRIS pada dashboard pemilik.
