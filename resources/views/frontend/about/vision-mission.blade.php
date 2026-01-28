{{-- resources/views/frontend/about/vision-mission.blade.php --}}

@extends('layouts.app')

@section('title', 'Visi, Misi & Tujuan - Yayasan Perguruan Gadjah Mada')

@section('content')

{{-- Header --}}
<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-4xl md:text-5xl font-heading font-bold mb-4">
            Visi, Misi & Tujuan
        </h1>
        <p class="text-lg md:text-xl text-white/90">
            Landasan dan arah pengembangan sekolah
        </p>
    </div>
</section>

<section class="section bg-neutral-50">
<div class="container-custom">
<div class="max-w-6xl mx-auto">

@if($visionMission)

{{-- Featured Image --}}
@if($visionMission->image)
<div class="mb-16 -mt-16">
    <div
        class="bg-white rounded-2xl shadow-xl overflow-hidden p-4 transition-all hover:shadow-2xl hover:-translate-y-1">
        <img
            src="{{ Storage::url($visionMission->image) }}"
            alt="Visi Misi Tujuan"
            class="w-full h-auto rounded-xl block object-cover">
    </div>
</div>
@endif


{{-- ================= VISI ================= --}}
<div class="mb-16">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden
                transition-all hover:shadow-xl hover:-translate-y-1">

        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5
                                 c4.478 0 8.268 2.943 9.542 7
                                 -1.274 4.057-5.064 7-9.542 7
                                 -4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-white">VISI</h2>
                    <p class="text-white/80 text-sm">Pandangan Masa Depan</p>
                </div>
            </div>
        </div>

        <div class="p-8 md:p-10">
            <div class="prose prose-lg max-w-none text-neutral-800">
                {!! $visionMission->content !!}
            </div>
        </div>
    </div>
</div>

{{-- ================= MISI ================= --}}
@php
$misiItems = collect($visionMission->meta_data ?? [])
    ->filter(fn($v,$k) => str_starts_with($k,'misi_') && $v)
    ->values();
@endphp

@if($misiItems->count())
<div class="mb-16">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden
                transition-all hover:shadow-xl hover:-translate-y-1">

        <div class="bg-gradient-to-r from-secondary-600 to-secondary-700 px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2
                                 a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-white">MISI</h2>
                    <p class="text-white/80 text-sm">Langkah Strategis</p>
                </div>
            </div>
        </div>

        <div class="p-8 md:p-10">
            <ol class="prose prose-lg max-w-none space-y-6 list-none pl-0">
                @foreach($misiItems as $i => $misi)
                <li class="flex gap-4">
                    <span class="font-bold text-secondary-600 text-xl">
                        {{ $i + 1 }}.
                    </span>
                    <p class="text-neutral-700 leading-relaxed">
                        {{ $misi }}
                    </p>
                </li>
                @endforeach
            </ol>
        </div>
    </div>
</div>
@endif

{{-- ================= TUJUAN ================= --}}
@php
$tujuanItems = collect($visionMission->meta_data ?? [])
    ->filter(fn($v,$k) => str_starts_with($k,'tujuan_') && $v)
    ->values();
@endphp

@if($tujuanItems->count())
<div class="mb-16">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden
                transition-all hover:shadow-xl hover:-translate-y-1">

        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-white">Nilai - Nilai Sekolah</h2>
                    <p class="text-white/80 text-sm">Nilai - nilai yang Kami Tanamkan</p>
                </div>
            </div>
        </div>

        <div class="p-8 md:p-10">
            <ul class="prose prose-lg max-w-none space-y-5 list-none pl-0">
                @foreach($tujuanItems as $tujuan)
                <li class="flex gap-4">
                    <svg class="w-6 h-6 text-yellow-500 mt-1 flex-shrink-0"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                    <p class="text-neutral-700 leading-relaxed">
                        {{ $tujuan }}
                    </p>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endif

@endif

</div>
</div>
</section>

@endsection
