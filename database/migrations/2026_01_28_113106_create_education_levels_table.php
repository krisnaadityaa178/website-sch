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
        Schema::create('education_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // TK, SD, SMP, SMA
            $table->string('full_name'); // Taman Kanak-Kanak, dll
            $table->text('description');
            $table->string('image')->nullable();
            $table->text('facilities')->nullable(); // JSON atau text untuk list fasilitas
            $table->text('curriculum')->nullable(); // Kurikulum yang digunakan
            $table->string('age_range')->nullable(); // Rentang usia
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education_levels');
    }
};
