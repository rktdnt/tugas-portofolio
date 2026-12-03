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
        Schema::create('tbl_data_pribadi', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('tagline', 200);
            $table->text('bio_ringkas')->nullable();
            $table->json('bio_lengkap')->nullable();
            $table->text('status_kerja')->nullable();
            $table->string('domisili', 100)->default('Jakarta, DKI Jakarta, ID');
            $table->string('email', 100)->default('rayamahardikaibrahim@gmail.com');
            $table->text('github_url')->nullable();
            $table->text('linkedin_url')->nullable();
            $table->text('website_url')->nullable();
            $table->json('badges')->nullable();
            $table->string('avatar', 255)->default('avatar.png');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_data_pribadi');
    }
};
