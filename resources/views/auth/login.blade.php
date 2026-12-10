<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Portal Alumni — Institut Hijau Indonesia</title>
    <link rel="icon" type="image/webp" href="{{ asset('logo.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
</head>
<body class="bg-[#FAFBF9] text-slate-900 antialiased min-h-screen flex flex-col items-center justify-center px-4 py-10">

    <div class="w-full max-w-md space-y-6">
        <div class="text-center">
            <a href="{{ route('public.home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-800 transition mb-5">
                <span>&larr; Kembali ke Alumni Impact Gallery</span>
            </a>
            <div class="flex justify-center mb-3">
                <img src="{{ asset('logo.webp') }}" alt="Logo Institut Hijau Indonesia" class="h-12 w-auto object-contain">
            </div>
            <h1 class="text-xl font-extrabold tracking-tight text-slate-900">Portal Alumni IHI</h1>
            <p class="text-xs text-slate-500 mt-1">Masuk dengan akun Portal Program untuk mengelola portofolio &amp; kontribusi.</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-900/5 p-6 sm:p-8 space-y-5">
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

            <div class="space-y-2.5">
                <a href="{{ rtrim(config('services.master.web_url', 'https://program.instituthijauindonesia.or.id'), '/') }}/sso/alumni"
                   class="w-full py-3 px-4 rounded-xl bg-[#0F3B2A] hover:bg-[#164E38] text-white text-xs font-bold flex items-center justify-center gap-2 transition">
                    <span>Masuk via Portal Program (SSO)</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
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

            <div class="relative flex items-center py-1">
                <div class="flex-grow border-t border-slate-200"></div>
                <span class="mx-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Atau Email Portal</span>
                <div class="flex-grow border-t border-slate-200"></div>
            </div>

            <form action="{{ route('login.process') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#164E38] focus:outline-none" required>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" placeholder="Masukkan password"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-[#164E38] focus:outline-none" required>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-[#0F3B2A] text-white font-bold cursor-pointer transition">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-[11px] text-slate-400">
            &copy; {{ date('Y') }} Institut Hijau Indonesia
        </p>
    </div>

</body>
</html>
