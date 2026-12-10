@extends('layouts.network')

@section('title', 'Alumni Opportunity Center — Alumni Impact Network')

@section('content')
<div class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-4 shadow-2xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg font-black text-slate-900">Alumni Collaboration &amp; Opportunity Center</h1>
            <p class="text-xs text-slate-500">Temukan peluang kerja, magang, beasiswa, relawan, mitra proyek, hibah, dan mentorship antaralumni.</p>
        </div>
        <button type="button" onclick="document.getElementById('opp-form').classList.toggle('hidden')" class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold cursor-pointer shrink-0">+ Bagikan Peluang</button>
    </div>

    <div id="opp-form" class="hidden pt-4 border-t border-slate-100">
        <form action="{{ route('network.opportunities.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <select name="type" class="px-3 py-2.5 rounded-xl border border-slate-200 bg-white font-bold">
                    <option value="collaboration">Ajakan Kolaborasi</option>
                    <option value="project_partnership">Project Partnership</option>
                    <option value="job">Job &amp; Internship</option>
                    <option value="scholarship">Scholarship / Beasiswa</option>
                    <option value="volunteer">Volunteer / Relawan</option>
                    <option value="research_partner">Research Partner</option>
                    <option value="funding">Funding / Hibah</option>
                    <option value="mentorship">Mentorship / Giving Back</option>
                </select>
                <input type="text" name="title" placeholder="Judul peluang *" class="px-3 py-2.5 rounded-xl border border-slate-200" required>
                <input type="text" name="organization" placeholder="Organisasi / Lembaga" class="px-3 py-2.5 rounded-xl border border-slate-200">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input type="text" name="location" placeholder="Lokasi / Remote" class="px-3 py-2.5 rounded-xl border border-slate-200">
                <input type="text" name="required_skills" placeholder="Keahlian yang dicari (mis: IoT, GIS)" class="px-3 py-2.5 rounded-xl border border-slate-200">
                <input type="text" name="contact_or_url" placeholder="Link Pendaftaran / Email / WA" class="px-3 py-2.5 rounded-xl border border-slate-200">
            </div>
            <textarea name="description" rows="3" placeholder="Jelaskan detail peluang atau kebutuhan kolaborasi *" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" required></textarea>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white font-extrabold cursor-pointer">Publikasikan Peluang</button>
        </form>
    </div>
</div>

<div class="flex flex-wrap gap-2">
    @foreach(['all' => 'Semua', 'collaboration' => 'Kolaborasi', 'job' => 'Karir & Magang', 'scholarship' => 'Beasiswa', 'project_partnership' => 'Proyek', 'research_partner' => 'Riset', 'mentorship' => 'Mentorship'] as $k => $lbl)
        <a href="{{ route('network.opportunities', ['type' => $k]) }}" class="px-3.5 py-2 rounded-xl text-xs font-extrabold {{ ($type ?: 'all') === $k ? 'bg-emerald-700 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">{{ $lbl }}</a>
    @endforeach
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @forelse($opportunities as $opp)
        <div class="bg-white rounded-3xl border border-emerald-100 p-5 space-y-2.5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-extrabold uppercase">{{ str_replace('_', ' ', $opp->type) }}</span>
                <span class="text-[11px] text-slate-400">{{ $opp->location ?: 'Indonesia' }}</span>
            </div>
            <h2 class="text-base font-black text-slate-900">{{ $opp->title }}</h2>
            <div class="text-xs font-bold text-emerald-700">{{ $opp->organization ?: $opp->author?->name }}</div>
            <p class="text-xs text-slate-600 leading-relaxed">{{ $opp->description }}</p>
            @if($opp->required_skills)
                <div class="text-[11px] text-slate-500"><strong>Keahlian:</strong> {{ $opp->required_skills }}</div>
            @endif
            @if($opp->contact_or_url)
                <div class="pt-2 border-t border-slate-100 text-xs font-extrabold text-emerald-700">Kontak / Tautan: {{ $opp->contact_or_url }}</div>
            @endif
        </div>
    @empty
        <div class="md:col-span-2 bg-white rounded-3xl border border-slate-200 p-8 text-center text-xs text-slate-400">Belum ada peluang kolaborasi pada kategori ini.</div>
    @endforelse
</div>

<div>{{ $opportunities->links() }}</div>
@endsection
