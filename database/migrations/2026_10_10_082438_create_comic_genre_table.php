<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_genre', function (Blueprint $table) {
            $table->unsignedInteger('comic_id');
            $table->foreign('comic_id')->references('id')->on('comics')->cascadeOnDelete();
            $table->unsignedInteger('genre_id');
            $table->foreign('genre_id')->references('id')->on('genres')->cascadeOnDelete();
            $table->primary(['comic_id', 'genre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_genre');
    }
};