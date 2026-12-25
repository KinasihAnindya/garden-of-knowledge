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
        Schema::table('contributors', function (Blueprint $table): void {
            $table->longText('photo_url')->nullable()->change();
        });

        Schema::table('programs', function (Blueprint $table): void {
            $table->longText('image_url')->nullable()->change();
        });

        Schema::table('gallery_items', function (Blueprint $table): void {
            $table->longText('image_url')->nullable()->change();
        });

        Schema::table('articles', function (Blueprint $table): void {
            $table->longText('cover_image_url')->nullable()->change();
        });

        Schema::table('site_settings', function (Blueprint $table): void {
            $table->longText('value')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contributors', function (Blueprint $table): void {
            $table->string('photo_url')->nullable()->change();
        });

        Schema::table('programs', function (Blueprint $table): void {
            $table->string('image_url')->nullable()->change();
        });

        Schema::table('gallery_items', function (Blueprint $table): void {
            $table->string('image_url')->nullable()->change();
        });

        Schema::table('articles', function (Blueprint $table): void {
            $table->string('cover_image_url')->nullable()->change();
        });

        Schema::table('site_settings', function (Blueprint $table): void {
            $table->text('value')->nullable()->change();
        });
    }
};
