{{-- resources/views/frontend/program/show.blade.php --}}

@extends('layouts.app')

@section('title', $program->title . ' - Yayasan Perguruan Gajah Mada')

@section('content')

{{-- Hero --}}
<section class="relative h-[500px]">
    @if($program->image)
    <img src="{{ Storage::url($program->image) }}" 
         alt="{{ $program->title }}" 
         class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
    @else
    <div class="absolute inset-0 hero-gradient"></div>
    @endif
    
    <div class="absolute inset-0 flex items-end">
        <div class="container-custom text-white pb-12">
            @if($program->type)
            <span class="inline-block badge {{ $program->type == 'Program' ? 'badge-primary' : 'badge-success' }} mb-4">
                {{ $program->type }}
            </span>
            @endif
            <h1 class="text-4xl md:text-5xl font-heading font-bold mb-4">{{ $program->title }}</h1>
            
            <div class="flex flex-wrap gap-4 text-white/90">
                @if($program->event_date)
                <span class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $program->event_date->format('d F Y') }}
                </span>
                @endif
                
                @if($program->organizer)
                <span class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    {{ $program->organizer }}
                </span>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Content --}}
<section class="section bg-white">
    <div class="container-custom">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            {{-- Main Content --}}
            <div class="lg:col-span-2">
                <article class="prose prose-lg max-w-none">
                    {!! $program->description !!}
                </article>
                
                {{-- Share Buttons --}}
                <div class="mt-12 pt-8 border-t border-neutral-200">
                    <h3 class="font-heading font-bold text-lg mb-4">Bagikan:</h3>
                    <div class="flex gap-3">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('program.show', $program)) }}" 
                            target="_blank"
                            class="w-10 h-10 bg-blue-600 text-white rounded-lg flex items-center justify-center hover:bg-blue-700 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('program.show', $program)) }}&text={{ urlencode($program->title) }}" 
                            target="_blank"
                            class="w-10 h-10 bg-blue-400 text-white rounded-lg flex items-center justify-center hover:bg-blue-500 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($program->title . ' - ' . route('program.show', $program)) }}" 
                            target="_blank"
                            class="w-10 h-10 bg-green-600 text-white rounded-lg flex items-center justify-center hover:bg-green-700 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                {{-- Back Button --}}
                <div class="card mb-6">
                    <a href="{{ route('program.index') }}" class="btn btn-outline w-full">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Daftar
                    </a>
                </div>

                {{-- Related Programs --}}
                @if($relatedPrograms->count() > 0)
                <div class="card">
                    <h3 class="font-heading font-bold text-xl mb-6">Program Lainnya</h3>
                    <div class="space-y-6">
                        @foreach($relatedPrograms as $related)
                        <article class="group">
                            @if($related->image)
                            <a href="{{ route('program.show', $related) }}">
                                <img src="{{ Storage::url($related->image) }}" 
                                    alt="{{ $related->title }}" 
                                    class="w-full h-32 object-cover rounded-lg mb-3 group-hover:opacity-75 transition-opacity">
                            </a>
                            @endif
                            <h4 class="font-semibold text-neutral-900 mb-2 group-hover:text-primary-600 transition-colors">
                                <a href="{{ route('program.show', $related)}}"  class="line-clamp-2">
                                    {{ $related->title }}
                                </a>
                            </h4>
                            @if($related->event_date)
                            <p class="text-sm text-neutral-600">
                                {{ $related->event_date->format('d M Y') }}
                            </p>
                            @endif
                        </article>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection