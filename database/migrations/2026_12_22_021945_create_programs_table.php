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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('eyebrow')->nullable();
            $table->string('age_range')->nullable();
            $table->string('summary', 500)->nullable();
            $table->text('description')->nullable();
            $table->string('schedule_label')->nullable();
            $table->string('quota_label')->nullable();
            $table->boolean('quota_confirmed')->default(false);
            $table->string('learning_methods', 500)->nullable();
            $table->string('registration_url')->nullable();
            $table->string('card_tone')->default('sage');
            $table->string('image_url')->nullable();
            $table->boolean('is_featured_schedule')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
