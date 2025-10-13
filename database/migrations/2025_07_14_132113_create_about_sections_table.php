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
        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // deskripsi / visi / misi
            $table->string('judul')->nullable(); // Judul: "Tasty Food", "Visi", "Misi"
            $table->text('isi')->nullable();     // Isi teksnya
            $table->string('gambar_1')->nullable(); // Untuk gambar kiri
            $table->string('gambar_2')->nullable(); // Untuk gambar kanan (jika ada)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }
};
