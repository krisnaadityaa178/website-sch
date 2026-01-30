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
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('category', ['akademik', 'non-akademik', 'lainnya']); // Kategori prestasi
            $table->text('description');
            $table->string('image');
            $table->string('student_name')->nullable(); // Nama siswa/tim
            $table->string('competition')->nullable(); // Nama lomba/kompetisi
            $table->string('rank')->nullable(); // Juara 1, 2, 3, dll
            $table->date('achievement_date')->nullable();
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
        Schema::dropIfExists('achievements');
    }
};
