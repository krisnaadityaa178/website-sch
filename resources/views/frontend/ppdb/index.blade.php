{{-- resources/views/frontend/ppdb/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Pendaftaran Siswa Baru - Yayasan Perguruan Gajah Mada')

@section('content')

{{-- Hero Section --}}
<section class="hero-gradient text-white py-20">
    <div class="container-custom text-center">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl md:text-4xl font-heading font-semibold mb-4 animate-slide-up">
                Pendaftaran Siswa Baru
            </h1>
            <p class="text-xl md:text-xl font-semibold mb-6">
                Tahun Pelajaran 2026-2027
            </p>
            <!-- <div class="inline-flex items-center gap-2 px-6 py-3 bg-white/20 backdrop-blur-sm rounded-full text-white/90">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Pendaftaran Dibuka Sekarang!</span>
            </div> -->
        </div>
    </div>
</section>

{{-- CTA Buttons Section --}}
<section class="bg-white py-8 border-b sticky top-[73px] z-40 shadow-md">
    <div class="container-custom">
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20mendaftar%20sebagai%20siswa%20baru" 
                target="_blank"
                class="btn btn-primary w-full sm:w-auto inline-flex items-center justify-center gap-3">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                <span class="font-semibold">Daftar Sekarang</span>
            </a>
            <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20bertanya%20tentang%20pendaftaran%20siswa%20baru" 
                target="_blank"
                class="btn btn-outline w-full sm:w-auto inline-flex items-center justify-center gap-3">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                <span class="font-semibold">Tanya Pendaftaran</span>
            </a>
        </div>
    </div>
</section>

{{-- Main Content --}}
<section class="section bg-neutral-50">
    <div class="container-custom">
        <div class="max-w-5xl mx-auto">

            {{-- 1. PENGANTAR SPMB --}}
            <div class="card mb-8">
                <div class="flex items-start gap-4 mb-6">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-2xl font-heading font-bold text-neutral-900 mb-3">
                            Pengantar PMB
                        </h2>
                        <p class="text-neutral-700 leading-relaxed">
                            <strong>Penerimaan Siswa Baru (PMB)</strong> - Perguruan Gajah Mada membuka Pendaftaran Siswa Baru untuk jenjang <strong>TK, SD, SMP, dan SMA</strong>. Kami mengundang Bapak dan Ibu Orang Tua untuk mendaftarkan putra-putrinya dan bergabung bersama lingkungan pendidikan yang <strong>aman, peduli, dan berkualitas</strong>.
                        </p>
                    </div>
                </div>
            </div>

            {{-- 2. JENJANG YANG DIBUKA --}}
            <div class="card mb-8">
                <h2 class="text-2xl font-heading font-bold text-neutral-900 mb-6">
                    Jenjang Pendidikan yang Dibuka
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-6 bg-gradient-to-br from-primary-50 to-primary-100 rounded-xl border-2 border-primary-200 hover:shadow-md transition-shadow">
                        <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center mb-4 mx-auto">
                            <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-center font-bold text-neutral-900 mb-1">TK</h3>
                        <p class="text-center text-sm text-neutral-600">Taman Kanak-Kanak</p>
                    </div>

                    <div class="p-6 bg-gradient-to-br from-secondary-50 to-secondary-100 rounded-xl border-2 border-secondary-200 hover:shadow-md transition-shadow">
                        <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center mb-4 mx-auto">
                            <svg class="w-7 h-7 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <h3 class="text-center font-bold text-neutral-900 mb-1">SD</h3>
                        <p class="text-center text-sm text-neutral-600">Sekolah Dasar</p>
                    </div>

                    <div class="p-6 bg-gradient-to-br from-accent-yellow-50 to-accent-yellow-100 rounded-xl border-2 border-accent-yellow-200 hover:shadow-md transition-shadow">
                        <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center mb-4 mx-auto">
                            <svg class="w-7 h-7 text-accent-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <h3 class="text-center font-bold text-neutral-900 mb-1">SMP</h3>
                        <p class="text-center text-sm text-neutral-600">Sekolah Menengah Pertama</p>
                    </div>

                    <div class="p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl border-2 border-blue-200 hover:shadow-md transition-shadow">
                        <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center mb-4 mx-auto">
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                            </svg>
                        </div>
                        <h3 class="text-center font-bold text-neutral-900 mb-1">SMA</h3>
                        <p class="text-center text-sm text-neutral-600">Sekolah Menengah Atas</p>
                    </div>
                </div>
            </div>

            {{-- 3. ALUR PENDAFTARAN --}}
            <div class="card mb-8">
                <h2 class="text-2xl font-heading font-bold text-neutral-900 mb-6">
                    Alur Pendaftaran Siswa Baru
                </h2>
                <div class="space-y-4">
                    <div class="flex gap-4 items-start">
                        <div class="w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">
                            1
                        </div>
                        <div class="flex-1 pt-1">
                            <p class="text-neutral-700">Orang tua mengisi <strong>formulir pendaftaran</strong> (online atau datang ke sekolah)</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div class="w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">
                            2
                        </div>
                        <div class="flex-1 pt-1">
                            <p class="text-neutral-700">Petugas sekolah <strong>menghubungi orang tua</strong> untuk konfirmasi data</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div class="w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">
                            3
                        </div>
                        <div class="flex-1 pt-1">
                            <p class="text-neutral-700">Orang tua <strong>melengkapi berkas persyaratan</strong></p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div class="w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">
                            4
                        </div>
                        <div class="flex-1 pt-1">
                            <p class="text-neutral-700">Mengikuti tahapan <strong>seleksi atau observasi</strong> (sesuai jenjang)</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div class="w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">
                            5
                        </div>
                        <div class="flex-1 pt-1">
                            <p class="text-neutral-700"><strong>Pengumuman hasil penerimaan</strong> siswa</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div class="w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">
                            6
                        </div>
                        <div class="flex-1 pt-1">
                            <p class="text-neutral-700">Melakukan <strong>daftar ulang</strong></p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. PERSYARATAN PENDAFTARAN --}}
            <div class="card mb-8">
                <h2 class="text-2xl font-heading font-bold text-neutral-900 mb-6">
                    Persyaratan Pendaftaran
                </h2>
                <div class="bg-neutral-50 rounded-lg p-6 mb-4">
                    <h3 class="font-semibold text-neutral-900 mb-4">Persyaratan Umum:</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-secondary-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-neutral-700">Fotokopi Akta Kelahiran</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-secondary-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-neutral-700">Fotokopi Kartu Keluarga</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-secondary-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-neutral-700">Fotokopi KTP orang tua</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-secondary-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-neutral-700">Pas foto siswa</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-secondary-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-neutral-700">Rapor (untuk jenjang SD/SMP/SMA, jika ada)</span>
                        </li>
                    </ul>
                </div>
                <div class="flex items-start gap-2 text-sm text-neutral-600 bg-blue-50 p-4 rounded-lg">
                    <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p><strong>Keterangan:</strong> Persyaratan dapat disesuaikan dengan ketentuan sekolah.</p>
                </div>
            </div>

            {{-- Continue to next part... --}}

            {{-- 5. BIAYA PENDIDIKAN --}}
            <div class="card mb-8">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-12 h-12 bg-accent-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-accent-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-2xl font-heading font-bold text-neutral-900 mb-3">
                            Informasi Biaya Pendidikan
                        </h2>
                        <p class="text-neutral-700 leading-relaxed mb-4">
                            Informasi biaya pendidikan akan dijelaskan secara <strong>terbuka dan rinci</strong> oleh pihak sekolah. 
                        </p>
                        <p class="text-neutral-700 leading-relaxed">
                            Orang tua dapat menghubungi admin SPMB atau datang langsung ke sekolah untuk mendapatkan penjelasan lengkap mengenai struktur biaya dan skema pembayaran.
                        </p>
                    </div>
                </div>
            </div>

            {{-- 6. JADWAL PENDAFTARAN --}}
            <div class="card mb-8 bg-gradient-to-br from-primary-50 to-secondary-50 border-2 border-primary-200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-2xl font-heading font-bold text-neutral-900 mb-3">
                            Jadwal Pendaftaran
                        </h2>
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <p class="text-neutral-700 leading-relaxed">
                                Pendaftaran dibuka mulai tanggal <strong class="text-primary-600">[Tanggal Mulai]</strong> hingga <strong class="text-primary-600">[Tanggal Selesai]</strong> atau <strong>sampai kuota terpenuhi</strong>.
                            </p>
                        </div>
                        <div class="mt-3 flex items-center gap-2 text-sm text-accent-red-600 font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>Segera daftar! Kuota terbatas!</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 7. HUBUNGI KAMI --}}
            <div class="card">
                <h2 class="text-2xl font-heading font-bold text-neutral-900 mb-6">
                    Hubungi Kami
                </h2>
                <p class="text-neutral-700 mb-6">
                    Untuk informasi lebih lanjut mengenai pendaftaran siswa baru, Bapak dan Ibu dapat menghubungi kami melalui:
                </p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    {{-- WhatsApp --}}
                    <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20bertanya%20tentang%20PPDB" 
                        target="_blank"
                        class="flex items-center gap-4 p-4 bg-green-50 hover:bg-green-100 border-2 border-green-200 rounded-xl transition-all group">
                        <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-neutral-600 mb-1">WhatsApp Admin SPMB</p>
                            <p class="font-bold text-neutral-900">0812-3456-7890</p>
                        </div>
                    </a>

                    {{-- Phone --}}
                    <a href="tel:061-4554242" 
                        class="flex items-center gap-4 p-4 bg-blue-50 hover:bg-blue-100 border-2 border-blue-200 rounded-xl transition-all group">
                        <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-neutral-600 mb-1">Telepon Sekolah</p>
                            <p class="font-bold text-neutral-900">061-4554242</p>
                        </div>
                    </a>

                    {{-- Visit School --}}
                    <div class="flex items-center gap-4 p-4 bg-amber-50 border-2 border-amber-200 rounded-xl">
                        <div class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-neutral-600 mb-1">Kunjungi Sekolah</p>
                            <p class="font-bold text-neutral-900 text-sm">Senin - Jumat</p>
                            <p class="text-xs text-neutral-600">08:00 - 15:00 WIB</p>
                        </div>
                    </div>
                </div>

                {{-- CTA Buttons Bottom --}}
                <div class="pt-6 border-t border-neutral-200">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20mendaftar%20sebagai%20siswa%20baru%20tahun%20ajaran%202026-2027" 
                            target="_blank"
                            class="btn btn-primary flex-1 inline-flex items-center justify-center gap-3">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                            <span class="font-bold">Daftar Sekarang via WhatsApp</span>
                        </a>
                        <a href="{{ route('contact.index') }}" 
                            class="btn btn-outline flex-1 inline-flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="font-semibold">Lihat Lokasi Sekolah</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Floating WhatsApp Button --}}
<a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20bertanya%20tentang%20pendaftaran%20siswa%20baru" 
    target="_blank"
    class="fixed bottom-6 right-6 w-16 h-16 bg-green-500 hover:bg-green-600 text-white rounded-full shadow-2xl flex items-center justify-center z-50 animate-bounce hover:animate-none transition-all group">
    <svg class="w-9 h-9" fill="currentColor" viewBox="0 0 24 24">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
    </svg>
    <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full animate-ping"></span>
</a>

@endsection