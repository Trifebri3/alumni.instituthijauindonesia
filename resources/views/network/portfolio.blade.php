@extends('layouts.network')

@section('title', $alumni->name . ' — Portofolio Alumni IHI')

@section('content')
<div class="bg-white rounded-3xl border border-emerald-100 p-6 sm:p-8 space-y-5 shadow-2xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <img src="{{ $alumni->avatar_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($alumni->name) . '&background=d1fae5&color=065f46' }}" class="w-18 h-18 rounded-2xl object-cover border-2 border-emerald-200">
            <div>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase">Verified Alumni &bull; {{ $alumni->alumni_number }}</span>
                <h1 class="text-xl font-black text-slate-900 mt-1">{{ $alumni->name }}</h1>
                <div class="text-xs text-slate-600">{{ $alumni->profession ?: 'Alumni Institut Hijau Indonesia' }} {{ $alumni->organization ? 'di ' . $alumni->organization : '' }} &bull; {{ $alumni->city ? $alumni->city . ', ' . $alumni->province : 'Indonesia' }}</div>
            </div>
        </div>

        @if($profile && $profile->id !== $alumni->id)
            <form action="{{ route('network.follow', $alumni) }}" method="POST">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-xl font-extrabold text-xs cursor-pointer {{ $isFollowing ? 'bg-slate-100 text-slate-700' : 'bg-emerald-700 text-white' }}">
                    {{ $isFollowing ? 'Mengikuti' : '+ Ikuti Alumni' }}
                </button>
            </form>
        @endif
    </div>

    @if($alumni->bio)
        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">{{ $alumni->bio }}</p>
    @endif

    <div class="flex flex-wrap gap-2">
        @foreach($alumni->emblems_json ?? [] as $emb)
            <span class="px-3 py-1 rounded-xl text-xs font-extrabold border {{ ($emb['type'] ?? '') === 'achievement' ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200' }}">{{ $emb['label'] }}</span>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-3">
        <h2 class="text-base font-black text-slate-900">Laporan Dampak Terverifikasi</h2>
        @forelse($alumni->impactReports as $rep)
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                <div class="text-sm font-bold text-slate-900">{{ $rep->title }}</div>
                <div class="text-xs text-emerald-700 font-semibold">{{ $rep->city }}, {{ $rep->province }} &bull; {{ number_format($rep->beneficiaries_count) }} Penerima Manfaat</div>
                <p class="text-xs text-slate-600">{{ $rep->description }}</p>
            </div>
        @empty
            <p class="text-xs text-slate-400">Belum ada laporan dampak yang dipublikasikan.</p>
        @endforelse
    </div>

    <div class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-3">
        <h2 class="text-base font-black text-slate-900">Artikel &amp; Postingan Terbaru</h2>
        @forelse($alumni->posts as $post)
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                <div class="text-[10px] font-extrabold uppercase text-emerald-700">{{ $post->post_type }}</div>
                @if($post->title)<div class="text-sm font-bold text-slate-900">{{ $post->title }}</div>@endif
                <p class="text-xs text-slate-600">{{ \Illuminate\Support\Str::limit($post->content, 160) }}</p>
            </div>
        @empty
            <p class="text-xs text-slate-400">Belum ada postingan.</p>
        @endforelse
    </div>
</div>
@endsection
