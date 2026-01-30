<!-- {{-- resources/views/frontend/about/history.blade.php --}}

@extends('layouts.app')

@section('title', 'Sejarah Sekolah - Yayasan Perguruan Gajah Mada')

@section('content')

{{-- Breadcrumb --}}
<section class="bg-neutral-100 py-8">
    <div class="container-custom">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="text-neutral-600 hover:text-primary-600">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-neutral-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-neutral-900 font-medium">Sejarah Sekolah</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</section>

{{-- Hero --}}
<section class="hero-gradient text-white py-16">
    <div class="container-custom text-center">
        <h1 class="text-3xl md:text-4xl font-heading font-bold mb-4">Sejarah Singkat</h1>
        <p class="text-xm text-white/90">Yayasan Perguruan Gadjah Mada</p>
    </div>
</section>

{{-- Content --}}
<section class="section bg-white">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            @if($history && $history->image)
            <div class="mb-12">
                <img src="{{ Storage::url($history->image) }}" 
                    alt="Sejarah Sekolah" 
                    class="w-full rounded-xl shadow-lg">
            </div>
            @endif

            @if($history)
            <div class="prose prose-lg max-w-none">
                {!! $history->content !!}
            </div>
            @else
            <div class="text-center py-12">
                <p class="text-neutral-500">Informasi sejarah sekolah belum tersedia</p>
            </div>
            @endif
        </div>
    </div>
</section>

@endsection -->