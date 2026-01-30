{{-- resources/views/frontend/feedback/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Masukan & Saran - Yayasan Perguruan Gadjah Mada')

@section('content')

<section class="hero-gradient text-white py-16">
    <div class="container-custom">
        <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4">Masukan & Saran</h1>
        <p class="text-xm text-white/90">Kami mendengarkan suara Anda</p>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        <div class="max-w-3xl mx-auto">
            {{-- Success Message --}}
            @if(session('success'))
            <div class="mb-8 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p>{{ session('success') }}</p>
            </div>
            @endif

            {{-- Error Message --}}
            @if(session('error'))
            <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p>{{ session('error') }}</p>
            </div>
            @endif

            <div class="card">
                <div class="mb-8">
                    <h2 class="text-2xl font-heading font-bold mb-2">Sampaikan Pendapat Anda</h2>
                    <p class="text-neutral-600">Masukan dan saran Anda sangat berharga bagi kami untuk terus meningkatkan kualitas pendidikan.</p>
                </div>

                <form action="{{ route('feedback.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-neutral-700 mb-2">Nama Lengkap *</label>
                        <input type="text" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}"
                                class="input @error('name') border-red-500 @enderror" 
                                required>
                        @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="email" class="block text-sm font-medium text-neutral-700 mb-2">Email *</label>
                            <input type="email" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email') }}"
                                    class="input @error('email') border-red-500 @enderror" 
                                    required>
                            @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-neutral-700 mb-2">Telepon</label>
                            <input type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    value="{{ old('phone') }}"
                                    class="input @error('phone') border-red-500 @enderror">
                            @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-medium text-neutral-700 mb-2">Tipe Pesan *</label>
                        <select id="type" 
                                name="type" 
                                class="input @error('type') border-red-500 @enderror" 
                                required>
                            <option value="">Pilih Tipe</option>
                            <option value="feedback" {{ old('type') == 'feedback' ? 'selected' : '' }}>Feedback</option>
                            <option value="suggestion" {{ old('type') == 'suggestion' ? 'selected' : '' }}>Saran</option>
                            <option value="complaint" {{ old('type') == 'complaint' ? 'selected' : '' }}>Keluhan</option>
                        </select>
                        @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-neutral-700 mb-2">Pesan *</label>
                        <textarea id="message" 
                                    name="message" 
                                    rows="6" 
                                    class="textarea @error('message') border-red-500 @enderror" 
                                    required>{{ old('message') }}</textarea>
                        @error('message')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between pt-4">
                        <p class="text-sm text-neutral-600">* Wajib diisi</p>
                        <button type="submit" class="btn btn-primary">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
