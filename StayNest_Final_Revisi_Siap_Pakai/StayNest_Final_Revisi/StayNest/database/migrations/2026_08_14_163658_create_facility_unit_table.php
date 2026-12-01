<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facility_unit', function (Blueprint $table) {
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('facility_id')->constrained('facilities')->cascadeOnDelete();

            $table->primary(['unit_id', 'facility_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facility_unit');
    }
};
