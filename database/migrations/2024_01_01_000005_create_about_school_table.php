<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_school', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // profile, vision_mission, history, structure
            $table->string('title');
            $table->longText('content');
            $table->string('image')->nullable();
            $table->json('meta_data')->nullable(); // untuk data tambahan seperti visi/misi array
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_school');
    }
};