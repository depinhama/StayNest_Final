<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->string('status', 30)->default('terverifikasi')->after('catatan');
            $table->string('bukti_pembayaran')->nullable()->after('status');
            $table->foreignId('verified_by')->nullable()->after('dicatat_oleh')->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['status', 'bukti_pembayaran', 'verified_by', 'verified_at']);
        });
    }
};
