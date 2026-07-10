<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensitive_scene_warnings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('movie_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('category_id')
                  ->constrained('sensitive_categories')
                  ->cascadeOnDelete();

            $table->string('start_time');
            $table->string('end_time');
            $table->string('source');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensitive_scene_warnings');
    }
};
