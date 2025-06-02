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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['movie', 'series', 'anime']);
            $table->enum('status', ['planned', 'watching', 'completed', 'dropped']);
            $table->unsignedTinyInteger('rating')->default(0); // 0-10
            $table->text('notes')->nullable();
            $table->string('poster_url')->nullable();
            $table->unsignedSmallInteger('episodes_watched')->default(0);
            $table->unsignedSmallInteger('total_episodes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
