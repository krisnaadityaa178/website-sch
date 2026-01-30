{{-- resources/views/frontend/achievement/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Prestasi - Yayasan Perguruan Gajah Mada')

@section('content')

<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">Prestasi</h1>
        <p class="text-xm text-white/90">Pencapaian membanggakan siswa-siswi kami</p>
    </div>
</section>

{{-- Category Filter --}}
<section class="bg-white py-6 border-b sticky top-[73px] z-40">
    <div class="container-custom">
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('achievement.index') }}" 
                class="px-4 py-2 rounded-lg {{ request()->routeIs('achievement.index') ? 'bg-primary-600 text-white' : 'bg-neutral-100 text-neutral-700 hover:bg-neutral-200' }} transition-colors">
                Semua Prestasi
            </a>
            <a href="{{ route('achievement.akademik') }}" 
                class="px-4 py-2 rounded-lg {{ request()->routeIs('achievement.akademik') ? 'bg-primary-600 text-white' : 'bg-neutral-100 text-neutral-700 hover:bg-neutral-200' }} transition-colors">
                Akademik
            </a>
            <a href="{{ route('achievement.non-akademik') }}" 
                class="px-4 py-2 rounded-lg {{ request()->routeIs('achievement.non-akademik') ? 'bg-primary-600 text-white' : 'bg-neutral-100 text-neutral-700 hover:bg-neutral-200' }} transition-colors">
                Non-Akademik
            </a>
            <a href="{{ route('achievement.lainnya') }}" 
                class="px-4 py-2 rounded-lg {{ request()->routeIs('achievement.lainnya') ? 'bg-primary-600 text-white' : 'bg-neutral-100 text-neutral-700 hover:bg-neutral-200' }} transition-colors">
                Lainnya
            </a>
        </div>
    </div>
</section>

<section class="section bg-neutral-50">
    <div class="container-custom">
        @if($achievements->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($achievements as $achievement)
            <article class="card card-hover overflow-hidden">
                @if($achievement->image)
                <div class="relative overflow-hidden -mx-6 -mt-6 mb-6">
                    <img src="{{ Storage::url($achievement->image) }}" 
                        alt="{{ $achievement->title }}" 
                        class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 left-4 right-4 flex justify-between items-start">
                        <span class="badge {{ $achievement->category == 'akademik' ? 'badge-primary' : ($achievement->category == 'non-akademik' ? 'badge-success' : 'badge-warning') }}">
                            {{ $achievement->category_label }}
                        </span>
                        @if($achievement->rank)
                        <span class="badge bg-accent-yellow-500 text-white">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                            </svg>
                            {{ $achievement->rank }}
                        </span>
                        @endif
                    </div>
                </div>
                @endif

                <div class="space-y-3">
                    <h3 class="font-heading font-bold text-xl text-neutral-900 leading-tight">
                        {{ $achievement->title }}
                    </h3>

                    <p class="text-neutral-600 leading-relaxed">
                        {{ Str::limit($achievement->description, 120) }}
                    </p>

                    @if($achievement->student_name || $achievement->competition)
                    <div class="pt-3 border-t border-neutral-100 space-y-2 text-sm">
                        @if($achievement->student_name)
                        <div class="flex items-center gap-2 text-neutral-700">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>{{ $achievement->student_name }}</span>
                        </div>
                        @endif

                        @if($achievement->competition)
                        <div class="flex items-center gap-2 text-neutral-700">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span>{{ $achievement->competition }}</span>
                        </div>
                        @endif

                        @if($achievement->achievement_date)
                        <div class="flex items-center gap-2 text-neutral-700">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ $achievement->achievement_date->format('d M Y') }}</span>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $achievements->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
            </svg>
            <p class="text-neutral-500 text-lg">Prestasi belum tersedia</p>
        </div>
        @endif
    </div>
</section>

@endsection
