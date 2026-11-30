<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('resep_obats', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('pemeriksaan_id')
                ->constrained('pemeriksaans')
                ->cascadeOnDelete();

            $table->string('nama_obat');
            $table->string('dosis')->nullable();
            $table->string('jumlah')->nullable();
            $table->text('aturan_pakai')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resep_obats');
    }
};
