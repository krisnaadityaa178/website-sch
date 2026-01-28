{{-- resources/views/frontend/extracurricular/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Ekstrakurikuler - SMA Swasta Harapan Medan')

@section('content')

<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-sembold mb-2">Ekstrakurikuler</h1>
        <p class="text-xm text-white/90">Kegiatan pengembangan bakat dan minat siswa</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        @if($extracurriculars->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($extracurriculars as $ekskul)
            <div class="card card-hover overflow-hidden">
                @if($ekskul->image)
                <div class="relative overflow-hidden -mx-6 -mt-6 mb-6">
                    <img src="{{ Storage::url($ekskul->image) }}" 
                        alt="{{ $ekskul->name }}" 
                        class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4">
                        <h3 class="font-heading font-bold text-2xl text-white">
                            {{ $ekskul->name }}
                        </h3>
                    </div>
                </div>
                @else
                <h3 class="font-heading font-bold text-2xl text-neutral-900 mb-4">
                    {{ $ekskul->name }}
                </h3>
                @endif

                <div class="space-y-4">
                    <div class="prose max-w-none text-neutral-600">
                        {!! Str::limit(strip_tags($ekskul->description), 150) !!}
                    </div>

                    @if($ekskul->coach || $ekskul->schedule)
                    <div class="pt-4 border-t border-neutral-100 space-y-2 text-sm">
                        @if($ekskul->coach)
                        <div class="flex items-center gap-2 text-neutral-700">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span><strong>Pembina:</strong> {{ $ekskul->coach }}</span>
                        </div>
                        @endif

                        @if($ekskul->schedule)
                        <div class="flex items-center gap-2 text-neutral-700">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span><strong>Jadwal:</strong> {{ $ekskul->schedule }}</span>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($ekskul->achievements)
                    <div class="pt-4 border-t border-neutral-100">
                        <p class="text-xs font-semibold text-neutral-700 mb-2 uppercase">Prestasi</p>
                        <p class="text-sm text-neutral-600">{{ Str::limit($ekskul->achievements, 100) }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $extracurriculars->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-neutral-500 text-lg">Data ekstrakurikuler belum tersedia</p>
        </div>
        @endif
    </div>
</section>

@endsection