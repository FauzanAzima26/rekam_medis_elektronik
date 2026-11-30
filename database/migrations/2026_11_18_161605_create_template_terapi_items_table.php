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
        Schema::create('template_terapi_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('template_penyakit_id')
                ->constrained('template_penyakits')
                ->cascadeOnDelete();
            $table->string('obat_id')->nullable();
            $table->string('jenis_item', 30)->default('obat');
            $table->string('nama_item')->nullable();
            $table->text('dosis')->nullable();
            $table->string('jumlah')->nullable();
            $table->text('aturan_pakai')->nullable();
            $table->text('catatan')->nullable();
            $table->unsignedSmallInteger('usia_min_bulan')->nullable();
            $table->unsignedSmallInteger('usia_max_bulan')->nullable();
            $table->decimal('berat_min_kg', 5, 2)->nullable();
            $table->decimal('berat_max_kg', 5, 2)->nullable();
            $table->text('kondisi_penggunaan')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
            $table->index([
                'template_penyakit_id',
                'urutan'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_terapi_items');
    }
};
