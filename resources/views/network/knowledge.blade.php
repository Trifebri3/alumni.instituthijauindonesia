@extends('layouts.network')

@section('title', 'Alumni Knowledge Hub — Alumni Impact Network')

@section('content')
<div class="bg-white rounded-3xl border border-emerald-100 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-2xs">
    <div>
        <h1 class="text-lg font-black text-slate-900">Alumni Knowledge &amp; Publication Hub</h1>
        <p class="text-xs text-slate-500">Repositori artikel, hasil penelitian, studi kasus, dan dokumentasi inovasi alumni Institut Hijau Indonesia.</p>
    </div>
    <a href="{{ route('network.feed') }}" class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold shrink-0">+ Tulis Artikel / Riset</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @forelse($articles as $art)
        <article class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-2.5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-extrabold uppercase">{{ $art->post_type }}</span>
                <span class="text-[11px] text-slate-400">{{ $art->category ?: 'Umum' }}</span>
            </div>
            <h2 class="text-base font-black text-slate-900">{{ $art->title ?: 'Publikasi Alumni' }}</h2>
            <p class="text-xs text-slate-600 leading-relaxed">{{ \Illuminate\Support\Str::limit($art->content, 200) }}</p>
            <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Penulis: <strong>{{ $art->author?->name }}</strong></span>
                <span>{{ $art->created_at->format('d M Y') }}</span>
            </div>
        </article>
    @empty
        <div class="md:col-span-2 bg-white rounded-3xl border border-slate-200 p-8 text-center text-xs text-slate-400">Belum ada artikel atau publikasi riset yang diterbitkan.</div>
    @endforelse
</div>

<div>{{ $articles->links() }}</div>
@endsection
