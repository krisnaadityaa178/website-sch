{{-- resources/views/frontend/about/vision-mission.blade.php --}}

@extends('layouts.app')

@section('title', 'Visi, Misi & Tujuan - SMA Swasta Harapan Medan')

@section('content')

{{-- Breadcrumb --}}
<section class="bg-neutral-100 py-8">
    <div class="container-custom">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="text-neutral-600 hover:text-primary-600">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-neutral-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-neutral-900 font-medium">Visi, Misi & Tujuan</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</section>

{{-- Content --}}
<section class="section bg-white">
    <div class="container-custom">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-heading font-bold mb-4 text-neutral-900">Visi, Misi, & Tujuan Sekolah</h1>
                <div class="w-24 h-1 bg-primary-600 mx-auto"></div>
            </div>

            @if($visionMission && $visionMission->image)
            <div class="mb-12">
                <img src="{{ Storage::url($visionMission->image) }}" 
                     alt="Visi Misi" 
                     class="w-full max-w-3xl mx-auto rounded-xl shadow-lg">
            </div>
            @endif

            @if($visionMission)
                {{-- Visi --}}
                <div class="mb-12">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-primary-600 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-heading font-bold text-neutral-900">VISI</h2>
                    </div>
                    <div class="bg-gradient-to-br from-primary-50 to-secondary-50 p-8 rounded-xl">
                        <div class="prose prose-lg max-w-none">
                            {!! $visionMission->content !!}
                        </div>
                    </div>
                </div>

                {{-- Misi --}}
                @if($visionMission->meta_data && isset($visionMission->meta_data['misi']))
                <div class="mb-12">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-secondary-600 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-heading font-bold text-neutral-900">MISI</h2>
                    </div>
                    <div class="space-y-4">
                        @foreach($visionMission->meta_data as $key => $value)
                            @if(str_starts_with($key, 'misi_'))
                            <div class="flex gap-4 p-6 bg-white border-l-4 border-secondary-600 rounded-r-xl shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex-shrink-0 w-8 h-8 bg-secondary-100 text-secondary-600 rounded-full flex items-center justify-center font-bold">
                                    {{ str_replace('misi_', '', $key) }}
                                </div>
                                <p class="text-neutral-700 leading-relaxed">{{ $value }}</p>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Tujuan --}}
                @if($visionMission->meta_data && isset($visionMission->meta_data['tujuan']))
                <div>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-accent-yellow-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-heading font-bold text-neutral-900">TUJUAN</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($visionMission->meta_data as $key => $value)
                            @if(str_starts_with($key, 'tujuan_'))
                            <div class="p-6 bg-gradient-to-br from-neutral-50 to-neutral-100 rounded-xl hover:shadow-md transition-shadow">
                                <div class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-accent-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <p class="text-neutral-700">{{ $value }}</p>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif
            @else
            <div class="text-center py-12">
                <p class="text-neutral-500">Informasi visi & misi belum tersedia</p>
            </div>
            @endif
        </div>
    </div>
</section>

@endsection