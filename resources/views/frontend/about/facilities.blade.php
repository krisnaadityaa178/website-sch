{{-- resources/views/frontend/about/facilities.blade.php --}}

@extends('layouts.app')

@section('title', 'Fasilitas - Yayasan Perguruan Gajah Mada')

@section('content')

<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-2">Fasilitas Sekolah</h1>
        <p class="text-xm text-white/90">Sarana dan prasarana pendukung pembelajaran</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        @if($facilities->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($facilities as $facility)
            <div class="card card-hover overflow-hidden">
                @if($facility->image)
                <div class="relative overflow-hidden -mx-6 -mt-6 mb-6">
                    <img src="{{ Storage::url($facility->image) }}" 
                        alt="{{ $facility->name }}" 
                        class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                </div>
                @endif
                
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-14 h-14 bg-primary-100 text-primary-600 rounded-lg flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-heading font-bold text-xl mb-2 text-neutral-900">
                            {{ $facility->name }}
                        </h3>
                        <p class="text-neutral-600 leading-relaxed">
                            {{ $facility->description }}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <p class="text-neutral-500 text-lg">Data fasilitas belum tersedia</p>
        </div>
        @endif
    </div>
</section>

@endsection