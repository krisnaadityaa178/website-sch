<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('school_name');
            $table->text('address');
            $table->string('phone');
            $table->string('phone_alt')->nullable();
            $table->string('email');
            $table->string('website')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('maps_embed')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->json('social_media')->nullable(); // {facebook, twitter, instagram, youtube, tiktok}
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};