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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('pemeriksaan_id')
                ->unique()
                ->constrained('pemeriksaans')
                ->restrictOnDelete();

            $table->unsignedBigInteger('total_tagihan');
            $table->unsignedBigInteger('jumlah_dibayar')->default(0);

            $table->enum('metode_pembayaran', [
                'Tunai',
                'Transfer'
            ])->nullable();

            $table->enum('status_pembayaran', [
                'Belum Lunas',
                'Lunas'
            ])->default('Belum Lunas');

            $table->dateTime('tanggal_pembayaran')->nullable();

            $table->foreignUuid('resepsionis_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('catatan')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
