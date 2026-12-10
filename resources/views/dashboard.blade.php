@extends('layouts.network')

@section('title', 'Dashboard & Digital ID — Alumni Impact Network')

@section('content')
@php
    $avatarUrl = $user['avatar']
        ?? ($alumniProfile['photo_url'] ?? null)
        ?? ($profile->avatar_url ?? null)
        ?? 'https://ui-avatars.com/api/?name=' . urlencode($user['name'] ?? 'IHI') . '&color=065f46&background=d1fae5&bold=true';
    $alumniNumber = $alumniProfile['alumni_number'] ?? ($profile->alumni_number ?? 'IHI-2026-0001');
    $emblems = $profile->emblems_json ?? [];
    $allPrograms = collect($alumniPrograms)->pluck('program_name')
        ->merge(collect($myPrograms)->pluck('program_name'))
        ->merge(collect($alumniCertificates)->pluck('program_name'))
        ->filter()->unique()->values();
@endphp

<!-- Top Ecosystem KPI Strip -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
    <div class="bg-white rounded-2xl border border-emerald-100 p-4">
        <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Alumni Terverifikasi</div>
        <div class="text-2xl font-black text-slate-900 mt-1">{{ $networkStats['verified_alumni'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4">
        <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Aksi Terdampak</div>
        <div class="text-2xl font-black text-emerald-700 mt-1">{{ $networkStats['verified_impacts'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4">
        <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Penerima Manfaat</div>
        <div class="text-2xl font-black text-sky-700 mt-1">{{ number_format($networkStats['total_beneficiaries']) }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4">
        <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Artikel &amp; Riset</div>
        <div class="text-2xl font-black text-amber-600 mt-1">{{ $networkStats['articles_count'] }}</div>
    </div>
</div>

<!-- Digital Alumni ID Card + Quick Profile -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Alumni Digital ID Card -->
    <div class="lg:col-span-5 bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-900 text-white rounded-3xl p-6 shadow-xl flex flex-col justify-between space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-300">ALUMNI DIGITAL ID</div>
                <div class="text-xs font-bold text-white/80">Institut Hijau Indonesia</div>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-200 text-[10px] font-extrabold uppercase">
                VERIFIED
            </span>
        </div>

        <div class="flex items-center gap-4">
            <img src="{{ $avatarUrl }}" alt="{{ $user['name'] ?? 'Alumni' }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-emerald-400/50 shrink-0">
            <div class="min-w-0">
                <h1 class="text-lg font-black leading-tight truncate">{{ $user['name'] ?? 'Alumni IHI' }}</h1>
                <div class="text-xs font-bold text-emerald-300 mt-0.5">{{ $alumniNumber }}</div>
                <div class="text-[11px] text-emerald-100/80 truncate">{{ $profile?->headline ?: ($profile?->profession ?: 'Verified Member • Alumni Impact Network') }}</div>
            </div>
        </div>

        <div class="space-y-1.5">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-300">Program Membership</div>
            <div class="flex flex-wrap gap-1.5">
                @forelse($allPrograms as $pName)
                    <span class="px-2.5 py-0.5 rounded-lg bg-white/10 border border-white/15 text-[10px] font-bold">{{ $pName }}</span>
                @empty
                    <span class="px-2.5 py-0.5 rounded-lg bg-white/10 text-[10px] font-bold">Ekosistem IHI</span>
                @endforelse
            </div>
        </div>

        <div class="pt-3 border-t border-white/15 flex items-center justify-between text-[11px]">
            <div>
                <span class="text-emerald-300">Domisili:</span>
                <strong>{{ $profile?->city ? $profile->city . ', ' . $profile->province : 'Indonesia' }}</strong>
            </div>
            @if($profile)
                <a href="{{ route('public.profile', $profile->slug ?: $profile->id) }}" class="px-3 py-1.5 rounded-xl bg-white text-emerald-950 font-extrabold text-[10px] hover:bg-emerald-50 transition">
                    Lihat Portofolio Publik &rarr;
                </a>
            @endif
        </div>
    </div>

    <!-- Program & Achievement Emblems + Impact Journey -->
    <div class="lg:col-span-7 bg-white rounded-3xl border border-emerald-100 p-6 space-y-5 shadow-2xs">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h2 class="text-base font-black text-slate-900">Program Emblem &amp; Impact Recognition</h2>
                <p class="text-xs text-slate-500">Emblem resmi berdasarkan kelulusan program dan kontribusi terverifikasi.</p>
            </div>
            <a href="{{ route('network.impact-map') }}" class="px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-extrabold hover:bg-emerald-100 transition">+ Lapor Dampak</a>
        </div>

        <div class="flex flex-wrap gap-2">
            @forelse($emblems as $emb)
                <span class="px-3 py-1.5 rounded-xl text-xs font-extrabold border {{ ($emb['type'] ?? '') === 'achievement' ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200' }}">
                    {{ $emb['label'] }}
                </span>
            @empty
                <span class="text-xs text-slate-400">Emblem akan muncul otomatis sesuai program dan kontribusi Anda.</span>
            @endforelse
        </div>

        <div class="space-y-2.5 pt-2">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Impact Journey Timeline</h3>
            <div class="space-y-2 text-xs">
                @foreach($allPrograms as $pName)
                    <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 shrink-0"></span>
                        <div><strong>Program Graduate</strong> &bull; Menyelesaikan {{ $pName }}</div>
                    </div>
                @endforeach
                @foreach($recentReports as $rep)
                    <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="w-2.5 h-2.5 rounded-full {{ $rep->verification_status === 'verified' ? 'bg-sky-600' : 'bg-amber-500' }} shrink-0"></span>
                        <div><strong>{{ $rep->title }}</strong> ({{ $rep->city }}, {{ $rep->province }}) &bull; <span class="uppercase text-[10px] font-bold">{{ $rep->verification_status }}</span></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Sertifikat & Piagam Resmi + Program Lulus -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-4 shadow-2xs">
        <h2 class="text-base font-black text-slate-900">Digital Certificate Vault</h2>
        <div class="space-y-3">
            @forelse($alumniCertificates as $cert)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-black text-emerald-800">{{ $cert['certificate_number'] ?? '-' }}</div>
                        <div class="text-sm font-bold text-slate-900">{{ $cert['program_name'] ?? '-' }}</div>
                        <div class="text-[11px] text-slate-500">Angkatan {{ $cert['year'] ?? '-' }}</div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @if(!empty($cert['download_url']))
                            <a href="{{ $cert['download_url'] }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-emerald-700 text-white text-xs font-bold hover:bg-emerald-800">Unduh PDF</a>
                        @endif
                        @if(!empty($cert['verification_url']))
                            <a href="{{ $cert['verification_url'] }}" target="_blank" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50">Verifikasi</a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">Daftar sertifikat resmi akan tampil otomatis setelah diterbitkan di Portal Program.</p>
            @endforelse
        </div>
    </div>

    <!-- Update Alumni Portfolio Profile -->
    <div class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-4 shadow-2xs">
        <h2 class="text-base font-black text-slate-900">Lengkapi Profil &amp; Portofolio Alumni</h2>
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Profesi / Peran</label>
                    <input type="text" name="profession" value="{{ old('profession', $profile?->profession) }}" placeholder="Cth: Environmental Researcher" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Organisasi / Instansi</label>
                    <input type="text" name="organization" value="{{ old('organization', $profile?->organization) }}" placeholder="Cth: Yayasan Hijau" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Provinsi Domisili</label>
                    <input type="text" name="province" value="{{ old('province', $profile?->province) }}" placeholder="Cth: Jawa Barat" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Kota / Kabupaten</label>
                    <input type="text" name="city" value="{{ old('city', $profile?->city) }}" placeholder="Cth: Kabupaten Bandung" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                </div>
            </div>
            <div>
                <label class="block font-bold text-slate-600 mb-1">Keahlian (pisahkan koma)</label>
                <input type="text" name="skills" value="{{ old('skills', implode(', ', $profile?->skills_json ?? [])) }}" placeholder="Cth: IoT, Waste Management, Community Organizing" class="w-full px-3 py-2 rounded-xl border border-slate-200">
            </div>
            <div>
                <label class="block font-bold text-slate-600 mb-1">Bio Singkat</label>
                <textarea name="bio" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-200">{{ old('bio', $profile?->bio) }}</textarea>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold cursor-pointer transition">Simpan Portofolio</button>
        </form>
    </div>
</div>
@endsection
