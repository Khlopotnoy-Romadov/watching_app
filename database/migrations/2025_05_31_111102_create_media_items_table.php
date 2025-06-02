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
        Schema::create('media_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained(); // Связь с users
            $table->string('title');
            $table->enum('type', ['movie', 'series', 'anime']);
            $table->enum('status', ['planned', 'watching', 'completed']);
            $table->tinyInteger('rating')->nullable(); // Оценка 1-10
            $table->text('notes')->nullable(); // Заметки
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_items');
    }
};
