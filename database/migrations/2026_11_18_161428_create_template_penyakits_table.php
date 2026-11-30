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
        Schema::create('template_penyakits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_template');
            $table->string('kategori')->nullable();
            $table->longText('isi_pedoman')->nullable();
            $table->string('sumber_file')->nullable();
            $table->unsignedInteger('halaman_sumber')->nullable();
            $table->string('status', 30)
                ->default('perlu_validasi');
            $table->foreignUuid('validator_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->dateTime('validated_at')->nullable();
            $table->timestamps();
            $table->index('status');
            $table->index('nama_template');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_penyakits');
    }
};
