<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Impact Network — Institut Hijau Indonesia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
</head>
<body class="bg-[#062e22] text-slate-900 antialiased min-h-screen flex flex-col justify-between relative overflow-x-hidden">
    <!-- Subtle radial glow -->
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(16,185,129,0.22),_transparent_45%),radial-gradient(circle_at_bottom_left,_rgba(5,150,105,0.18),_transparent_50%)]"></div>

    <main class="relative z-10 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8 sm:py-12 my-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <!-- Left Identity Showcase (Distinct Alumni Impact Network Identity) -->
        <section class="lg:col-span-7 text-white space-y-6">
            <div class="flex items-center gap-3">
                <img src="https://program.instituthijauindonesia.or.id/images/logo.webp" alt="Logo IHI" class="h-11 w-auto bg-white rounded-xl p-1.5 shadow-sm">
                <div>
                    <div class="text-xs font-extrabold uppercase tracking-widest text-emerald-300">Institut Hijau Indonesia</div>
                    <div class="text-sm font-black tracking-tight">ALUMNI IMPACT NETWORK</div>
                </div>
            </div>

            <div class="space-y-3">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-[11px] font-extrabold uppercase tracking-wider">
                    Connected by Learning, United by Impact
                </span>
                <h1 class="text-2xl sm:text-4xl font-black tracking-tight leading-tight">
                    From Participants to Leaders,<br>From Alumni to Impact Makers.
                </h1>
                <p class="text-xs sm:text-sm text-emerald-100/85 leading-relaxed max-w-xl">
                    Jaringan kolaborasi nasional alumni Institut Hijau Indonesia. Bangun portofolio profesional, petakan kontribusi nyata di Indonesia Impact Map, dan terhubung dengan Green Forum.
                </p>
            </div>

            <!-- 3 Dimensions + Digital ID Preview -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="p-4 rounded-2xl bg-white/10 backdrop-blur border border-white/15">
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-300">01 &bull; People</div>
                    <div class="text-xs font-bold mt-1">Alumni Digital ID &amp; Regional Chapters</div>
                </div>
                <div class="p-4 rounded-2xl bg-white/10 backdrop-blur border border-white/15">
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-300">02 &bull; Knowledge</div>
                    <div class="text-xs font-bold mt-1">Artikel, Riset &amp; Green Forum SSO</div>
                </div>
                <div class="p-4 rounded-2xl bg-white/10 backdrop-blur border border-white/15">
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-300">03 &bull; Impact</div>
                    <div class="text-xs font-bold mt-1">National Impact Map &amp; Opportunity</div>
                </div>
            </div>

            <!-- Sample Digital ID Strip -->
            <div class="p-4 rounded-2xl bg-gradient-to-r from-emerald-900/90 to-teal-900/90 border border-emerald-400/25 flex items-center justify-between gap-4 max-w-xl">
                <div>
                    <div class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-300">Syarat Akses Portal Alumni</div>
                    <div class="text-xs text-emerald-50 mt-0.5">Khusus akun terdaftar di <strong>Portal Program</strong> yang memiliki <strong>Piagam</strong> atau <strong>Verifikasi Alumni</strong>.</div>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-emerald-400 text-emerald-950 text-[10px] font-black uppercase shrink-0">Verified Only</span>
            </div>
        </section>

        <!-- Right Login Card -->
        <section class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-8 shadow-2xl space-y-5">
            <div>
                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-extrabold uppercase tracking-wider">Portal Alumni Terverifikasi</span>
                <h2 class="text-xl font-black text-slate-900 mt-2">Masuk ke Alumni Network</h2>
                <p class="text-xs text-slate-500 mt-1">Gunakan akun Portal Program IHI Anda untuk masuk secara otomatis.</p>
            </div>

            @if(session('error') || !empty($ssoError))
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs font-bold text-rose-800">
                    {{ session('error') ?? $ssoError }}
                </div>
            @endif
            @if(session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Direct SSO from Portal Program -->
            <div class="space-y-2.5">
                <a href="{{ rtrim(config('services.master.web_url', 'https://program.instituthijauindonesia.or.id'), '/') }}/sso/alumni"
                   class="w-full py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold flex items-center justify-center gap-2 shadow-sm transition">
                    <span>Masuk Langsung via Portal Program (SSO)</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>

                <a href="{{ route('login.google') }}"
                   class="w-full py-2.5 px-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold flex items-center justify-center gap-2.5 transition">
                    <svg class="h-4 w-4" viewBox="0 0 24 24">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    <span>Masuk dengan Google</span>
                </a>
            </div>

            <div class="relative flex py-1 items-center">
                <div class="flex-grow border-t border-slate-200"></div>
                <span class="flex-shrink mx-3 text-[10px] font-bold text-slate-400 uppercase">Atau Email &amp; Password Portal</span>
                <div class="flex-grow border-t border-slate-200"></div>
            </div>

            <form action="{{ route('login.process') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Email Akun Program</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-600 focus:outline-none" required>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" placeholder="Masukkan password Anda" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-600 focus:outline-none" required>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-emerald-800 text-white font-extrabold cursor-pointer transition">
                    Masuk ke Alumni Impact Network
                </button>
            </form>

            <div class="text-center text-[11px] text-slate-500 pt-1">
                Belum punya akun?
                <a href="{{ rtrim(config('services.master.web_url', 'https://program.instituthijauindonesia.or.id'), '/') }}/register" target="_blank" class="font-bold text-emerald-700 hover:underline">Daftar di Portal Program IHI</a>
            </div>
        </section>
    </main>

    <footer class="relative z-10 text-center py-4 text-[11px] text-emerald-200/70">
        &copy; {{ date('Y') }} Institut Hijau Indonesia &bull; Alumni Impact Network
    </footer>
</body>
</html>
