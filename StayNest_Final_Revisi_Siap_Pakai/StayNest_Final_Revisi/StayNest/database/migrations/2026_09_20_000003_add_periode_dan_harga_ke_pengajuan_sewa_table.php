<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_sewa', function (Blueprint $table) {
            $table->date('tanggal_mulai')->nullable()->after('status');
            $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
            $table->decimal('harga_sewa', 12, 2)->nullable()->after('tanggal_selesai');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_sewa', function (Blueprint $table) {
            $table->dropColumn(['tanggal_mulai', 'tanggal_selesai', 'harga_sewa']);
        });
    }
};
