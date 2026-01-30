{{-- resources/views/frontend/about/vision-mission.blade.php --}}

@extends('layouts.app')

@section('title', 'Visi, Misi & Nilai - Yayasan Perguruan Gajah Mada')

@section('content')

{{-- Hero --}}
<section class="hero-gradient text-white py-16">
    <div class="container-custom text-center">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">Visi, Misi & Nilai Sekolah</h1>
        <p class="text-xm text-white/90">Fondasi dan arah pendidikan kami</p>
    </div>
</section>

{{-- Content --}}
<section class="section bg-white">
    <div class="container-custom">
        <div class="max-w-5xl mx-auto">
            @if($visionMission)
                {{-- Image --}}
                @if($visionMission->image)
                <div class="mb-12">
                    <img src="{{ Storage::url($visionMission->image) }}" 
                        alt="Visi Misi & Nilai" 
                        class="w-full max-w-3xl mx-auto rounded-xl shadow-lg">
                </div>
                @endif

                {{-- Pendahuluan --}}
                @if($visionMission->introduction)
                <div class="mb-12">
                    <div class="prose prose-lg max-w-none text-neutral-700 leading-relaxed text-center">
                        <p class="text-xl">{{ $visionMission->introduction }}</p>
                    </div>
                </div>
                @endif

                {{-- Visi --}}
                @if($visionMission->vision)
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
                        <p class="text-lg text-neutral-700 leading-relaxed whitespace-pre-line">{{ $visionMission->vision }}</p>
                    </div>
                </div>
                @endif

                {{-- Misi --}}
                @if($visionMission->mission)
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
                        @php
                            $missions = explode("\n", $visionMission->mission);
                            $missionNumber = 1;
                        @endphp
                        @foreach($missions as $mission)
                            @if(trim($mission))
                            <div class="flex gap-4 p-6 bg-white border-l-4 border-secondary-600 rounded-r-xl shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex-shrink-0 w-8 h-8 bg-secondary-100 text-secondary-600 rounded-full flex items-center justify-center font-bold">
                                    {{ $missionNumber++ }}
                                </div>
                                <p class="text-neutral-700 leading-relaxed">{{ trim($mission) }}</p>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Nilai-Nilai --}}
                @if($visionMission->values)
                <div>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-accent-yellow-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-heading font-bold text-neutral-900">NILAI-NILAI SEKOLAH</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @php
                            $values = explode("\n", $visionMission->values);
                        @endphp
                        @foreach($values as $value)
                            @if(trim($value))
                            <div class="p-6 bg-gradient-to-br from-neutral-50 to-neutral-100 rounded-xl hover:shadow-md transition-shadow">
                                <div class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-accent-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <p class="text-neutral-700">{{ trim($value) }}</p>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif
            @else
            <div class="text-center py-12">
                <p class="text-neutral-500">Informasi visi, misi & nilai belum tersedia</p>
            </div>
            @endif
        </div>
    </div>
</section>

@endsection
