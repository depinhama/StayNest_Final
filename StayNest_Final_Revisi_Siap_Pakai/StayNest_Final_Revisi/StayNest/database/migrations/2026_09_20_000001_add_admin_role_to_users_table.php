<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('penyewa', 'pemilik', 'admin') NOT NULL DEFAULT 'penyewa'");
        }
    }

    /**
     * Peringatan: aman dijalankan hanya jika tidak ada lagi baris dengan role 'admin',
     * kalau tidak MySQL akan mengosongkan nilai role baris tersebut.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('penyewa', 'pemilik') NOT NULL DEFAULT 'penyewa'");
        }
    }
};
