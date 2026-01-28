{{-- resources/views/frontend/home.blade.php --}}

@extends('layouts.app')

@section('title', 'Beranda - Yayasan Perguruan Gadjah Mada')

@section('content')

{{-- Hero Slider Section --}}
<section class="relative overflow-hidden">
    @if($sliders->count() > 0)
    <div 
        class="hero-slider relative"
        x-data="slider()"
        x-init="start()"
        @mouseenter="stop()"
        @mouseleave="start()"
        >
        <div class="relative h-[500px] md:h-[600px] lg:h-[700px]">
            @foreach($sliders as $index => $slider)
            <div
                    x-show="currentSlide === {{ $index }}"
                    x-transition:enter="transition transform ease-in-out duration-700"
                    x-transition:enter-start="translate-x-full"
                    x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition transform ease-in-out duration-700 absolute"
                    x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="-translate-x-full"
                    x-cloak
                    class="absolute inset-0"
                >

                <img src="{{ Storage::url($slider->image) }}" 
                    alt="{{ $slider->title }}" 
                    class="w-full h-full object-cover">
                <div class="overlay"></div>
                <div class="absolute inset-0 flex items-center z-20">
                    <div class="container-custom">
                        <div 
                            class="max-w-3xl text-white transition-all duration-700"
                            :class="currentSlide === {{ $index }} 
                                ? 'opacity-100 translate-y-0' 
                                : 'opacity-0 translate-y-8'"
                        >

                            <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading font-semibold mb-4">
                                {{ $slider->title }}
                            </h1>
                            @if($slider->description)
                            <p class="text-lg md:text-xl mb-8 text-neutral-100">
                                {{ $slider->description }}
                            </p>
                            @endif
                            @if($slider->button_text && $slider->button_link)
                            <a href="{{ $slider->button_link }}" class="btn btn-accent">
                                {{ $slider->button_text }}
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Navigation Dots --}}
        @if($sliders->count() > 1)
        <div class="absolute bottom-8 left-0 right-0 z-30">
            <div class="flex justify-center gap-3">
                @foreach($sliders as $index => $slider)
                <button @click="currentSlide = {{ $index }}" 
                        class="w-3 h-3 rounded-full transition-all duration-300"
                        :class="currentSlide === {{ $index }} ? 'bg-white w-8' : 'bg-white/50'">
                </button>
                @endforeach
            </div>
        </div>

        {{-- Arrow Navigation --}}
        <button @click="prevSlide()" 
                class="absolute left-4 top-1/2 -translate-y-1/2 z-30 w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-full flex items-center justify-center text-white transition-all">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button @click="nextSlide()" 
                class="absolute right-4 top-1/2 -translate-y-1/2 z-30 w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-full flex items-center justify-center text-white transition-all">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        @endif
    </div>
    @else
    <div class="hero-gradient h-[500px] md:h-[600px] flex items-center">
        <div class="container-custom text-white text-center">
            <h1 class="text-4xl md:text-6xl font-heading font-bold mb-4">NAMA SEKOLAH</h1>
            <p class="text-xl md:text-2xl">Contoh Motto Sekolah</p>
        </div>
    </div>
    @endif
</section>

{{-- Statistics Section --}}
<section class="section hero-gradient text-white">
    <div class="container-custom">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 mx-auto mb-4 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-semibold mb-2">{{ $stats['students'] }}</h3>
                <p class="text-lg text-white/90">Siswa</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 mx-auto mb-4 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-semibold mb-2">{{ $stats['teachers'] }}</h3>
                <p class="text-lg text-white/90">Tenaga Pengajar</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 mx-auto mb-4 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-semibold mb-2">{{ $stats['achievements'] }}</h3>
                <p class="text-lg text-white/90">Prestasi</p>
            </div>
        </div>
    </div>
</section>

{{-- Principal Welcome Message --}}
@if($headmaster)
<section class="section bg-white">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-8">
                <h2 class="section-title font-semibold">Sambutan Kepala Sekolah</h2>
                <div class="w-20 h-1 bg-primary-600 mx-auto mt-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
                {{-- Photo --}}
                <div class="md:col-span-1 text-center">
                    <div class="relative inline-block">
                        <div class="w-48 h-48 mx-auto rounded-full overflow-hidden border-4 border-primary-100 shadow-lg">
                            <img src="{{ Storage::url($headmaster->photo) }}" 
                                 alt="{{ $headmaster->name }}" 
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 bg-primary-600 text-white px-6 py-2 rounded-full text-sm font-semibold whitespace-nowrap">
                            {{ $headmaster->position }}
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mt-8">{{ $headmaster->name }}</h3>
                    @if($headmaster->education)
                    <p class="text-sm text-neutral-600">{{ $headmaster->education }}</p>
                    @endif
                </div>

                {{-- Welcome Message --}}
                <div class="md:col-span-2">
                    <div class="relative">
                        <svg class="absolute -top-4 -left-4 w-12 h-12 text-primary-100" fill="currentColor" viewBox="0 0 32 32">
                            <path d="M10 8c-3.3 0-6 2.7-6 6s2.7 6 6 6c1.4 0 2.6-.5 3.6-1.2L11 24h4l3.6-7.2C19.6 17.5 20.6 18 22 18c3.3 0 6-2.7 6-6s-2.7-6-6-6-6 2.7-6 6c0 .8.2 1.6.4 2.3L14 18l-2.4-5.7c.3-.7.4-1.5.4-2.3 0-3.3-2.7-6-6-6z"/>
                        </svg>
                        
                        <div class="prose prose-lg max-w-none text-neutral-700 leading-relaxed">
                            <p class="mb-4">
                                Assalamu'alaikum Warahmatullahi Wabarakatuh,
                            </p>
                            <p class="mb-4">
                                Puji syukur kehadirat Allah SWT atas segala rahmat dan karunia-Nya. Selamat datang di website resmi Yayasan Perguruan Gadjah Mada.
                            </p>
                            <p class="mb-4">
                                Kami berkomitmen untuk memberikan pendidikan berkualitas yang tidak hanya fokus pada akademik, tetapi juga pembentukan karakter dan pengembangan potensi setiap siswa. Dengan dukungan tenaga pendidik profesional dan fasilitas yang memadai, kami berupaya menciptakan lingkungan belajar yang kondusif dan inspiratif.
                            </p>
                            <p class="mb-4">
                                Semoga melalui website ini, Anda dapat mengenal lebih dekat visi, misi, dan program-program unggulan kami.
                            </p>
                            <p class="font-semibold">
                                Wassalamu'alaikum Warahmatullahi Wabarakatuh
                            </p>
                        </div>

                        <svg class="absolute -bottom-4 -right-4 w-12 h-12 text-primary-100 rotate-180" fill="currentColor" viewBox="0 0 32 32">
                            <path d="M10 8c-3.3 0-6 2.7-6 6s2.7 6 6 6c1.4 0 2.6-.5 3.6-1.2L11 24h4l3.6-7.2C19.6 17.5 20.6 18 22 18c3.3 0 6-2.7 6-6s-2.7-6-6-6-6 2.7-6 6c0 .8.2 1.6.4 2.3L14 18l-2.4-5.7c.3-.7.4-1.5.4-2.3 0-3.3-2.7-6-6-6z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Latest News/Information --}}
<section class="section bg-neutral-50">
    <div class="container-custom">
        <div class="flex items-center justify-between mb-12">
            <div>
                <h2 class="section-title font-semibold">Berita & Informasi</h2>
                <p class="section-subtitle">Informasi terkini seputar kegiatan sekolah</p>
            </div>
            <a href="{{ route('information.index') }}" class="btn btn-outline hidden md:inline-flex">
                Lihat Semua
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($latestNews as $news)
            <article class="card card-hover group">
                @if($news->featured_image)
                <div class="relative overflow-hidden rounded-lg mb-4">
                    <img src="{{ Storage::url($news->featured_image) }}" 
                        alt="{{ $news->title }}" 
                        class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300">
                    <div class="absolute top-4 left-4">
                        <span class="badge badge-primary">{{ $news->category }}</span>
                    </div>
                </div>
                @endif
                <div class="flex items-center gap-4 text-sm text-neutral-500 mb-3">
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $news->published_at->format('d M Y') }}
                    </span>
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        {{ $news->views }}
                    </span>
                </div>
                <h3 class="text-xl font-heading font-bold mb-2 group-hover:text-primary-600 transition-colors">
                    <a href="{{ route('information.show', $news->slug) }}">{{ $news->title }}</a>
                </h3>
                <p class="text-neutral-600 mb-4">{{ Str::limit($news->excerpt, 100) }}</p>
                <a href="{{ route('information.show', $news->slug) }}" class="text-primary-600 font-medium inline-flex items-center gap-2 hover:gap-3 transition-all">
                    Baca Selengkapnya
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </article>
            @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-neutral-500">Belum ada informasi tersedia</p>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-8 md:hidden">
            <a href="{{ route('information.index') }}" class="btn btn-outline">Lihat Semua Informasi</a>
        </div>
    </div>
</section>

{{-- Upcoming Agendas --}}
<section class="section bg-white">
    <div class="container-custom">
        <div class="flex items-center justify-between mb-12">
            <div>
                <h2 class="section-title font-semibold">Agenda Mendatang</h2>
                <p class="section-subtitle">Jadwal kegiatan sekolah</p>
            </div>
            <a href="{{ route('agenda.index') }}" class="btn btn-outline hidden md:inline-flex">
                Lihat Semua
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($upcomingAgendas as $agenda)
            <div class="flex gap-6 p-6 bg-neutral-50 rounded-xl hover:shadow-md transition-shadow">
                <div class="flex-shrink-0">
                    <div class="w-16 h-16 bg-primary-600 text-white rounded-lg flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold">{{ $agenda->start_date->format('d') }}</span>
                        <span class="text-xs uppercase">{{ $agenda->start_date->format('M') }}</span>
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="font-heading font-bold text-lg mb-2">{{ $agenda->title }}</h3>
                    <div class="space-y-1 text-sm text-neutral-600">
                        @if($agenda->time)
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $agenda->time }}
                        </p>
                        @endif
                        @if($agenda->location)
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $agenda->location }}
                        </p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-2 text-center py-12 bg-neutral-50 rounded-xl">
                <p class="text-neutral-500">Tidak ada agenda mendatang</p>
            </div>
            @endforelse
        </div>

        @if($upcomingAgendas->count() > 0)
        <div class="text-center mt-8 md:hidden">
            <a href="{{ route('agenda.index') }}" class="btn btn-outline">Lihat Semua Agenda</a>
        </div>
        @endif
    </div>
</section>

{{-- Staff Highlights --}}
<section class="section bg-neutral-50">
    <div class="container-custom">
        <div class="text-center mb-12">
            <h2 class="section-title font-semibold">Staff Pengajar</h2>
            <p class="section-subtitle">Tenaga pendidik berpengalaman dan berkualitas</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            @forelse($teachingStaff as $staff)
            <div class="text-center group">
                <div class="relative mb-4">
                    <img src="{{ Storage::url($staff->photo) }}" 
                        alt="{{ $staff->name }}" 
                        class="w-32 h-32 mx-auto rounded-full object-cover border-4 border-white shadow-md group-hover:shadow-lg transition-shadow">
                </div>
                <h3 class="font-semibold text-neutral-900 mb-1">{{ $staff->name }}</h3>
                <p class="text-sm text-neutral-600">{{ $staff->position }}</p>
                @if($staff->subject)
                <p class="text-xs text-primary-600 mt-1">{{ $staff->subject }}</p>
                @endif
            </div>
            @empty
            <div class="col-span-6 text-center py-8">
                <p class="text-neutral-500">Data staff belum tersedia</p>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('about.teaching-staff') }}" class="btn btn-primary">
                Lihat Semua Staff
            </a>
        </div>
    </div>
</section>

{{-- Facilities Showcase --}}
<section class="section bg-white">
    <div class="container-custom">
        <div class="text-center mb-12">
            <h2 class="section-title font-semibold">Fasilitas Sekolah</h2>
            <p class="section-subtitle">Sarana dan prasarana yang lengkap dan modern</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($facilities as $facility)
            <div class="card card-hover text-center">
                @if($facility->image)
                <div class="relative overflow-hidden rounded-lg mb-4">
                    <img src="{{ Storage::url($facility->image) }}" 
                        alt="{{ $facility->name }}" 
                        class="w-full h-48 object-cover hover:scale-110 transition-transform duration-300">
                </div>
                @endif
                <div class="w-16 h-16 mx-auto mb-4 bg-primary-100 rounded-full flex items-center justify-center text-primary-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="font-heading font-bold text-lg mb-2">{{ $facility->name }}</h3>
                <p class="text-neutral-600">{{ Str::limit($facility->description, 100) }}</p>
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-neutral-500">Data fasilitas belum tersedia</p>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('about.facilities') }}" class="btn btn-outline">Lihat Semua Fasilitas</a>
        </div>
    </div>
</section>

{{-- Extracurriculars Preview --}}
<section class="section bg-neutral-50">
    <div class="container-custom">
        <div class="text-center mb-12">
            <h2 class="section-title font-semibold">Ekstrakurikuler</h2>
            <p class="section-subtitle">Berbagai kegiatan untuk mengembangkan bakat dan minat siswa</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($extracurriculars as $ekskul)
            <div class="card card-hover">
                @if($ekskul->image)
                <div class="relative overflow-hidden rounded-lg mb-4">
                    <img src="{{ Storage::url($ekskul->image) }}" 
                        alt="{{ $ekskul->name }}" 
                        class="w-full h-48 object-cover hover:scale-110 transition-transform duration-300">
                </div>
                @endif
                <h3 class="font-heading font-bold text-xl mb-3">{{ $ekskul->name }}</h3>
                <p class="text-neutral-600 mb-4">{{ Str::limit(strip_tags($ekskul->description), 120) }}</p>
                @if($ekskul->coach)
                <div class="flex items-center gap-2 text-sm text-neutral-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Pembina: {{ $ekskul->coach }}</span>
                </div>
                @endif
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-neutral-500">Data ekstrakurikuler belum tersedia</p>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('extracurricular.index') }}" class="btn btn-primary">Lihat Semua Ekstrakurikuler</a>
        </div>
    </div>
</section>

{{-- Gallery Preview --}}
<section class="section bg-white">
    <div class="container-custom">
        <div class="text-center mb-12">
            <h2 class="section-title font-semibold">Galeri Kegiatan</h2>
            <p class="section-subtitle">Dokumentasi kegiatan dan momen penting sekolah</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse($latestGalleries as $gallery)
            <div class="relative group overflow-hidden rounded-lg aspect-square cursor-pointer">
                <img src="{{ Storage::url($gallery->image) }}" 
                    alt="{{ $gallery->title }}" 
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                    <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                        <h3 class="font-semibold mb-1">{{ $gallery->title }}</h3>
                        @if($gallery->event_date)
                        <p class="text-sm text-white/80">{{ $gallery->event_date->format('d M Y') }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-4 text-center py-12">
                <p class="text-neutral-500">Galeri foto belum tersedia</p>
            </div>
            @endforelse
        </div>

        @if($latestGalleries->count() > 0)
        <div class="text-center mt-8">
            <a href="{{ route('gallery.index') }}" class="btn btn-outline">Lihat Semua Galeri</a>
        </div>
        @endif
    </div>
</section>

{{-- Testimonials / Featured Feedback --}}
@if($testimonials->count() > 0)
<section class="section bg-neutral-50">
    <div class="container-custom">
        <div class="text-center mb-12">
            <h2 class="section-title font-semibold">Testimoni</h2>
            <p class="section-subtitle">Apa kata mereka tentang kami</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($testimonials as $testimonial)
            <div class="card bg-white relative">
                {{-- Quote Icon --}}
                <div class="absolute top-6 right-6 opacity-10">
                    <svg class="w-16 h-16 text-primary-600" fill="currentColor" viewBox="0 0 32 32">
                        <path d="M10 8c-3.3 0-6 2.7-6 6s2.7 6 6 6c1.4 0 2.6-.5 3.6-1.2L11 24h4l3.6-7.2C19.6 17.5 20.6 18 22 18c3.3 0 6-2.7 6-6s-2.7-6-6-6-6 2.7-6 6c0 .8.2 1.6.4 2.3L14 18l-2.4-5.7c.3-.7.4-1.5.4-2.3 0-3.3-2.7-6-6-6z"/>
                    </svg>
                </div>

                {{-- Feedback Type Badge --}}
                <div class="mb-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                        {{ $testimonial->type === 'Pujian' ? 'bg-green-100 text-green-800' : 
                           ($testimonial->type === 'Saran' ? 'bg-blue-100 text-blue-800' : 'bg-neutral-100 text-neutral-800') }}">
                        {{ $testimonial->type }}
                    </span>
                </div>

                {{-- Message --}}
                <div class="mb-6">
                    <p class="text-neutral-700 leading-relaxed italic">
                        "{{ Str::limit($testimonial->message, 200) }}"
                    </p>
                </div>

                {{-- Author Info --}}
                <div class="flex items-center gap-3 pt-4 border-t border-neutral-100">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center text-primary-600 font-bold text-lg">
                        {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="font-semibold text-neutral-900">{{ $testimonial->name }}</h4>
                        <p class="text-sm text-neutral-500">{{ $testimonial->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                {{-- Admin Response (if any) --}}
                @if($testimonial->admin_response)
                <div class="mt-4 p-4 bg-primary-50 rounded-lg border-l-4 border-primary-600">
                    <p class="text-sm text-neutral-700">
                        <span class="font-semibold text-primary-600">Respons Admin:</span><br>
                        {{ Str::limit($testimonial->admin_response, 150) }}
                    </p>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('feedback.index') }}" class="btn btn-primary">
                Kirim Testimoni Anda
            </a>
        </div>
    </div>
</section>
@endif

{{-- CTA Section --}}
<section class="section hero-gradient text-white">
    <div class="container-custom text-center">
        <h2 class="text-3xl md:text-4xl font-heading font-semibold mb-4">
            Bergabunglah Bersama Kami
        </h2>
        <p class="text-medium mb-8 text-white/90 max-w-2xl mx-auto">
            Wujudkan mimpi dan raih prestasi terbaik di Yayasan Perguruan Gadjah Mada
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('information.category', 'PMB') }}" class="btn btn-accent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Informasi PPDB
            </a>
            <a href="{{ route('contact.index') }}" class="btn bg-white text-primary-600 hover:bg-neutral-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
function slider() {
    return {
        currentSlide: 0,
        totalSlides: {{ count($sliders) }},
        interval: null,

        start() {
            // pastikan hanya satu interval
            this.stop()

            this.interval = setInterval(() => {
                this.next()
            }, 3000)
        },

        stop() {
            if (this.interval) {
                clearInterval(this.interval)
                this.interval = null
            }
        },

        next() {
            this.currentSlide = (this.currentSlide + 1) % this.totalSlides
        },

        prev() {
            this.currentSlide =
                (this.currentSlide - 1 + this.totalSlides) % this.totalSlides
        },
    }
}
</script>
@endpush


@endsection