<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Khusus Alumni Terverifikasi — Alumni Impact Network IHI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
</head>
<body class="bg-[#f8faf9] text-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-xl bg-white rounded-3xl border border-slate-200 shadow-xl p-7 sm:p-10 space-y-6 text-center">
        <div class="flex items-center justify-center gap-3">
            <img src="https://program.instituthijauindonesia.or.id/images/logo.webp" alt="Logo IHI" class="h-11 w-auto object-contain">
        </div>

        <div class="w-16 h-16 rounded-2xl bg-amber-50 border border-amber-200 text-amber-700 mx-auto flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>

        <div class="space-y-2">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase tracking-wider">
                Alumni Impact Network &bull; Institut Hijau Indonesia
            </span>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900">Akses Dashboard Diblokir Sementara</h1>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Halo <strong>{{ $user['name'] ?? 'Pengguna' }}</strong> ({{ $user['email'] ?? '-' }}). Akun Anda terdaftar di Portal Program, namun saat ini <strong>belum memiliki Piagam Kelulusan</strong> atau <strong>persetujuan Verifikasi Alumni</strong> dari Admin Program.
            </p>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-left text-xs text-slate-600 space-y-1.5">
            <div class="font-extrabold text-slate-900">Bagaimana cara membuka akses Alumni Impact Network?</div>
            <p>1. Untuk <strong>Program Baru</strong>: Selesaikan program hingga dinyatakan lulus dan memperoleh Piagam Kelulusan di Portal Program.</p>
            <p>2. Untuk <strong>Alumni Program Lama</strong>: Ajukan permohonan verifikasi alumni beserta bukti kelulusan di Portal Program untuk disetujui Admin Program.</p>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
            <a href="{{ $masterWebUrl }}/dashboard" target="_blank" class="px-5 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold shadow-sm transition">
                Buka Portal Program (Klaim / Verifikasi)
            </a>
            <form action="{{ route('session.sync') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-3 rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold cursor-pointer transition">
                    Cek Ulang Status Alumni
                </button>
            </form>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-3 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold cursor-pointer transition">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</body>
</html>
