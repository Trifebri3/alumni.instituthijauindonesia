@extends(session()->has('user') ? 'layouts.network' : 'layouts.public-gallery')

@section('title', 'Indonesia Alumni Impact Map — Alumni Impact Network')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
@if(!session()->has('user'))
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
@endif
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-900 text-white rounded-3xl p-6 space-y-4 shadow-lg">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-[10px] font-extrabold uppercase">Signature Feature</span>
            <h1 class="text-xl sm:text-2xl font-black mt-1">INDONESIA ALUMNI IMPACT MAP</h1>
            <p class="text-xs text-emerald-100/80">Peta interaktif aktivitas, proyek lingkungan, riset, dan kontribusi nyata alumni di seluruh Indonesia.</p>
        </div>
        @if(session()->has('user'))
        <button type="button" onclick="document.getElementById('impact-report-form').classList.toggle('hidden')" class="px-4 py-2.5 rounded-xl bg-white text-emerald-950 font-extrabold text-xs cursor-pointer hover:bg-emerald-50 shrink-0 transition">
            + Laporkan Dampak Kegiatan
        </button>
        @else
        <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-xl bg-white text-emerald-950 font-extrabold text-xs hover:bg-emerald-50 shrink-0 transition">
            Masuk untuk Lapor Dampak &rarr;
        </a>
        @endif
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 text-center">
        <div class="bg-white/10 rounded-2xl p-3"><div class="text-lg font-black">{{ $mapStats['alumni'] }}</div><div class="text-[10px] text-emerald-200 uppercase">Alumni</div></div>
        <div class="bg-white/10 rounded-2xl p-3"><div class="text-lg font-black">{{ $mapStats['activities'] }}</div><div class="text-[10px] text-emerald-200 uppercase">Aktivitas</div></div>
        <div class="bg-white/10 rounded-2xl p-3"><div class="text-lg font-black">{{ $mapStats['projects'] }}</div><div class="text-[10px] text-emerald-200 uppercase">Proyek</div></div>
        <div class="bg-white/10 rounded-2xl p-3"><div class="text-lg font-black">{{ $mapStats['provinces'] }}</div><div class="text-[10px] text-emerald-200 uppercase">Provinsi</div></div>
        <div class="bg-white/10 rounded-2xl p-3 col-span-2 sm:col-span-1"><div class="text-lg font-black">{{ number_format($mapStats['beneficiaries']) }}</div><div class="text-[10px] text-emerald-200 uppercase">Penerima Manfaat</div></div>
    </div>
</div>

<!-- Form Submit Impact Report -->
<div id="impact-report-form" class="hidden bg-white rounded-3xl border border-emerald-200 p-6 space-y-4 shadow-sm">
    <h2 class="text-base font-black text-slate-900">Buat Alumni Impact Report (Masuk ke Peta Nasional)</h2>
    <form action="{{ route('network.impact-map.store') }}" method="POST" class="space-y-3 text-xs">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input type="text" name="title" placeholder="Nama Kegiatan / Proyek *" class="px-3 py-2.5 rounded-xl border border-slate-200" required>
            <select name="category" class="px-3 py-2.5 rounded-xl border border-slate-200 bg-white font-bold">
                <option value="community_activity">Community Activity</option>
                <option value="environmental_project">Environmental Project</option>
                <option value="research_innovation">Research &amp; Innovation</option>
                <option value="social_initiative">Social Initiative</option>
            </select>
            <input type="text" name="program_name" placeholder="Program Terkait (mis: Green Leadership)" class="px-3 py-2.5 rounded-xl border border-slate-200">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="province" placeholder="Provinsi * (mis: Jawa Barat)" class="px-3 py-2.5 rounded-xl border border-slate-200" required>
            <input type="text" name="city" placeholder="Kabupaten / Kota * (mis: Bandung)" class="px-3 py-2.5 rounded-xl border border-slate-200" required>
            <input type="date" name="activity_date" class="px-3 py-2.5 rounded-xl border border-slate-200" required>
            <input type="number" name="beneficiaries_count" placeholder="Jumlah Penerima Manfaat" class="px-3 py-2.5 rounded-xl border border-slate-200" min="0">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input type="number" step="0.000001" name="latitude" placeholder="Latitude (opsional, mis: -6.9175)" class="px-3 py-2.5 rounded-xl border border-slate-200">
            <input type="number" step="0.000001" name="longitude" placeholder="Longitude (opsional, mis: 107.6191)" class="px-3 py-2.5 rounded-xl border border-slate-200">
            <input type="url" name="documentation_url" placeholder="Link Dokumentasi Foto/Video" class="px-3 py-2.5 rounded-xl border border-slate-200">
        </div>
        <textarea name="description" rows="3" placeholder="Deskripsi kegiatan, latar belakang, dan dampak nyata yang dihasilkan *" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" required></textarea>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold cursor-pointer">Kirim Laporan Dampak</button>
    </form>
</div>

<!-- Layer & Provincial Drill-Down Filter -->
<form method="GET" action="{{ route('network.impact-map') }}" class="bg-white rounded-3xl border border-emerald-100 p-4 flex flex-wrap items-center gap-3 text-xs">
    <select name="layer" class="px-3 py-2 rounded-xl border border-slate-200 bg-white font-bold">
        <option value="all">Semua Layer Aktivitas</option>
        <option value="community_activity" @selected($layer === 'community_activity')>Community Activities</option>
        <option value="environmental_project" @selected($layer === 'environmental_project')>Environmental Projects</option>
        <option value="research_innovation" @selected($layer === 'research_innovation')>Research &amp; Innovation</option>
        <option value="social_initiative" @selected($layer === 'social_initiative')>Social Initiatives</option>
    </select>
    <select name="province" class="px-3 py-2 rounded-xl border border-slate-200 bg-white font-bold">
        <option value="">Seluruh Indonesia (National Overview)</option>
        @foreach($provinces as $prov)
            <option value="{{ $prov }}" @selected($province === $prov)>{{ $prov }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold cursor-pointer">Terapkan Layer</button>
</form>

<!-- Interactive Map -->
<div class="bg-white rounded-3xl border border-emerald-100 p-3 shadow-2xs">
    <div id="impact-leaflet-map" class="w-full h-96 rounded-2xl z-10"></div>
</div>

<!-- Activity Points List -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @forelse($reports as $rep)
        <div class="bg-white rounded-3xl border border-emerald-100 p-5 space-y-2 shadow-2xs">
            <div class="flex items-center justify-between gap-2">
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-extrabold uppercase">{{ str_replace('_', ' ', $rep->category) }}</span>
                <span class="text-[11px] font-bold text-slate-400">{{ optional($rep->activity_date)->format('d M Y') }}</span>
            </div>
            <h3 class="text-sm font-black text-slate-900">{{ $rep->title }}</h3>
            <div class="text-xs font-semibold text-emerald-700">{{ $rep->city }}, {{ $rep->province }} &bull; {{ number_format($rep->beneficiaries_count) }} Penerima Manfaat</div>
            <p class="text-xs text-slate-600 leading-relaxed">{{ \Illuminate\Support\Str::limit($rep->description, 160) }}</p>
            <div class="text-[11px] text-slate-400 pt-1">Pelaksana: <strong>{{ $rep->author?->name }}</strong></div>
        </div>
    @empty
        <div class="md:col-span-2 bg-white rounded-3xl border border-slate-200 p-8 text-center text-xs text-slate-400">Belum ada titik aktivitas terverifikasi pada filter ini.</div>
    @endforelse
</div>
@if(!session()->has('user'))
</div>
@endif
@endsection

@push('scripts')
@php
    $mapPoints = $reports->map(function ($r) {
        return [
            'title' => $r->title,
            'city' => $r->city,
            'province' => $r->province,
            'category' => str_replace('_', ' ', $r->category),
            'beneficiaries' => $r->beneficiaries_count,
            'author' => $r->author?->name ?? 'Alumni IHI',
            'lat' => $r->latitude ?? -6.200000,
            'lng' => $r->longitude ?? 106.816666,
        ];
    })->values();
@endphp
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const map = L.map('impact-leaflet-map').setView([-2.5489, 118.0149], 5);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    const points = @json($mapPoints);

    points.forEach(p => {
        L.circleMarker([p.lat, p.lng], {
            radius: 8,
            fillColor: '#059669',
            color: '#064e3b',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.85
        }).addTo(map).bindPopup(`<strong>${p.title}</strong><br>${p.city}, ${p.province}<br>Pelaksana: ${p.author}<br>Penerima Manfaat: ${p.beneficiaries}`);
    });
</script>
@endpush
