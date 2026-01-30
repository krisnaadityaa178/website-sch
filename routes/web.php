<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\EducationLevelController;
use App\Http\Controllers\Frontend\ProgramController;
use App\Http\Controllers\Frontend\InformationController;
use App\Http\Controllers\Frontend\AchievementController;
use App\Http\Controllers\Frontend\FeedbackController;
use App\Http\Controllers\Frontend\ContactController;


// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil Kami (About) Routes - dengan dropdown
Route::prefix('profil')->name('about.')->group(function () {
    Route::get('/profil-sekolah', [AboutController::class, 'profile'])->name('profile');
    Route::get('/visi-misi-nilai', [AboutController::class, 'visionMission'])->name('vision-mission');
    Route::get('/keunggulan', [AboutController::class, 'advantages'])->name('advantages');
    Route::get('/struktur-organisasi', [AboutController::class, 'structure'])->name('structure');
    Route::get('/fasilitas', [AboutController::class, 'facilities'])->name('facilities');
    Route::get('/staff-pengajar', [AboutController::class, 'teachingStaff'])->name('teaching-staff');
    Route::get('/staff-tenaga-pendidikan', [AboutController::class, 'educationalStaff'])->name('educational-staff');
});

// Jenjang Pendidikan Routes (BARU - Ganti Agenda)
Route::prefix('jenjang-pendidikan')->name('education.')->group(function () {
    Route::get('/', [EducationLevelController::class, 'index'])->name('index');
    Route::get('/{slug}', [EducationLevelController::class, 'show'])->name('show');
    // Atau bisa langsung:
    Route::get('/tk', [EducationLevelController::class, 'tk'])->name('tk');
    Route::get('/sd', [EducationLevelController::class, 'sd'])->name('sd');
    Route::get('/smp', [EducationLevelController::class, 'smp'])->name('smp');
    Route::get('/sma', [EducationLevelController::class, 'sma'])->name('sma');
});

// Program & Kegiatan Routes (BARU - Ganti Ekstrakurikuler)
Route::prefix('program-kegiatan')->name('program.')->group(function () {
    Route::get('/', [ProgramController::class, 'index'])->name('index');
    Route::get('/{program}', [ProgramController::class, 'show'])->name('show');
});

// Informasi Routes (Tetap sama)
Route::prefix('informasi')->name('information.')->group(function () {
    Route::get('/', [InformationController::class, 'index'])->name('index');
    Route::get('/kategori/{category}', [InformationController::class, 'category'])->name('category');
    Route::get('/{slug}', [InformationController::class, 'show'])->name('show');
});

// Prestasi Routes (BARU - Ganti Galeri)
Route::prefix('prestasi')->name('achievement.')->group(function () {
    Route::get('/', [AchievementController::class, 'index'])->name('index');
    Route::get('/akademik', [AchievementController::class, 'akademik'])->name('akademik');
    Route::get('/non-akademik', [AchievementController::class, 'nonAkademik'])->name('non-akademik');
    Route::get('/lainnya', [AchievementController::class, 'lainnya'])->name('lainnya');
    Route::get('/{achievement}', [AchievementController::class, 'show'])->name('show');
});

// Masukan & Saran Routes (Tetap sama)
Route::prefix('masukan-saran')->name('feedback.')->group(function () {
    Route::get('/', [FeedbackController::class, 'index'])->name('index');
    Route::post('/', [FeedbackController::class, 'store'])->name('store');
});

// Kontak Routes (Tetap sama)
Route::prefix('kontak')->name('contact.')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('index');
    Route::post('/', [ContactController::class, 'store'])->name('store');
});

// Search
Route::get('/search', [HomeController::class, 'search'])->name('search');

// PPDB
Route::get('/ppdb', function () {
    return view('frontend.ppdb.index');
})->name('ppdb');
