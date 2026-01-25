<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nip')->nullable();
            $table->string('position'); // Kepala Sekolah, Wakil Kepala, Guru, Staff
            $table->string('subject')->nullable(); // Mata pelajaran yang diajar
            $table->string('photo');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('education')->nullable(); // Riwayat pendidikan
            $table->enum('type', ['teaching_staff', 'educational_staff']); // staff_pengajar, staff_tendik
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};