{{-- resources/views/frontend/agenda/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Agenda - SMA Swasta Harapan Medan')

@section('content')

<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-2">Agenda</h1>
        <p class="text-xm text-white/90">Jadwal kegiatan dan acara sekolah</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        @if($agendas->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($agendas as $agenda)
            <div class="card card-hover flex gap-6">
                {{-- Date Badge --}}
                <div class="flex-shrink-0">
                    <div class="w-20 h-20 bg-primary-600 text-white rounded-xl flex flex-col items-center justify-center shadow-lg">
                        <span class="text-2xl font-bold">{{ $agenda->start_date->format('d') }}</span>
                        <span class="text-xs uppercase font-semibold">{{ $agenda->start_date->format('M') }}</span>
                    </div>
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-4 mb-3">
                        <h3 class="font-heading font-bold text-xl text-neutral-900 leading-tight">
                            {{ $agenda->title }}
                        </h3>
                        <span class="badge {{ $agenda->status == 'upcoming' ? 'badge-primary' : ($agenda->status == 'ongoing' ? 'badge-success' : 'badge-secondary') }} flex-shrink-0">
                            {{ $agenda->status == 'upcoming' ? 'Akan Datang' : ($agenda->status == 'ongoing' ? 'Berlangsung' : 'Selesai') }}
                        </span>
                    </div>

                    @if($agenda->description)
                    <p class="text-neutral-600 mb-4 line-clamp-2">
                        {{ $agenda->description }}
                    </p>
                    @endif

                    <div class="space-y-2 text-sm text-neutral-600">
                        @if($agenda->end_date && $agenda->end_date->ne($agenda->start_date))
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ $agenda->start_date->format('d M Y') }} - {{ $agenda->end_date->format('d M Y') }}</span>
                        </div>
                        @endif

                        @if($agenda->time)
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ $agenda->time }}</span>
                        </div>
                        @endif

                        @if($agenda->location)
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            <span>{{ $agenda->location }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $agendas->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-neutral-500 text-lg">Tidak ada agenda tersedia</p>
        </div>
        @endif
    </div>
</section>

@endsection