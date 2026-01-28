{{-- resources/views/frontend/information/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Informasi & Berita - Yayasan Perguruan Gadjah Mada')

@section('content')

<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">Informasi & Berita</h1>
        <p class="text-xm text-white/90">Update terkini seputar kegiatan sekolah</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main Content --}}
            <div class="lg:col-span-2">
                @if($information->count() > 0)
                <div class="space-y-8">
                    @foreach($information as $info)
                    <article class="card card-hover">
                        @if($info->featured_image)
                        <div class="relative overflow-hidden rounded-lg mb-6 -mx-6 -mt-6">
                            <a href="{{ route('information.show', $info->slug) }}">
                                <img src="{{ Storage::url($info->featured_image) }}" 
                                    alt="{{ $info->title }}" 
                                    class="w-full h-80 object-cover hover:scale-105 transition-transform duration-500">
                            </a>
                            <div class="absolute top-4 left-4">
                                <span class="badge badge-primary">{{ $info->category }}</span>
                            </div>
                        </div>
                        @endif

                        <div class="flex items-center gap-4 text-sm text-neutral-500 mb-4">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $info->published_at->format('d M Y') }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ $info->author->name }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                {{ $info->views }}
                            </span>
                        </div>

                        <h2 class="text-2xl font-heading font-bold text-neutral-900 mb-3 hover:text-primary-600 transition-colors">
                            <a href="{{ route('information.show', $info->slug) }}">{{ $info->title }}</a>
                        </h2>

                        <p class="text-neutral-600 mb-4 leading-relaxed">
                            {{ $info->excerpt ?? Str::limit(strip_tags($info->content), 200) }}
                        </p>

                        <a href="{{ route('information.show', $info->slug) }}" class="text-primary-600 font-medium inline-flex items-center gap-2 hover:gap-3 transition-all">
                            Baca Selengkapnya
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $information->links() }}
                </div>
                @else
                <div class="text-center py-16">
                    <p class="text-neutral-500 text-lg">Tidak ada informasi tersedia</p>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                {{-- Categories --}}
                <div class="card mb-8">
                    <h3 class="font-heading font-bold text-xl mb-4">Kategori</h3>
                    <div class="space-y-2">
                        @foreach($categories as $category)
                        <a href="{{ route('information.category', $category) }}" 
                           class="flex items-center justify-between p-3 rounded-lg hover:bg-neutral-50 transition-colors group">
                            <span class="text-neutral-700 group-hover:text-primary-600">{{ $category }}</span>
                            <svg class="w-4 h-4 text-neutral-400 group-hover:text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection