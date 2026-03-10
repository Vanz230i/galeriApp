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
            $table->id('FotoID');
            $table->string('JudulFoto');
            $table->text('DeskripsiFoto')->nullable();
            $table->date('TanggalUnggah');
            $table->string('LokasiFile');
            $table->unsignedBigInteger('AlbumID');
            $table->unsignedBigInteger('UserID');

            $table->foreign('AlbumID')->references('AlbumID')->on('album')->cascadeOnDelete();
            $table->foreign('UserID')->references('UserID')->on('user')->cascadeOnDelete();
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
