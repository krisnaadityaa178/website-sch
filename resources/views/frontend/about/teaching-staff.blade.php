{{-- resources/views/frontend/about/teaching-staff.blade.php --}}

@extends('layouts.app')

@section('title', 'Staff Pengajar - Yayasan Perguruan Gajah Mada')

@section('content')

{{-- Hero Section --}}
<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">Staff Pengajar</h1>
        <p class="text-xm text-white/90">Tenaga pendidik profesional dan berpengalaman</p>
    </div>
</section>

{{-- Filter Section (Optional) --}}
<section class="bg-white py-6 border-b sticky top-[73px] z-40">
    <div class="container-custom">
        <div class="flex items-center justify-between">
            <p class="text-neutral-600">
                Menampilkan <span class="font-semibold">{{ $staff->count() }}</span> staff pengajar
            </p>
            {{-- Add filter dropdown if needed --}}
        </div>
    </div>
</section>

{{-- Staff Grid --}}
<section class="section bg-neutral-50">
    <div class="container-custom">
        @if($staff->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($staff as $member)
            <div class="card text-center group hover:shadow-xl transition-shadow">
                <div class="relative mb-6">
                    <div class="w-40 h-40 mx-auto">
                        <img src="{{ Storage::url($member->photo) }}" 
                             alt="{{ $member->name }}" 
                             class="w-full h-full rounded-full object-cover border-4 border-primary-100 group-hover:border-primary-300 transition-colors shadow-md">
                    </div>
                    @if($member->position == 'Kepala Sekolah')
                    <div class="absolute top-0 right-1/2 translate-x-1/2 -translate-y-2">
                        <span class="badge badge-primary px-3 py-1 text-xs font-semibold">
                            {{ $member->position }}
                        </span>
                    </div>
                    @endif
                </div>
                
                <h3 class="font-heading font-bold text-lg text-neutral-900 mb-1">
                    {{ $member->name }}
                </h3>
                
                @if($member->nip)
                <p class="text-xs text-neutral-500 mb-2">NIP: {{ $member->nip }}</p>
                @endif
                
                <p class="text-sm font-medium text-primary-600 mb-2">
                    {{ $member->position }}
                </p>
                
                @if($member->subject)
                <div class="inline-flex items-center gap-1 px-3 py-1 bg-secondary-50 text-secondary-700 rounded-full text-sm mb-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span>{{ $member->subject }}</span>
                </div>
                @endif
                
                @if($member->education)
                <div class="pt-4 border-t border-neutral-100">
                    <p class="text-xs text-neutral-600 font-medium mb-1">Pendidikan</p>
                    <p class="text-sm text-neutral-700">{{ Str::limit($member->education, 50) }}</p>
                </div>
                @endif
                
                @if($member->email || $member->phone)
                <div class="pt-4 border-t border-neutral-100 mt-4 space-y-2">
                    @if($member->email)
                    <a href="mailto:{{ $member->email }}" class="text-xs text-neutral-600 hover:text-primary-600 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="truncate">{{ $member->email }}</span>
                    </a>
                    @endif
                    
                    @if($member->phone)
                    <a href="tel:{{ $member->phone }}" class="text-xs text-neutral-600 hover:text-primary-600 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>{{ $member->phone }}</span>
                    </a>
                    @endif
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <p class="text-neutral-500 text-lg">Data staff pengajar belum tersedia</p>
        </div>
        @endif
    </div>
</section>

@endsection