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
        Schema::create('komentarfoto', function (Blueprint $table) {
            $table->id('komentar_id');
            $table->text('isi_komentar');
            $table->date('tanggal_komentar');
            $table->timestamps();

            $table->foreignId('foto_id')->references('foto_id')->on('foto')->onDelete('cascade');
            $table->foreignId('user_id')->references('user_id')->on('user')->onDelete('cascade');
        });
    }   
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komentarfoto');
    }
};
