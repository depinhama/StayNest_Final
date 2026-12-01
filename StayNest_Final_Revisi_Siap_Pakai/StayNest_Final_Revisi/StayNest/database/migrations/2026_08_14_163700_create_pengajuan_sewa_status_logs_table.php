<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_sewa_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_sewa_id')->constrained('pengajuan_sewa')->cascadeOnDelete();
            $table->string('status');
            $table->foreignId('changed_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_sewa_status_logs');
    }
};
