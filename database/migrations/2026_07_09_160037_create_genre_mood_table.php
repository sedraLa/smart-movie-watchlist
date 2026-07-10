<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genre_mood', function (Blueprint $table) {
            $table->foreignId('mood_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('genre_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->primary(['mood_id', 'genre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('genre_mood');
    }
};
