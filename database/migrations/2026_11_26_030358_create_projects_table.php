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
        Schema::create('tbl_portofolio', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('singkatan', 10)->default('PRJ');
            $table->string('kategori', 80);
            $table->string('meta', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->json('teknologi')->nullable();
            $table->string('peran', 80)->nullable();
            $table->string('status', 50)->default('Aktif');
            $table->text('link_url')->nullable();
            $table->string('link_text', 100)->default('Lihat Repo →');
            $table->json('fitur_kunci')->nullable();
            $table->string('tahun', 50)->nullable();
            $table->boolean('is_featured')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_portofolio');
    }
};
