<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\AgendaController;
use App\Http\Controllers\Frontend\ExtracurricularController;
use App\Http\Controllers\Frontend\InformationController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\FeedbackController;
use App\Http\Controllers\Frontend\ContactController;

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil Kami (About) Routes - dengan dropdown
Route::prefix('profil')->name('about.')->group(function () {
    // Profil Sekolah
    Route::get('/profil-sekolah', [AboutController::class, 'profile'])->name('profile');
    
    // Visi, Misi & Tujuan
    Route::get('/visi-misi', [AboutController::class, 'visionMission'])->name('vision-mission');
    
    // Sejarah Sekolah
    Route::get('/sejarah', [AboutController::class, 'history'])->name('history');
    
    // Struktur Organisasi
    Route::get('/struktur-organisasi', [AboutController::class, 'structure'])->name('structure');
    
    // Fasilitas
    Route::get('/fasilitas', [AboutController::class, 'facilities'])->name('facilities');
    
    // Staff Pengajar
    Route::get('/staff-pengajar', [AboutController::class, 'teachingStaff'])->name('teaching-staff');
    
    // Staff Tenaga Pendidikan
    Route::get('/staff-tenaga-pendidikan', [AboutController::class, 'educationalStaff'])->name('educational-staff');
});

// Agenda Routes
Route::prefix('agenda')->name('agenda.')->group(function () {
    Route::get('/', [AgendaController::class, 'index'])->name('index');
    Route::get('/{agenda}', [AgendaController::class, 'show'])->name('show');
});

// Ekstrakurikuler Routes
Route::prefix('ekstrakurikuler')->name('extracurricular.')->group(function () {
    Route::get('/', [ExtracurricularController::class, 'index'])->name('index');
    Route::get('/{extracurricular}', [ExtracurricularController::class, 'show'])->name('show');
});

// Informasi Routes
Route::prefix('informasi')->name('information.')->group(function () {
    Route::get('/', [InformationController::class, 'index'])->name('index');
    Route::get('/kategori/{category}', [InformationController::class, 'category'])->name('category');
    Route::get('/{slug}', [InformationController::class, 'show'])->name('show');
});

// Galeri Routes
Route::prefix('galeri')->name('gallery.')->group(function () {
    Route::get('/', [GalleryController::class, 'index'])->name('index');
    Route::get('/kategori/{category}', [GalleryController::class, 'category'])->name('category');
});

// Masukan & Saran Routes
Route::prefix('masukan-saran')->name('feedback.')->group(function () {
    Route::get('/', [FeedbackController::class, 'index'])->name('index');
    Route::post('/', [FeedbackController::class, 'store'])->name('store');
});

// Kontak Routes
Route::prefix('kontak')->name('contact.')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('index');
    Route::post('/', [ContactController::class, 'store'])->name('store');
});

// Sitemap
Route::get('/sitemap.xml', function() {
    $informations = \App\Models\Information::where('is_active', true)
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderBy('published_at', 'desc')
        ->get();
    
    $agendas = \App\Models\Agenda::where('is_active', true)
        ->orderBy('start_date', 'desc')
        ->get();
    
    $galleries = \App\Models\Gallery::where('is_active', true)
        ->orderBy('event_date', 'desc')
        ->get();

    return response()->view('sitemap', [
        'informations' => $informations,
        'agendas' => $agendas,
        'galleries' => $galleries,
    ])->header('Content-Type', 'text/xml');
})->name('sitemap');

// Search
Route::get('/search', [HomeController::class, 'search'])->name('search');

// PPDB Route (Optional - redirect to PMB category)
Route::get('/ppdb', function() {
    return redirect()->route('information.category', 'PMB');
})->name('ppdb');