@extends('layouts.app')

@section('title', 'Galeri ' . $category . ' - Yayasan Perguruan Gadjah Mada')

@section('content')

{{-- Page Header --}}
<section class="page-header hero-gradient">
    <div class="container-custom">
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('gallery.index') }}">Galeri</a>
            <span>/</span>
            <span>{{ $category }}</span>
        </nav>
        <h1 class="page-title">Galeri {{ $category }}</h1>
        <p class="page-subtitle">Dokumentasi {{ strtolower($category) }} sekolah</p>
    </div>
</section>

{{-- Gallery Grid --}}
<section class="section bg-white">
    <div class="container-custom">
        @if($galleries->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($galleries as $gallery)
            <div class="relative group overflow-hidden rounded-lg aspect-square cursor-pointer"
                 x-data="{ showModal: false }"
                 @click="showModal = true">
                <img src="{{ Storage::url($gallery->image) }}" 
                    alt="{{ $gallery->title }}" 
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                    <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                        <h3 class="font-semibold mb-1">{{ $gallery->title }}</h3>
                        @if($gallery->event_date)
                        <p class="text-sm text-white/80">{{ $gallery->event_date->format('d M Y') }}</p>
                        @endif
                    </div>
                </div>

                {{-- Modal --}}
                <div x-show="showModal" 
                     @click.away="showModal = false"
                     x-transition
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80"
                     style="display: none;">
                    <div class="relative max-w-4xl w-full bg-white rounded-lg p-4" @click.stop>
                        <button @click="showModal = false" 
                                class="absolute top-2 right-2 w-10 h-10 flex items-center justify-center bg-white/10 hover:bg-white/20 rounded-full text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                        <img src="{{ Storage::url($gallery->image) }}" 
                             alt="{{ $gallery->title }}" 
                             class="w-full h-auto rounded">
                        <div class="mt-4">
                            <h3 class="text-xl font-bold mb-2">{{ $gallery->title }}</h3>
                            @if($gallery->description)
                            <p class="text-neutral-600 mb-2">{{ $gallery->description }}</p>
                            @endif
                            @if($gallery->event_date)
                            <p class="text-sm text-neutral-500">
                                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $gallery->event_date->format('d M Y') }}
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            {{ $galleries->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-xl font-semibold text-neutral-700 mb-2">Belum Ada Galeri</h3>
            <p class="text-neutral-500 mb-6">Galeri untuk kategori {{ $category }} belum tersedia</p>
            <a href="{{ route('gallery.index') }}" class="btn btn-primary">
                Kembali ke Galeri
            </a>
        </div>
        @endif
    </div>
</section>

@endsection