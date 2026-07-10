<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movie_similarities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('movie_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('similar_movie_id')
                  ->constrained('movies')
                  ->cascadeOnDelete();

            $table->decimal('similarity_score', 5, 4);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movie_similarities');
    }
};
