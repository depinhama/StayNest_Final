<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\BookingSurvey;
use App\Models\Facility;
use App\Models\Pembayaran;
use App\Models\PengajuanSewa;
use App\Models\PengajuanSewaStatusLog;
use App\Models\Pengeluaran;
use App\Models\Properti;
use App\Models\PropertiPhoto;
use App\Models\Setting;
use App\Models\Unit;
use App\Models\UnitPhoto;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    protected array $propertiPhotos = [
        'demo/properti/properti-1.jpg', 'demo/properti/properti-2.jpg', 'demo/properti/properti-3.jpg',
        'demo/properti/properti-4.jpg', 'demo/properti/properti-5.jpg', 'demo/properti/properti-6.jpg',
        'demo/properti/properti-7.jpg', 'demo/properti/properti-8.jpg', 'demo/properti/properti-9.jpg',
        'demo/properti/properti-10.jpg', 'demo/properti/properti-11.jpg',
    ];

    protected array $unitPhotos = [
        'demo/units/unit-1.jpg', 'demo/units/unit-2.jpg', 'demo/units/unit-3.jpg', 'demo/units/unit-4.jpg',
        'demo/units/unit-5.jpg', 'demo/units/unit-6.jpg', 'demo/units/unit-7.jpg', 'demo/units/unit-8.jpg',
        'demo/units/unit-9.jpg', 'demo/units/unit-10.jpg', 'demo/units/unit-11.jpg', 'demo/units/unit-12.jpg',
        'demo/units/unit-13.jpg', 'demo/units/unit-14.jpg', 'demo/units/unit-15.jpg', 'demo/units/unit-16.jpg',
    ];

    protected int $propertiPhotoCursor = 0;

    protected int $unitPhotoCursor = 0;

    public function run(): void
    {
        $facilities = Facility::pluck('id', 'name');

        $budi = User::firstOrCreate(
            ['email' => 'budi@staynest.test'],
            [
                'name' => 'Budi Santoso',
                'password' => 'password',
                'phone' => '6281234567891',
                'role' => 'pemilik',
                'verification_status' => 'terverifikasi',
                'verified_at' => now()->subMonths(3),
            ]
        );

        $siti = User::firstOrCreate(
            ['email' => 'siti@staynest.test'],
            [
                'name' => 'Siti Rahma',
                'password' => 'password',
                'phone' => '6281234567892',
                'role' => 'pemilik',
                'verification_status' => 'terverifikasi',
                'verified_at' => now()->subMonths(2),
            ]
        );

        User::firstOrCreate(
            ['email' => 'andi@staynest.test'],
            [
                'name' => 'Andi Wijaya',
                'password' => 'password',
                'phone' => '6281234567893',
                'role' => 'pemilik',
                'verification_status' => 'menunggu_verifikasi',
                'verification_ktp_url' => 'demo/verifikasi/ktp-andi.jpg',
            ]
        );

        $dewi = User::firstOrCreate(
            ['email' => 'dewi@staynest.test'],
            ['name' => 'Dewi Lestari', 'password' => 'password', 'phone' => '6281234567894', 'role' => 'penyewa']
        );

        $rian = User::firstOrCreate(
            ['email' => 'rian@staynest.test'],
            ['name' => 'Rian Pratama', 'password' => 'password', 'phone' => '6281234567895', 'role' => 'penyewa']
        );

        $nadia = User::firstOrCreate(
            ['email' => 'nadia@staynest.test'],
            ['name' => 'Nadia Putri', 'password' => 'password', 'phone' => '6281234567896', 'role' => 'penyewa']
        );

        $admin = User::firstOrCreate(
            ['email' => 'wawan@staynest.test'],
            [
                'name' => 'Wawan Setiawan',
                'password' => 'password',
                'phone' => '6281234567897',
                'role' => 'admin',
                'created_by' => $budi->id,
                'email_verified_at' => now(),
            ]
        );

        $kosMelati = $this->buatProperti($budi, 'Kos Melati Jl. Kaliurang', 'Yogyakarta',
            'Kos putri 2 lantai, dekat kampus UGM dan UNY, lingkungan aman dengan penjaga 24 jam.',
            'Jl. Kaliurang KM 5 No. 12', -7.7597, 110.3733);

        $griyaAsri = $this->buatProperti($budi, 'Kontrakan Griya Asri', 'Bandung',
            'Kontrakan keluarga 1 lantai, halaman luas, cocok untuk pekerja maupun keluarga kecil.',
            'Jl. Dago Asri No. 45', -6.8951, 107.6134);

        $apartemenKenanga = $this->buatProperti($siti, 'Apartemen Kenanga', 'Jakarta Selatan',
            'Apartemen dekat perkantoran Sudirman, akses mudah ke MRT dan pusat perbelanjaan.',
            'Jl. Jend. Sudirman Kav. 25', -6.2246, 106.8006);

        $rumahMawar = $this->buatProperti($siti, 'Rumah Kontrakan Mawar', 'Malang',
            'Rumah kontrakan sejuk di kawasan Ijen, cocok untuk keluarga, dekat sekolah dan pasar.',
            'Jl. Ijen No. 8', -7.9722, 112.6178);

        $kosAnggrek = $this->buatProperti($budi, 'Kos Anggrek', 'Surabaya',
            'Kos campur dekat kawasan kampus dan perkantoran, fasilitas lengkap, siap huni.',
            'Jl. Diponegoro No. 67', -7.2839, 112.7378);

        $kontrakanTamanSari = $this->buatProperti($budi, 'Kontrakan Taman Sari', 'Semarang',
            'Kontrakan sederhana dan nyaman, dekat transportasi umum serta pusat kuliner.',
            'Jl. Taman Sari No. 18', -6.9904, 110.4229);

        $rumahBukitAsri = $this->buatProperti($siti, 'Rumah Sewa Bukit Asri', 'Bogor',
            'Rumah sewa dengan taman kecil dan lingkungan tenang, cocok untuk keluarga.',
            'Jl. Bukit Asri No. 27', -6.5950, 106.8166);

        $kamar1 = $this->buatUnit($kosMelati, $budi, 'Kamar 1', 800000, 'bulan', '3x3 m', 'tersedia',
            'Kamar kos putri lantai 1, dekat dengan area parkir dan dapur bersama.',
            $this->pilihFasilitas($facilities, ['WiFi', 'Kasur', 'Lemari', 'Kamar Mandi Luar', 'Parkir Motor']));

        $kamar2 = $this->buatUnit($kosMelati, $budi, 'Kamar 2', 850000, 'bulan', '3x3 m', 'tersedia',
            'Kamar kos putri lantai 2, view ke arah taman kecil, sirkulasi udara baik.',
            $this->pilihFasilitas($facilities, ['WiFi', 'AC', 'Kasur', 'Lemari', 'Kamar Mandi Luar']));

        $kamar3 = $this->buatUnit($kosMelati, $budi, 'Kamar 3', 900000, 'bulan', '3x4 m', 'tersedia',
            'Kamar kos putri paling luas, sudah termasuk meja belajar.',
            $this->pilihFasilitas($facilities, ['WiFi', 'AC', 'Kasur', 'Lemari', 'Meja Belajar', 'Kamar Mandi Dalam']));

        $unitA = $this->buatUnit($griyaAsri, $budi, 'Unit A', 1500000, 'bulan', '4x5 m', 'tersedia',
            'Kontrakan 1 kamar tidur, ruang tamu terpisah, dapur pribadi.',
            $this->pilihFasilitas($facilities, ['Listrik Token', 'Air Panas', 'Dapur Bersama', 'Parkir Motor', 'CCTV']));

        $unitB = $this->buatUnit($griyaAsri, $budi, 'Unit B', 1600000, 'bulan', '4x5 m', 'tersedia',
            'Kontrakan 1 kamar tidur, kondisi baru direnovasi.',
            $this->pilihFasilitas($facilities, ['Listrik Token', 'Air Panas', 'Parkir Motor', 'Parkir Mobil', 'CCTV']));

        $unitStudio = $this->buatUnit($apartemenKenanga, $siti, 'Unit Studio', 3000000, 'bulan', '24 m²', 'tersedia',
            'Apartemen tipe studio, fully furnished, siap huni.',
            $this->pilihFasilitas($facilities, ['WiFi', 'AC', 'Kasur', 'Lemari', 'Kamar Mandi Dalam', 'Keamanan 24 Jam']));

        $unit2br = $this->buatUnit($apartemenKenanga, $siti, 'Unit 2BR', 5000000, 'bulan', '45 m²', 'tersedia',
            'Apartemen 2 kamar tidur, cocok untuk keluarga kecil, akses lift langsung.',
            $this->pilihFasilitas($facilities, ['WiFi', 'AC', 'Kamar Mandi Dalam', 'Parkir Mobil', 'Keamanan 24 Jam', 'Laundry']));

        $rumahUtama = $this->buatUnit($rumahMawar, $siti, 'Rumah Utama', 12000000, 'tahun', '6x10 m', 'tersedia',
            '2 kamar tidur, 1 kamar mandi dalam, dapur luas, dan halaman depan.',
            $this->pilihFasilitas($facilities, ['Listrik Token', 'Air Panas', 'Dapur Bersama', 'Parkir Motor', 'Parkir Mobil']));

        $kamarA1 = $this->buatUnit($kosAnggrek, $budi, 'Kamar A1', 700000, 'bulan', '3x3 m', 'tersedia',
            'Kos campur lantai 1, dekat pintu masuk dan area parkir.',
            $this->pilihFasilitas($facilities, ['WiFi', 'Kasur', 'Lemari', 'Kamar Mandi Luar']));

        $kamarA2 = $this->buatUnit($kosAnggrek, $budi, 'Kamar A2', 750000, 'bulan', '3x3 m', 'tersedia',
            'Kos campur lantai 2, tenang dan jauh dari jalan raya.',
            $this->pilihFasilitas($facilities, ['WiFi', 'AC', 'Kasur', 'Lemari', 'Kamar Mandi Luar']));

        $this->buatUnit($kosAnggrek, $budi, 'Kamar A3', 720000, 'bulan', '3x3 m', 'tersedia',
            'Kos campur lantai 2, dekat dengan dapur bersama.',
            $this->pilihFasilitas($facilities, ['WiFi', 'Kasur', 'Lemari', 'Dapur Bersama', 'Kamar Mandi Luar']));

        $this->buatUnit($kontrakanTamanSari, $budi, 'Unit Taman Sari', 1350000, 'bulan', '4x5 m', 'tersedia',
            'Kontrakan nyaman dengan ruang tamu, dapur, dan akses transportasi yang mudah.',
            $this->pilihFasilitas($facilities, ['Listrik Token', 'Dapur Bersama', 'Parkir Motor', 'CCTV']));

        $this->buatUnit($rumahBukitAsri, $siti, 'Rumah Bukit Asri', 18000000, 'tahun', '6x8 m', 'tersedia',
            'Rumah sewa dua kamar tidur dengan halaman kecil dan lingkungan yang tenang.',
            $this->pilihFasilitas($facilities, ['Listrik Token', 'Air Panas', 'Parkir Mobil', 'Keamanan 24 Jam']));

        // Pengajuan sewa: satu "selesai" (verified review nanti), satu "aktif" (unit jadi tidak_tersedia), satu "diajukan", satu "ditolak"
        $pengajuanSelesai = $this->buatPengajuanSewa($kamar1, $budi, $dewi, 'selesai', 'Mau sewa untuk 1 tahun ke depan, sudah lihat langsung.', now()->subMonths(4),
            tanggalMulai: now()->subMonths(4), tanggalSelesai: now()->subMonths(1), hargaSewa: $kamar1->price);

        $pengajuanAktif = $this->buatPengajuanSewa($unitStudio, $siti, $rian, 'aktif', 'Butuh unit siap huni akhir bulan ini.', now()->subDays(20),
            tanggalMulai: now()->subDays(20), tanggalSelesai: now()->addDays(340), hargaSewa: $unitStudio->price);

        $this->buatPengajuanSewa($unitA, $budi, $nadia, 'diajukan', 'Apakah bisa nego harga untuk kontrak 1 tahun?', now()->subDays(2));

        $this->buatPengajuanSewa($kamarA1, $budi, $dewi, 'ditolak', 'Ingin pindah dari kos sebelumnya.', now()->subDays(10), 'Kamar sudah ada penyewa lain yang lebih dulu konfirmasi.');

        // Booking survey: independen dari pengajuan sewa
        $this->buatBookingSurvey($unit2br, $siti, $nadia, 'diajukan', now()->addDays(4));
        $this->buatBookingSurvey($rumahUtama, $siti, $rian, 'dikonfirmasi', now()->addDays(2));

        // Pembayaran untuk pengajuan sewa yang sudah aktif/selesai
        Pembayaran::firstOrCreate(
            ['pengajuan_sewa_id' => $pengajuanSelesai->id],
            ['jumlah' => $kamar1->price, 'tanggal_bayar' => now()->subMonths(4), 'metode_pembayaran' => 'transfer', 'dicatat_oleh' => $budi->id]
        );

        Pembayaran::firstOrCreate(
            ['pengajuan_sewa_id' => $pengajuanAktif->id],
            ['jumlah' => $unitStudio->price, 'tanggal_bayar' => now()->subDays(20), 'metode_pembayaran' => 'tunai', 'dicatat_oleh' => $admin->id]
        );

        // Pengeluaran contoh milik pemilik
        Pengeluaran::firstOrCreate(
            ['owner_id' => $budi->id, 'properti_id' => $kosMelati->id, 'kategori' => 'listrik', 'tanggal' => now()->startOfMonth()],
            ['jumlah' => 450000, 'keterangan' => 'Tagihan listrik bulanan Kos Melati']
        );

        Pengeluaran::firstOrCreate(
            ['owner_id' => $siti->id, 'properti_id' => $apartemenKenanga->id, 'kategori' => 'perawatan', 'tanggal' => now()->subDays(5)],
            ['jumlah' => 300000, 'keterangan' => 'Perbaikan AC unit studio']
        );

        // Pengaturan sistem default
        Setting::firstOrCreate(['key' => 'nama_aplikasi'], ['value' => 'StayNest']);
        Setting::firstOrCreate(['key' => 'whatsapp_kontak'], ['value' => '6281234567890']);
        Setting::firstOrCreate(['key' => 'alamat_kontak'], ['value' => 'Jl. Kaliurang KM 5, Yogyakarta']);
        Setting::firstOrCreate(['key' => 'biaya_admin_default'], ['value' => '50000']);
        Setting::firstOrCreate(['key' => 'deposit_default'], ['value' => '500000']);

        // Log aktivitas contoh
        if (ActivityLog::count() === 0) {
            ActivityLog::create(['user_id' => $budi->id, 'deskripsi' => "Membuat akun admin: {$admin->name}"]);
            ActivityLog::create(['user_id' => $admin->id, 'deskripsi' => "Mencatat pembayaran untuk pengajuan sewa #{$pengajuanAktif->id}"]);
        }
    }

    protected function buatProperti(User $owner, string $name, string $city, string $description, string $address, float $lat, float $lng): Properti
    {
        $properti = Properti::firstOrCreate(
            ['owner_id' => $owner->id, 'name' => $name],
            ['description' => $description, 'address' => $address, 'city' => $city, 'lat' => $lat, 'lng' => $lng]
        );

        if ($properti->photos()->count() === 0) {
            foreach ([$this->ambilFotoProperti(), $this->ambilFotoProperti()] as $path) {
                PropertiPhoto::create(['properti_id' => $properti->id, 'photo_url' => $path]);
            }
        }

        return $properti;
    }

    protected function buatUnit(Properti $properti, User $owner, string $name, float $price, string $priceUnit, string $roomSize, string $status, string $description, array $facilityIds): Unit
    {
        $unit = Unit::firstOrCreate(
            ['properti_id' => $properti->id, 'name' => $name],
            [
                'owner_id' => $owner->id,
                'description' => $description,
                'price' => $price,
                'price_unit' => $priceUnit,
                'room_size' => $roomSize,
                'status' => $status,
            ]
        );

        if ($unit->photos()->count() === 0) {
            foreach ([$this->ambilFotoUnit(), $this->ambilFotoUnit()] as $path) {
                UnitPhoto::create(['unit_id' => $unit->id, 'photo_url' => $path]);
            }
        }

        if ($unit->facilities()->count() === 0 && $facilityIds !== []) {
            $unit->facilities()->sync($facilityIds);
        }

        return $unit;
    }

    protected function buatPengajuanSewa(
        Unit $unit, User $owner, User $penyewa, string $status, string $message, \DateTimeInterface $createdAt,
        ?string $rejectionReason = null, ?\DateTimeInterface $tanggalMulai = null, ?\DateTimeInterface $tanggalSelesai = null, ?float $hargaSewa = null,
    ): PengajuanSewa {
        $pengajuan = PengajuanSewa::firstOrCreate(
            ['unit_id' => $unit->id, 'penyewa_id' => $penyewa->id],
            [
                'owner_id' => $owner->id,
                'status' => $status,
                'message' => $message,
                'rejection_reason' => $rejectionReason,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'harga_sewa' => $hargaSewa,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]
        );

        if ($pengajuan->statusLogs()->count() === 0) {
            PengajuanSewaStatusLog::create([
                'pengajuan_sewa_id' => $pengajuan->id,
                'status' => 'diajukan',
                'changed_by' => $penyewa->id,
                'created_at' => $createdAt,
            ]);

            if ($status !== 'diajukan') {
                PengajuanSewaStatusLog::create([
                    'pengajuan_sewa_id' => $pengajuan->id,
                    'status' => $status,
                    'changed_by' => $owner->id,
                    'created_at' => $createdAt->modify('+1 day'),
                ]);
            }
        }

        if ($status === 'aktif' && $unit->status !== 'tidak_tersedia') {
            $unit->update(['status' => 'tidak_tersedia']);
        }

        return $pengajuan;
    }

    protected function buatBookingSurvey(Unit $unit, User $owner, User $penyewa, string $status, \DateTimeInterface $scheduledAt): BookingSurvey
    {
        return BookingSurvey::firstOrCreate(
            ['unit_id' => $unit->id, 'penyewa_id' => $penyewa->id],
            ['owner_id' => $owner->id, 'scheduled_at' => $scheduledAt, 'status' => $status]
        );
    }

    protected function pilihFasilitas($facilities, array $names): array
    {
        return collect($names)->map(fn ($name) => $facilities[$name] ?? null)->filter()->values()->all();
    }

    protected function ambilFotoProperti(): string
    {
        $path = $this->propertiPhotos[$this->propertiPhotoCursor % count($this->propertiPhotos)];
        $this->propertiPhotoCursor++;

        return $path;
    }

    protected function ambilFotoUnit(): string
    {
        $path = $this->unitPhotos[$this->unitPhotoCursor % count($this->unitPhotos)];
        $this->unitPhotoCursor++;

        return $path;
    }
}
