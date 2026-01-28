{{-- resources/views/frontend/gallery/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Galeri - Yayasan Perguruan Gadjah mada')

@section('content')

<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">Galeri</h1>
        <p class="text-xm text-white/90">Dokumentasi kegiatan dan momen penting sekolah</p>
    </div>
</section>

{{-- Filter Categories --}}
@if($categories->count() > 0)
<section class="bg-white py-6 border-b sticky top-[73px] z-40">
    <div class="container-custom">
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('gallery.index') }}" 
                class="px-4 py-2 rounded-lg {{ !request('category') ? 'bg-primary-600 text-white' : 'bg-neutral-100 text-neutral-700 hover:bg-neutral-200' }} transition-colors">
                Semua
            </a>
            @foreach($categories as $category)
            <a href="{{ route('gallery.category', $category) }}" 
                class="px-4 py-2 rounded-lg {{ request('category') == $category ? 'bg-primary-600 text-white' : 'bg-neutral-100 text-neutral-700 hover:bg-neutral-200' }} transition-colors">
                {{ $category }}
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section bg-neutral-50">
    <div class="container-custom">
        @if($galleries->count() > 0)
        {{-- Gallery Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" id="gallery-grid">
            @foreach($galleries as $index => $gallery)
            <div class="group cursor-pointer gallery-item" 
                 onclick="openLightbox({{ $index }})"
                 data-index="{{ $index }}"
                 data-url="{{ Storage::url($gallery->image) }}"
                 data-title="{{ $gallery->title }}"
                 data-date="{{ $gallery->event_date ? $gallery->event_date->format('d M Y') : '' }}">
                <div class="relative overflow-hidden rounded-lg aspect-square bg-neutral-200">
                    <img src="{{ Storage::url($gallery->image) }}" 
                         alt="{{ $gallery->title }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    
                    {{-- Overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <h3 class="text-white font-semibold mb-1 text-sm line-clamp-2">{{ $gallery->title }}</h3>
                            @if($gallery->event_date)
                            <p class="text-white/80 text-xs">{{ $gallery->event_date->format('d M Y') }}</p>
                            @endif
                        </div>
                        
                        {{-- View Icon --}}
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Lightbox Modal --}}
        <div id="lightbox" class="fixed inset-0 z-50 bg-black/95 hidden items-center justify-center p-4">
            {{-- Close Button --}}
            <button onclick="closeLightbox()" 
                    class="absolute top-4 right-4 w-12 h-12 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white z-50 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            {{-- Previous Button --}}
            <button onclick="prevImage()" 
                    class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition-colors z-40">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            {{-- Image Container --}}
            <div class="max-w-6xl w-full text-center">
                <img id="lightbox-image" 
                     src="" 
                     alt=""
                     class="w-full h-auto max-h-[75vh] object-contain rounded-lg mx-auto mb-4"
                     style="display: block;">
                
                <div class="text-white">
                    <h3 id="lightbox-title" class="text-2xl font-bold mb-2"></h3>
                    <p id="lightbox-date" class="text-sm text-white/80"></p>
                </div>
            </div>

            {{-- Next Button --}}
            <button onclick="nextImage()" 
                    class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition-colors z-40">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            {{-- Counter --}}
            <div id="lightbox-counter" class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white text-sm bg-black/50 px-4 py-2 rounded-full z-40">
                1 / 1
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $galleries->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-neutral-500 text-lg">Galeri foto belum tersedia</p>
        </div>
        @endif
    </div>
</section>

@push('scripts')
<script>
// Pure JavaScript Lightbox - No Alpine needed!
let currentIndex = 0;
let images = [];

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Collect all gallery items
    const items = document.querySelectorAll('.gallery-item');
    images = Array.from(items).map(item => ({
        url: item.dataset.url,
        title: item.dataset.title,
        date: item.dataset.date
    }));
    
    console.log('Gallery initialized with', images.length, 'images');
    console.log('Images:', images);
});

function openLightbox(index) {
    currentIndex = index;
    const lightbox = document.getElementById('lightbox');
    const img = document.getElementById('lightbox-image');
    const title = document.getElementById('lightbox-title');
    const date = document.getElementById('lightbox-date');
    const counter = document.getElementById('lightbox-counter');
    
    // Set content
    const current = images[currentIndex];
    console.log('Opening lightbox:', current);
    
    img.src = current.url;
    img.alt = current.title;
    title.textContent = current.title;
    date.textContent = current.date;
    counter.textContent = `${currentIndex + 1} / ${images.length}`;
    
    // Show lightbox
    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');
    document.body.style.overflow = '';
}

function nextImage() {
    currentIndex = (currentIndex + 1) % images.length;
    updateLightbox();
}

function prevImage() {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    updateLightbox();
}

function updateLightbox() {
    const img = document.getElementById('lightbox-image');
    const title = document.getElementById('lightbox-title');
    const date = document.getElementById('lightbox-date');
    const counter = document.getElementById('lightbox-counter');
    
    const current = images[currentIndex];
    
    img.src = current.url;
    img.alt = current.title;
    title.textContent = current.title;
    date.textContent = current.date;
    counter.textContent = `${currentIndex + 1} / ${images.length}`;
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    const lightbox = document.getElementById('lightbox');
    if (!lightbox.classList.contains('hidden')) {
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') prevImage();
        if (e.key === 'ArrowRight') nextImage();
    }
});

// Click outside to close
document.getElementById('lightbox')?.addEventListener('click', function(e) {
    if (e.target === this) closeLightbox();
});
</script>
@endpush

@endsection