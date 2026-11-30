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
        Schema::create('template_penyakit_keywords', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('template_penyakit_id')
                ->constrained('template_penyakits')
                ->cascadeOnDelete();
            $table->string('keyword');
            $table->timestamps();
            $table->unique([
                'template_penyakit_id',
                'keyword'
            ]);
            $table->index('keyword');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_penyakit_keywords');
    }
};
