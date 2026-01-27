@extends('layouts.app')

@section('title', 'Struktur Organisasi - Yayasan Perguruan Gadjah Mada')

@section('content')

{{-- Page Header --}}
<section class="page-header hero-gradient">
    <div class="container-custom">
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('about.profile') }}">Profil</a>
            <span>/</span>
            <span>Struktur Organisasi</span>
        </nav>
        <h1 class="page-title">Struktur Organisasi</h1>
        <p class="page-subtitle">Susunan kepemimpinan dan pengelolaan sekolah</p>
    </div>
</section>

{{-- Structure Content --}}
<section class="section bg-white">
    <div class="container-custom">
        @if($structure)
        <div class="max-w-4xl mx-auto">
            {{-- Title --}}
            @if($structure->title)
            <h2 class="text-3xl font-heading font-bold text-center mb-8">
                {{ $structure->title }}
            </h2>
            @endif

            {{-- Structure Image --}}
            @if($structure->image)
            <div class="mb-8">
                <img src="{{ Storage::url($structure->image) }}" 
                     alt="Struktur Organisasi" 
                     class="w-full rounded-lg shadow-lg">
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
        <div class="text-center py-12">
            <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-xl font-semibold text-neutral-700 mb-2">Struktur Organisasi Belum Tersedia</h3>
            <p class="text-neutral-500 mb-6">Informasi struktur organisasi sedang dalam proses pembaruan</p>
            <a href="{{ route('about.profile') }}" class="btn btn-primary">
                Kembali ke Profil
            </a>
        </div>
        @endif
    </div>
</section>

@endsection