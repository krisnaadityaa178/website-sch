@extends('layouts.app')

@section('title', 'Struktur Organisasi - Yayasan Perguruan Gadjah Mada')

@section('content')

{{-- Page Header - DIPERBAIKI --}}
<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">Struktur Organisasi</h1>
        <p class="text-mx text-white/90">Susunan kepemimpinan dan pengelolaan sekolah</p>
    </div>
</section>

{{-- Structure Content --}}
<section class="section bg-white">
    <div class="container-custom">
        @if($structure)
        <div class="max-w-5xl mx-auto">
            {{-- Title --}}
            <!-- @if($structure->title)
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4 text-neutral-900">
                    {{ $structure->title }}
                </h2>
                <div class="w-24 h-1 bg-primary-600 mx-auto"></div>
            </div> -->
            @endif

            {{-- Structure Image --}}
            @if($structure->image)
            <div class="mb-12">
                <img src="{{ Storage::url($structure->image) }}" 
                     alt="Struktur Organisasi" 
                     class="w-full rounded-2xl shadow-xl hover:shadow-2xl transition-shadow">
            </div>
            @endif

            {{-- Content Description --}}
            @if($structure->content)
            <div class="prose prose-lg max-w-none">
                {!! $structure->content !!}
            </div>
            @endif
        </div>
        @else
        <div class="text-center py-16">
            <div class="w-32 h-32 mx-auto mb-6 bg-neutral-100 rounded-full flex items-center justify-center">
                <svg class="w-16 h-16 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-neutral-800 mb-3">Struktur Organisasi Belum Tersedia</h3>
            <p class="text-neutral-600 mb-8 text-lg">Informasi struktur organisasi sedang dalam proses pembaruan</p>
            <a href="{{ route('about.profile') }}" class="btn btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Profil
            </a>
        </div>
        @endif
    </div>
</section>

@endsection