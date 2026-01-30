{{-- resources/views/frontend/education/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Jenjang Pendidikan - Yayasan Perguruan Gajah Mada')

@section('content')

<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">Jenjang Pendidikan</h1>
        <p class="text-xm text-white/90">Pendidikan berkualitas dari TK hingga SMA</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        @if($educationLevels->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($educationLevels as $level)
            <div class="card card-hover text-center group">
                @if($level->image)
                <div class="relative overflow-hidden rounded-xl -mx-6 -mt-6 mb-6">
                    <img src="{{ Storage::url($level->image) }}" 
                        alt="{{ $level->full_name }}" 
                        class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                </div>
                @endif

                <div class="mb-4">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-100 text-primary-600 rounded-full mb-4">
                        <span class="text-2xl font-bold">{{ $level->name }}</span>
                    </div>
                    <h3 class="font-heading font-bold text-xl mb-2">{{ $level->full_name }}</h3>
                    @if($level->age_range)
                    <p class="text-sm text-neutral-600 mb-4">Usia: {{ $level->age_range }}</p>
                    @endif
                </div>

                <div class="prose prose-sm max-w-none text-neutral-600 mb-6">
                    {!! Str::limit(strip_tags($level->description), 120) !!}
                </div>

                <a href="{{ route('education.' . strtolower($level->name)) }}" class="btn btn-outline w-full">
                    Lihat Detail
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <p class="text-neutral-500 text-lg">Data jenjang pendidikan belum tersedia</p>
        </div>
        @endif
    </div>
</section>

@endsection