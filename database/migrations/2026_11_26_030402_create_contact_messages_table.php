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
        Schema::create('tbl_kontak', function (Blueprint $table) {
            $table->id();
            $table->text('nama');
            $table->text('email');
            $table->text('telepon')->nullable();
            $table->string('kategori', 50)->default('diskusi');
            $table->string('layanan', 50)->default('backend');
            $table->text('pesan');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_kontak');
    }
};
