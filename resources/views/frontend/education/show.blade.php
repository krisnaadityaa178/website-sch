{{-- resources/views/frontend/education/show.blade.php --}}

@extends('layouts.app')

@section('title', $education->full_name . ' - Yayasan Perguruan Gajah Mada')

@section('content')

{{-- Hero --}}
<section class="relative h-[400px] bg-gradient-to-br from-primary-600 to-secondary-600">
    @if($education->image)
    <img src="{{ Storage::url($education->image) }}" 
        alt="{{ $education->full_name }}" 
        class="absolute inset-0 w-full h-full object-cover opacity-20">
    @endif
    <div class="absolute inset-0 flex items-center">
        <div class="container-custom text-white">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full mb-6">
                <span class="text-3xl font-semibold">{{ $education->name }}</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">{{ $education->full_name }}</h1>
            @if($education->age_range)
            <p class="text-xm text-white/90">Untuk usia {{ $education->age_range }}</p>
            @endif
        </div>
    </div>
</section>

{{-- Content --}}
<section class="section bg-white">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            {{-- Description --}}
            <div class="prose prose-lg max-w-none mb-12">
                {!! $education->description !!}
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Kurikulum --}}
                @if($education->curriculum)
                <div class="card">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-primary-100 text-primary-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-heading font-bold text-neutral-900">Kurikulum</h2>
                    </div>
                    <p class="text-neutral-600 leading-relaxed whitespace-pre-line">{{ $education->curriculum }}</p>
                </div>
                @endif

                {{-- Fasilitas --}}
                @if($education->facilities)
                <div class="card">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-secondary-100 text-secondary-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-heading font-bold text-neutral-900">Fasilitas</h2>
                    </div>
                    <div class="space-y-2">
                        @foreach(explode("\n", $education->facilities) as $facility)
                        @if(trim($facility))
                        <div class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-secondary-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-neutral-600">{{ trim($facility) }}</span>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- CTA --}}
            <div class="mt-12 text-center p-8 bg-gradient-to-br from-primary-50 to-secondary-50 rounded-xl">
                <h3 class="text-2xl font-heading font-bold mb-4">Tertarik Bergabung?</h3>
                <p class="text-neutral-600 mb-6">Daftarkan putra-putri Anda sekarang dan wujudkan masa depan gemilang</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('ppdb') }}" class="btn btn-primary">
                        Informasi PPDB
                    </a>
                    <a href="{{ route('contact.index') }}" class="btn btn-outline">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection