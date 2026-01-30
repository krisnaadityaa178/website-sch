<?php
// database/migrations/xxxx_create_about_school_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_school', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->boolean('is_active')->default(true);
            $table->string('title');
            $table->longText('content')->nullable();
            $table->text('introduction')->nullable(); // HAPUS after()
            $table->text('vision')->nullable(); // HAPUS after()
            $table->text('mission')->nullable(); // HAPUS after()
            $table->text('core_values')->nullable(); // GANTI 'values' menjadi 'core_values'
            $table->string('image')->nullable();
            $table->longText('meta_data')->nullable(); // nullable() karena not null bisa error
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_school');
    }
};