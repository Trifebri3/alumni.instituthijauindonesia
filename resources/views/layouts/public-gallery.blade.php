<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Alumni Impact Gallery — Institut Hijau Indonesia')</title>
    <meta name="description" content="@yield('meta_description', 'Etalase Digital Alumni Institut Hijau Indonesia. Showcasing People, Celebrating Achievements, Inspiring Impact.')">
    <link rel="icon" type="image/webp" href="{{ asset('logo.webp') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        serif: ['"Instrument Serif"', 'Georgia', 'serif'],
                    },
                    colors: {
                        forest: {
                            50: '#F2F7F4',
                            100: '#E0ECE5',
                            200: '#C2D9CC',
                            500: '#2E6F52',
                            700: '#164E38',
                            800: '#0F3B2A',
                            900: '#09281C',
                        },
                        sage: {
                            50: '#F6F8F7',
                            100: '#E8EFEA',
                            500: '#5C7D6B',
                            600: '#476655',
                        },
                        gold: {
                            100: '#FAF3DC',
                            500: '#C59B27',
                            600: '#A37E1A',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background-color: #FAFBF9; color: #111827; }
        .editorial-serif { font-family: 'Instrument Serif', Georgia, serif; }
    </style>
    @stack('styles')
</head>
<body class="antialiased min-h-screen flex flex-col bg-[#FAFBF9] text-slate-900">

    {{-- Top Editorial Navigation --}}
    <header class="sticky top-0 z-50 bg-[#FAFBF9]/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4 py-3">
                {{-- Brand --}}
                <a href="{{ route('public.home') }}" class="flex items-center gap-2.5 shrink-0 whitespace-nowrap group">
                    <img src="{{ asset('logo.webp') }}" alt="Logo Institut Hijau Indonesia" class="h-9 w-auto object-contain shrink-0">
                    <div class="leading-tight">
                        <span class="block text-[10px] font-bold uppercase tracking-[0.16em] text-sage-600">Institut Hijau Indonesia</span>
                        <span class="block text-sm font-extrabold tracking-tight text-forest-900">Alumni Impact Gallery</span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden lg:flex items-center gap-0.5 whitespace-nowrap">
                    <a href="{{ route('public.home') }}" class="px-2.5 py-1.5 rounded-lg text-[13px] font-semibold {{ request()->routeIs('public.home') ? 'bg-forest-50 text-forest-800' : 'text-slate-600 hover:text-forest-800 hover:bg-slate-100/70' }} transition">
                        Home
                    </a>
                    <a href="{{ route('public.explore') }}" class="px-2.5 py-1.5 rounded-lg text-[13px] font-semibold {{ request()->routeIs('public.explore') ? 'bg-forest-50 text-forest-800' : 'text-slate-600 hover:text-forest-800 hover:bg-slate-100/70' }} transition">
                        Explore
                    </a>
                    <a href="{{ route('public.stories') }}" class="px-2.5 py-1.5 rounded-lg text-[13px] font-semibold {{ request()->routeIs('public.stories') ? 'bg-forest-50 text-forest-800' : 'text-slate-600 hover:text-forest-800 hover:bg-slate-100/70' }} transition">
                        Stories
                    </a>
                    <a href="{{ route('public.activities') }}" class="px-2.5 py-1.5 rounded-lg text-[13px] font-semibold {{ request()->routeIs('public.activities') ? 'bg-forest-50 text-forest-800' : 'text-slate-600 hover:text-forest-800 hover:bg-slate-100/70' }} transition">
                        Activities
                    </a>
                    <a href="{{ route('public.achievements') }}" class="px-2.5 py-1.5 rounded-lg text-[13px] font-semibold {{ request()->routeIs('public.achievements') ? 'bg-forest-50 text-forest-800' : 'text-slate-600 hover:text-forest-800 hover:bg-slate-100/70' }} transition">
                        Achievements
                    </a>
                    <a href="{{ route('public.projects') }}" class="px-2.5 py-1.5 rounded-lg text-[13px] font-semibold {{ request()->routeIs('public.projects') ? 'bg-forest-50 text-forest-800' : 'text-slate-600 hover:text-forest-800 hover:bg-slate-100/70' }} transition">
                        Projects
                    </a>
                    <a href="{{ route('network.impact-map') }}" class="px-2.5 py-1.5 rounded-lg text-[13px] font-semibold {{ request()->routeIs('network.impact-map') ? 'bg-forest-50 text-forest-800' : 'text-slate-600 hover:text-forest-800 hover:bg-slate-100/70' }} transition">
                        Impact Map
                    </a>
                    <a href="{{ config('services.green_forum.url', 'https://forum.instituthijauindonesia.or.id') }}" target="_blank" rel="noopener" class="px-2.5 py-1.5 rounded-lg text-[13px] font-semibold text-slate-600 hover:text-forest-800 hover:bg-slate-100/70 transition">
                        Forum
                    </a>
                </nav>

                {{-- Auth / Portal Actions --}}
                <div class="flex items-center gap-2 shrink-0 whitespace-nowrap">
                    @if(session()->has('user'))
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-forest-800 text-white text-xs font-semibold hover:bg-forest-700 transition shadow-sm">
                            <span>Workspace</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login.google') }}" class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            <span class="hidden xl:inline">Masuk dengan Google</span>
                            <span class="xl:hidden">Google</span>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center px-3.5 py-2 rounded-xl bg-forest-800 text-white text-xs font-semibold hover:bg-forest-700 transition shadow-sm">
                            Portal Alumni
                        </a>
                    @endif

                    {{-- Mobile Menu Toggle --}}
                    <button type="button" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Nav Drawer --}}
            <div id="mobile-nav" class="hidden lg:hidden pb-4 pt-2 border-t border-slate-200/70 space-y-1">
                <a href="{{ route('public.home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-forest-50">Home</a>
                <a href="{{ route('public.explore') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-forest-50">Explore Alumni</a>
                <a href="{{ route('public.stories') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-forest-50">Stories</a>
                <a href="{{ route('public.activities') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-forest-50">Activities</a>
                <a href="{{ route('public.achievements') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-forest-50">Achievements</a>
                <a href="{{ route('public.projects') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-forest-50">Projects</a>
                <a href="{{ route('network.impact-map') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-forest-50">Impact Map</a>
                <a href="{{ config('services.green_forum.url', 'https://forum.instituthijauindonesia.or.id') }}" target="_blank" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-forest-50">Green Forum</a>
                @if(!session()->has('user'))
                    <a href="{{ route('login.google') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-forest-800 bg-forest-50">Masuk dengan Google</a>
                @endif
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Editorial Footer --}}
    <footer class="bg-forest-900 text-forest-100 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="bg-white rounded-xl p-1.5 shadow-sm shrink-0">
                            <img src="{{ asset('logo.webp') }}" alt="Logo Institut Hijau Indonesia" class="h-8 w-auto object-contain">
                        </div>
                        <div>
                            <div class="text-xs uppercase tracking-[0.18em] text-forest-200 font-bold">Institut Hijau Indonesia</div>
                            <div class="text-lg font-extrabold text-white">Alumni Impact Gallery</div>
                        </div>
                    </div>
                    <p class="text-sm text-forest-200/80 max-w-md leading-relaxed">
                        Showcasing People, Celebrating Achievements, Inspiring Impact. Etalase digital resmi perjalanan, karya, prestasi, dan kontribusi alumni Institut Hijau Indonesia di seluruh Nusantara.
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Eksplorasi Publik</h4>
                    <ul class="space-y-2.5 text-sm text-forest-200/85">
                        <li><a href="{{ route('public.explore') }}" class="hover:text-white transition">Direktori Alumni</a></li>
                        <li><a href="{{ route('public.stories') }}" class="hover:text-white transition">Stories &amp; Artikel</a></li>
                        <li><a href="{{ route('public.achievements') }}" class="hover:text-white transition">Achievements &amp; Awards</a></li>
                        <li><a href="{{ route('public.projects') }}" class="hover:text-white transition">Projects &amp; Inovasi</a></li>
                        <li><a href="{{ route('network.impact-map') }}" class="hover:text-white transition">National Impact Map</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Ekosistem IHI</h4>
                    <ul class="space-y-2.5 text-sm text-forest-200/85">
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Portal Alumni (SSO)</a></li>
                        <li><a href="{{ config('services.portal.url', 'https://program.instituthijauindonesia.or.id') }}" target="_blank" class="hover:text-white transition">Portal Program</a></li>
                        <li><a href="{{ config('services.green_forum.url', 'https://forum.instituthijauindonesia.or.id') }}" target="_blank" class="hover:text-white transition">Green Forum</a></li>
                        <li><a href="https://care.instituthijauindonesia.or.id" target="_blank" class="hover:text-white transition">CARE Melayani</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 mt-12 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-forest-200/70">
                <p>&copy; {{ date('Y') }} Institut Hijau Indonesia &bull; Digital Technology &amp; Innovation (DTI)</p>
                <p>Connected by Learning, United by Impact.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
