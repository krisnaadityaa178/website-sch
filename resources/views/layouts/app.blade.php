<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Yayasan Perguruan Gajah Mada')</title>
    <meta name="description" content="Yayasan Perguruan Gajah Mada - Lembaga Pendidikan Berkualitas">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo-sekolah.png') }}">
        
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-neutral-50">
    <!-- Top Header -->
    <div class="bg-white border-b border-neutral-200 py-2 hidden md:block">
        <div class="container-custom">
            <div class="flex justify-between items-center text-sm">
                <!-- Contact Info -->
                <div class="flex items-center gap-6 text-neutral-600">
                    <a href="tel:{{ $contact->phone ?? '061-4554242' }}" class="flex items-center gap-2 hover:text-primary-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>{{ $contact->phone ?? '061-4554242' }}</span>
                    </a>
                    <a href="mailto:{{ $contact->email ?? 'smaharasal@gmail.com' }}" class="flex items-center gap-2 hover:text-primary-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $contact->email ?? 'sma@gmail.com' }}</span>
                    </a>
                </div>
                
                <!-- Social Media -->
                <div class="flex items-center gap-4">
                    @if(isset($contact->social_media['whatsapp']))
                    <a href="https://wa.me/{{ $contact->social_media['whatsapp'] }}" target="_blank" class="text-neutral-600 hover:text-secondary-600 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    </a>
                    @endif
                    
                    @if(isset($contact->social_media['facebook']))
                    <a href="{{ $contact->social_media['facebook'] }}" target="_blank" class="text-neutral-600 hover:text-blue-600 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    @endif
                    
                    @if(isset($contact->social_media['twitter']))
                    <a href="{{ $contact->social_media['twitter'] }}" target="_blank" class="text-neutral-600 hover:text-blue-400 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                    @endif
                    
                    @if(isset($contact->social_media['instagram']))
                    <a href="{{ $contact->social_media['instagram'] }}" target="_blank" class="text-neutral-600 hover:text-pink-600 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/></svg>
                    </a>
                    @endif
                    
                    @if(isset($contact->social_media['youtube']))
                    <a href="{{ $contact->social_media['youtube'] }}" target="_blank" class="text-neutral-600 hover:text-red-600 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                    @endif
                    
                    @if(isset($contact->social_media['tiktok']))
                    <a href="{{ $contact->social_media['tiktok'] }}" target="_blank" class="text-neutral-600 hover:text-neutral-900 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav id="navbar" class="bg-white shadow-md sticky top-0 z-50 transition-all duration-300">
        <div class="container-custom">
            <div class="flex items-center justify-between py-4 gap-8">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 flex-shrink-0">
                    <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" class="h-12 w-auto">
                    <div class="hidden lg:block">
                        <h1 class="text-xl font-heading font-semibold text-neutral-900">Yayasan Perguruan</h1>
                        <p class="text-xl text-neutral-900 font-semibold">Gadjah Mada</p>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center gap-1 flex-1 justify-end">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'nav-link-active' : '' }} text-sm">
                        Beranda
                    </a>
                    
                    <!-- Profil Kami Dropdown -->
                    <div class="relative group">
                        <button class="nav-link flex items-center gap-1 {{ request()->routeIs('about.*') ? 'nav-link-active' : '' }} text-sm">
                            Profil
                            <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 -translate-y-2">
                            <div class="py-2">
                                <a href="{{ route('about.profile') }}" class="dropdown-item">Profil Sekolah</a>
                                <a href="{{ route('about.vision-mission') }}" class="dropdown-item">Pendahuluan Sekolah</a>
                                <a href="{{ route('about.advantages') }}" class="dropdown-item">Kelebihan Sekolah</a>
                                <a href="{{ route('about.structure') }}" class="dropdown-item">Struktur Organisasi</a>
                                <a href="{{ route('about.facilities') }}" class="dropdown-item">Fasilitas</a>
                                <a href="{{ route('about.teaching-staff') }}" class="dropdown-item">Staff Pengajar</a>
                                <a href="{{ route('about.educational-staff') }}" class="dropdown-item">Staff Tenaga Pendidikan</a>
                            </div>
                        </div>
                    </div>

                    <!-- Jenjang Pendidikan Dropdown (BARU) -->
                    <div class="relative group">
                        <button class="nav-link flex items-center gap-1 {{ request()->routeIs('education.*') ? 'nav-link-active' : '' }} text-sm">
                            Pendidikan
                            <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 -translate-y-2">
                            <div class="py-2">
                                <a href="{{ route('education.tk') }}" class="dropdown-item">Taman Kanak-Kanak (TK)</a>
                                <a href="{{ route('education.sd') }}" class="dropdown-item">Sekolah Dasar (SD)</a>
                                <a href="{{ route('education.smp') }}" class="dropdown-item">Sekolah Menengah Pertama (SMP)</a>
                                <a href="{{ route('education.sma') }}" class="dropdown-item">Sekolah Menengah Atas (SMA)</a>
                            </div>
                        </div>
                    </div>

                    <!-- Prestasi Dropdown (BARU) -->
                    <div class="relative group">
                        <button class="nav-link flex items-center gap-1 {{ request()->routeIs('achievement.*') ? 'nav-link-active' : '' }} text-sm">
                            Prestasi
                            <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-56 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 -translate-y-2">
                            <div class="py-2">
                                <a href="{{ route('achievement.index') }}" class="dropdown-item">Semua Prestasi</a>
                                <a href="{{ route('achievement.akademik') }}" class="dropdown-item">Prestasi Akademik</a>
                                <a href="{{ route('achievement.non-akademik') }}" class="dropdown-item">Prestasi Non-Akademik</a>
                                <a href="{{ route('achievement.lainnya') }}" class="dropdown-item">Prestasi Lainnya</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('program.index') }}" class="nav-link {{ request()->routeIs('program.*') ? 'nav-link-active' : '' }} text-sm">
                        Kegiatan
                    </a>
                    <a href="{{ route('information.index') }}" class="nav-link {{ request()->routeIs('information.*') ? 'nav-link-active' : '' }} text-sm">
                        Informasi
                    </a>
                    <a href="{{ route('feedback.index') }}" class="nav-link {{ request()->routeIs('feedback.*') ? 'nav-link-active' : '' }} text-sm">
                        Saran
                    </a>
                    <a href="{{ route('contact.index') }}" class="nav-link {{ request()->routeIs('contact.*') ? 'nav-link-active' : '' }} text-sm">
                        Kontak
                    </a>
                    
                    <a href="{{ route('ppdb') }}" class=" nav-link {{ request()->routeIs('ppdb.*') ? 'nav-link-active' : '' }} btn btn-primary ml-4 text-sm text-white">
                        PPDB
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="lg:hidden p-2 rounded-lg hover:bg-neutral-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu" class="lg:hidden hidden border-t border-neutral-200">
            <div class="py-4 space-y-2 container-custom">
                <a href="{{ route('home') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Beranda</a>
                
                <!-- Mobile Dropdown -->
                <div>
                    <button class="w-full text-left px-4 py-2 rounded-lg hover:bg-neutral-100 flex items-center justify-between" onclick="toggleMobileDropdown()">
                        Profil Kami
                        <svg class="w-4 h-4 transition-transform" id="mobile-dropdown-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="mobile-dropdown" class="hidden pl-4 mt-2 space-y-2">
                        <a href="{{ route('about.profile') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Profil</a>
                        <a href="{{ route('about.vision-mission') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Pendahuluan Sekolah</a>                        <a href="{{ route('about.structure') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Struktur Organisasi</a>
                        <a href="{{ route('about.advantages') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Kelebihan Sekolah</a>
                        <a href="{{ route('about.facilities') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Fasilitas</a>
                        <a href="{{ route('about.teaching-staff') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Staff Pengajar</a>
                        <a href="{{ route('about.educational-staff') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Staff Tenaga Pendidikan</a>
                    </div>
                </div>
                
                <a href="{{ route('education.index') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Jenjang Pendidikan</a>
                <a href="{{ route('achievement.index') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Prestasi</a>
                <a href="{{ route('program.index') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Kegiatan</a>
                <a href="{{ route('information.index') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Informasi</a>
                <a href="{{ route('feedback.index') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Masukan & Saran</a>
                <a href="{{ route('contact.index') }}" class="block px-4 py-2 rounded-lg hover:bg-neutral-100">Kontak</a>
                <a href="#" class="block px-4 py-2 bg-primary-600 text-white rounded-lg text-center">PPDB</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer will be in next artifact -->
    @include('layouts.footer')

    <!-- Scroll Behavior & Mobile Menu Script -->
    <script>
        // Smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';

        // Navbar scroll effect
        let lastScroll = 0;
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll <= 0) {
                navbar.classList.remove('shadow-lg');
                navbar.classList.add('shadow-md');
            } else {
                navbar.classList.remove('shadow-md');
                navbar.classList.add('shadow-lg');
            }
            
            lastScroll = currentScroll;
        });

        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Mobile dropdown toggle
        function toggleMobileDropdown() {
            const dropdown = document.getElementById('mobile-dropdown');
            const icon = document.getElementById('mobile-dropdown-icon');
            dropdown.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }
    </script>

    @stack('scripts')

    {{-- Service Worker Registration --}}
@if(app()->environment('production'))
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(registration => {
                    console.log('SW registered:', registration);
                    
                    // Check for updates every hour
                    setInterval(() => {
                        registration.update();
                    }, 3600000);
                })
                .catch(error => {
                    console.log('SW registration failed:', error);
                });
        });
    }
</script>
@endif
</body>
</html>