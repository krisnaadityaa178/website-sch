{{-- resources/views/frontend/program/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Program & Kegiatan - Yayasan Perguruan Gajah Mada')

@section('content')

<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">Program & Kegiatan</h1>
        <p class="text-xm text-white/90">Berbagai program dan kegiatan untuk mengembangkan potensi siswa</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        @if($programs->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($programs as $program)
            <article class="card card-hover overflow-hidden">
                @if($program->image)
                <div class="relative overflow-hidden -mx-6 -mt-6 mb-6">
                    <img src="{{ Storage::url($program->image) }}" 
                        alt="{{ $program->title }}" 
                        class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 left-4">
                        @if($program->type)
                        <span class="badge {{ $program->type == 'Program' ? 'badge-primary' : 'badge-success' }}">
                            {{ $program->type }}
                        </span>
                        @endif
                    </div>
                </div>
                @endif

                <div class="space-y-4">
                    <div>
                        <h3 class="font-heading font-bold text-xl text-neutral-900 mb-2 leading-tight">
                            {{ $program->title }}
                        </h3>
                        
                        <div class="flex flex-wrap gap-3 text-sm text-neutral-600">
                            @if($program->event_date)
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $program->event_date->format('d M Y') }}
                            </span>
                            @endif
                            
                            @if($program->organizer)
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ $program->organizer }}
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="prose prose-sm max-w-none text-neutral-600">
                        {!! Str::limit(strip_tags($program->description), 150) !!}
                    </div>

                    <a href="{{ route('program.show', $program) }}" class="text-primary-600 font-medium inline-flex items-center gap-2 hover:gap-3 transition-all">
                        Lihat Selengkapnya
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $programs->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-neutral-500 text-lg">Program & kegiatan belum tersedia</p>
        </div>
        @endif
    </div>
</section>

@endsection