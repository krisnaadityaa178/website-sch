{{-- resources/views/frontend/about/educational-staff.blade.php --}}
{{-- Same structure as teaching-staff, just change the title and description --}}

@extends('layouts.app')

@section('title', 'Staff Tenaga Pendidikan - SMA Swasta Harapan Medan')

@section('content')

<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">Staff Tenaga Pendidikan</h1>
        <p class="text-xm text-white/90">Tim pendukung operasional sekolah</p>
    </div>
</section>

<section class="bg-white py-6 border-b sticky top-[73px] z-40">
    <div class="container-custom">
        <p class="text-neutral-600">
            Menampilkan <span class="font-semibold">{{ $staff->count() }}</span> staff tenaga pendidikan
        </p>
    </div>
</section>

<section class="section bg-neutral-50">
    <div class="container-custom">
        @if($staff->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($staff as $member)
            <div class="card text-center group hover:shadow-xl transition-shadow">
                <div class="w-40 h-40 mx-auto mb-6">
                    <img src="{{ Storage::url($member->photo) }}" 
                         alt="{{ $member->name }}" 
                         class="w-full h-full rounded-full object-cover border-4 border-secondary-100 group-hover:border-secondary-300 transition-colors shadow-md">
                </div>
                
                <h3 class="font-heading font-bold text-lg text-neutral-900 mb-1">
                    {{ $member->name }}
                </h3>
                
                @if($member->nip)
                <p class="text-xs text-neutral-500 mb-2">NIP: {{ $member->nip }}</p>
                @endif
                
                <p class="text-sm font-medium text-secondary-600 mb-4">
                    {{ $member->position }}
                </p>
                
                @if($member->education)
                <div class="pt-4 border-t border-neutral-100">
                    <p class="text-xs text-neutral-600 font-medium mb-1">Pendidikan</p>
                    <p class="text-sm text-neutral-700">{{ Str::limit($member->education, 50) }}</p>
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16">
            <p class="text-neutral-500 text-lg">Data staff tenaga pendidikan belum tersedia</p>
        </div>
        @endif
    </div>
</section>

@endsection