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
        Schema::create('foto', function (Blueprint $table) {
            $table->id('foto_id');
            $table->string('judul_foto');
            $table->text('deskripsi_foto')->nullable();
            $table->string('lokasi_file');
            $table->date('tanggal_unggah');
            $table->timestamps();

            $table->foreignId('album_id')->references('album_id')->on('album')->onDelete('cascade');
            $table->foreignId('user_id')->references('user_id')->on('user')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foto');
    }
};
