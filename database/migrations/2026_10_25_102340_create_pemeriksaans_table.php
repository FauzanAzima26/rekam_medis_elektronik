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
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->uuid('id')->primary();
             $table->foreignUuid('pendaftaran_id')
                ->unique()
                ->constrained('pendaftarans')
                ->restrictOnDelete();

            $table->foreignUuid('dokter_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('tanggal_pemeriksaan');
            $table->text('keluhan_utama');
            $table->string('tekanan_darah', 20)->nullable();
            $table->decimal('suhu_tubuh', 4, 1)->nullable();
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->text('diagnosis');
            $table->text('tindakan')->nullable();
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('biaya_pemeriksaan')->default(0);
            $table->unsignedBigInteger('biaya_tindakan')->default(0);
            $table->unsignedBigInteger('biaya_obat')->default(0);
            $table->unsignedBigInteger('total_tagihan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};
