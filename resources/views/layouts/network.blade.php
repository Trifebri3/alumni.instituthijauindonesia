<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Alumni Impact Network — Institut Hijau Indonesia')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f6faf7] text-slate-900 antialiased min-h-screen flex flex-col pb-20 lg:pb-0">
    @php
        $sessionUser = session('user', []);
        $role = $sessionUser['role'] ?? 'student';
        $isAdmin = in_array($role, ['super_admin', 'admin_program'], true);
        $avatarUrl = $sessionUser['avatar']
            ?? ($profile->avatar_url ?? null)
            ?? 'https://ui-avatars.com/api/?name=' . urlencode($sessionUser['name'] ?? 'IHI') . '&color=065f46&background=d1fae5&bold=true';
    @endphp

    <!-- Top Header -->
    <header class="bg-white/95 backdrop-blur border-b border-emerald-100 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <img src="https://program.instituthijauindonesia.or.id/images/logo.webp" alt="Logo IHI" class="h-8 sm:h-9 w-auto object-contain shrink-0">
                <div class="min-w-0">
                    <div class="text-xs sm:text-sm font-black text-slate-900 leading-none whitespace-nowrap">ALUMNI <span class="text-emerald-700">IMPACT NETWORK</span></div>
                    <div class="hidden sm:block text-[10px] font-bold text-emerald-700/80 tracking-wide mt-0.5 truncate">Connected by Learning, United by Impact</div>
                </div>
            </a>

            <div class="flex items-center gap-2 shrink-0">
                <form action="{{ route('session.sync') }}" method="POST" class="hidden sm:block">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-[11px] font-bold cursor-pointer whitespace-nowrap transition">
                        Sync Portal
                    </button>
                </form>
                <a href="https://forum.instituthijauindonesia.or.id/auth/portal" target="_blank" class="hidden md:inline-flex px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[11px] font-bold whitespace-nowrap transition">
                    Green Forum
                </a>
                <img src="{{ $avatarUrl }}" alt="Avatar" class="w-8 h-8 rounded-full object-cover border border-emerald-200 shrink-0">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-2.5 sm:px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold cursor-pointer whitespace-nowrap transition">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Shell -->
    <div class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 py-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Desktop Sidebar -->
        <aside class="hidden lg:block lg:col-span-3 space-y-4 sticky top-22">
            <div class="bg-white rounded-3xl border border-emerald-100 p-4 shadow-2xs space-y-1">
                <div class="px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Main Menu</div>
                @php
                    $nav = [
                        ['route' => 'dashboard', 'label' => 'Dashboard & Digital ID', 'active' => request()->routeIs('dashboard')],
                        ['route' => 'network.feed', 'label' => 'Home Feed & Artikel', 'active' => request()->routeIs('network.feed')],
                        ['route' => 'network.impact-map', 'label' => 'National Impact Map', 'active' => request()->routeIs('network.impact-map')],
                        ['route' => 'network.directory', 'label' => 'Alumni Directory', 'active' => request()->routeIs('network.directory', 'network.portfolio')],
                        ['route' => 'network.opportunities', 'label' => 'Opportunity Center', 'active' => request()->routeIs('network.opportunities')],
                        ['route' => 'network.chapters', 'label' => 'Regional Chapters', 'active' => request()->routeIs('network.chapters')],
                        ['route' => 'network.knowledge', 'label' => 'Knowledge Hub', 'active' => request()->routeIs('network.knowledge')],
                    ];
                @endphp
                @foreach($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ $item['active'] ? 'bg-emerald-700 text-white shadow-xs' : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach

                <a href="https://forum.instituthijauindonesia.or.id/auth/portal" target="_blank"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                    <span>Green Forum (SSO)</span>
                    <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[9px] font-black">EXT</span>
                </a>

                @if($isAdmin)
                    <div class="pt-2 mt-2 border-t border-slate-100">
                        <a href="{{ route('network.admin') }}"
                           class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-extrabold transition {{ request()->routeIs('network.admin') ? 'bg-slate-900 text-white' : 'bg-amber-50 text-amber-900 hover:bg-amber-100' }}">
                            <span>{{ $role === 'super_admin' ? 'Management Platform (Super Admin)' : 'Moderasi & ACC (Admin Program)' }}</span>
                        </a>
                    </div>
                @endif
            </div>

            @if(isset($profile) && $profile)
                <div class="bg-gradient-to-br from-emerald-900 to-emerald-800 text-white rounded-3xl p-5 space-y-2 shadow-sm">
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-300">Impact Score</div>
                    <div class="text-2xl font-black">{{ $profile->impact_score }} <span class="text-xs font-semibold text-emerald-200">pts</span></div>
                    <div class="text-[11px] text-emerald-100/90">ID: <strong>{{ $profile->alumni_number }}</strong></div>
                    <div class="text-[10px] text-emerald-200 uppercase font-bold">{{ str_replace('_', ' ', $profile->membership_status) }}</div>
                </div>
            @endif
        </aside>

        <!-- Main Content -->
        <main class="lg:col-span-9 space-y-6 min-w-0">
            @if(session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
                    @foreach($errors->all() as $err) <div>- {{ $err }}</div> @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Mobile Bottom Navigation -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur border-t border-emerald-100 z-40 px-2 py-1.5 flex items-center justify-around text-[10px] font-bold">
        <a href="{{ route('dashboard') }}" class="px-2 py-1 rounded-lg {{ request()->routeIs('dashboard') ? 'text-emerald-700 bg-emerald-50' : 'text-slate-500' }}">ID</a>
        <a href="{{ route('network.feed') }}" class="px-2 py-1 rounded-lg {{ request()->routeIs('network.feed') ? 'text-emerald-700 bg-emerald-50' : 'text-slate-500' }}">Feed</a>
        <a href="{{ route('network.impact-map') }}" class="px-2 py-1 rounded-lg {{ request()->routeIs('network.impact-map') ? 'text-emerald-700 bg-emerald-50' : 'text-slate-500' }}">Map</a>
        <a href="{{ route('network.directory') }}" class="px-2 py-1 rounded-lg {{ request()->routeIs('network.directory') ? 'text-emerald-700 bg-emerald-50' : 'text-slate-500' }}">Alumni</a>
        <a href="{{ route('network.opportunities') }}" class="px-2 py-1 rounded-lg {{ request()->routeIs('network.opportunities') ? 'text-emerald-700 bg-emerald-50' : 'text-slate-500' }}">Peluang</a>
    </nav>

    @stack('scripts')
</body>
</html>
