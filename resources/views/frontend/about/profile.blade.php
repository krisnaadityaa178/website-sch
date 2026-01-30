{{-- resources/views/frontend/about/profile.blade.php --}}

@extends('layouts.app')

@section('title', 'Profil Sekolah - Yayasan Perguruan Gajah Mada')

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
                        <span class="text-neutral-900 font-medium">Profil Sekolah</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</section>

{{-- Content --}}
<section class="section bg-white">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl font-heading font-semibold mb-8 text-neutral-900">
                {{ $profile->title ?? 'Profil Sekolah' }}
            </h1>

            @if($profile && $profile->image)
            <div class="mb-8">
                <img src="{{ Storage::url($profile->image) }}" 
                    alt="Profil Sekolah" 
                    class="w-full rounded-xl shadow-lg">
            </div>
            @endif

            @if($profile)
            <div class="prose prose-lg max-w-none">
                {!! $profile->content !!}
            </div>
            @else
            <div class="text-center py-12">
                <p class="text-neutral-500">Informasi profil sekolah belum tersedia</p>
            </div>
            @endif

            {{-- School Identity --}}
            @if($profile && $profile->meta_data)
            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($profile->meta_data as $key => $value)
                <div class="p-6 bg-neutral-50 rounded-lg">
                    <h3 class="font-semibold text-neutral-900 mb-2">{{ ucwords(str_replace('_', ' ', $key)) }}</h3>
                    <p class="text-neutral-600">{{ $value }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>

@endsection