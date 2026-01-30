{{-- resources/views/frontend/about/advantages.blade.php --}}

@extends('layouts.app')

@section('title', 'Keunggulan Sekolah - Yayasan Perguruan Gajah Mada')

@section('content')

<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">Keunggulan Sekolah</h1>
        <p class="text-xm text-white/90">Mengapa memilih Yayasan Perguruan Gajah Mada</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        <div class="max-w-5xl mx-auto">
            @if($advantages && $advantages->image)
            <div class="mb-12">
                <img src="{{ Storage::url($advantages->image) }}" 
                    alt="Keunggulan Sekolah" 
                    class="w-full rounded-xl shadow-lg">
            </div>
            @endif

            @if($advantages)
                {{-- Parse content untuk poin-poin --}}
                <div class="prose prose-lg max-w-none mb-12">
                    {!! $advantages->content !!}
                </div>

                {{-- Jika ada meta_data dengan poin keunggulan --}}
                @if($advantages->meta_data)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($advantages->meta_data as $key => $value)
                    <div class="card card-hover">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-primary-100 text-primary-600 rounded-lg flex items-center justify-center font-bold text-xl">
                                {{ str_replace(['keunggulan_', 'advantage_'], '', $key) }}
                            </div>
                            <div class="flex-1">
                                <p class="text-neutral-700 leading-relaxed">{{ $value }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                {{-- Alternatif: Parsing dari content jika format list --}}
                @php
                    $contentLines = explode("\n", strip_tags($advantages->content));
                    $points = array_filter($contentLines, function($line) {
                        return preg_match('/^[\d\.\-\*\•]\s+/', trim($line));
                    });
                @endphp

                @if(count($points) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-12">
                    @foreach($points as $index => $point)
                    <div class="card card-hover">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-secondary-100 text-secondary-600 rounded-lg flex items-center justify-center font-bold text-xl">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-1">
                                <p class="text-neutral-700 leading-relaxed">{{ preg_replace('/^[\d\.\-\*\•]\s+/', '', trim($point)) }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            @else
            <div class="text-center py-12">
                <p class="text-neutral-500">Informasi keunggulan sekolah belum tersedia</p>
            </div>
            @endif
        </div>
    </div>
</section>

@endsection