<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_sewa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('penyewa_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', [
                'diajukan',
                'ditinjau',
                'disetujui',
                'ditolak',
                'menunggu_pembayaran',
                'aktif',
                'selesai',
                'dibatalkan',
            ])->default('diajukan');
            $table->text('message')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['owner_id', 'status']);
            $table->index('penyewa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_sewa');
    }
};
