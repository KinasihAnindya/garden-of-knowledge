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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('topic')->default('Literasi');
            $table->string('excerpt', 500)->nullable();
            $table->longText('content');
            $table->string('author_name')->default('Tim Garden of Knowledge');
            $table->unsignedInteger('reading_time_minutes')->default(3);
            $table->string('cover_tone')->default('sage');
            $table->string('cover_label')->default('Artikel');
            $table->string('cover_image_url')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
