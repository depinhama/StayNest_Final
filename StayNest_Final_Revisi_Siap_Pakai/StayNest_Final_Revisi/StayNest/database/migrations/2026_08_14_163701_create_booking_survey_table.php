<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_survey', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('penyewa_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('scheduled_at');
            $table->enum('status', ['diajukan', 'dikonfirmasi', 'ditolak', 'selesai', 'dibatalkan'])->default('diajukan');
            $table->timestamps();

            $table->index(['owner_id', 'status']);
            $table->index('penyewa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_survey');
    }
};
