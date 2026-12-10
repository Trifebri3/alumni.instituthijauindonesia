@extends('layouts.network')

@section('title', 'Home Feed & Artikel — Alumni Impact Network')

@section('content')
<div class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-4 shadow-2xs">
    <h1 class="text-lg font-black text-slate-900">Bagikan Gagasan, Artikel, Proyek, atau Kegiatan Alumni</h1>
    <form action="{{ route('network.feed.store') }}" method="POST" class="space-y-3 text-xs">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <select name="post_type" class="px-3 py-2.5 rounded-xl border border-slate-200 bg-white font-bold">
                <option value="general">General Post</option>
                <option value="article">Article / Opini</option>
                <option value="activity">Dokumentasi Kegiatan</option>
                <option value="achievement">Pencapaian / Penghargaan</option>
                <option value="project">Proyek &amp; Inovasi</option>
                <option value="research">Penelitian &amp; Publikasi</option>
                <option value="opportunity">Peluang Kolaborasi</option>
            </select>
            <input type="text" name="title" placeholder="Judul artikel / kegiatan (opsional)" class="px-3 py-2.5 rounded-xl border border-slate-200">
            <input type="text" name="category" placeholder="Kategori (Lingkungan, Teknologi, Sosial...)" class="px-3 py-2.5 rounded-xl border border-slate-200">
        </div>
        <textarea name="content" rows="3" placeholder="Tulis pemikiran, cerita dampak, atau ringkasan riset Anda..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200" required></textarea>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <input type="text" name="hashtags" placeholder="Hashtag (pisahkan koma, mis: ClimateAction, ZeroWaste)" class="flex-1 min-w-[220px] px-3 py-2 rounded-xl border border-slate-200">
            <label class="inline-flex items-center gap-1.5 font-semibold text-slate-600">
                <input type="checkbox" name="shared_to_forum" value="1"> Tandai terhubung Green Forum
            </label>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold cursor-pointer transition">Terbitkan</button>
        </div>
    </form>
</div>

<!-- Filter Tabs -->
<div class="flex flex-wrap gap-2">
    @foreach(['all' => 'Semua', 'article' => 'Artikel', 'activity' => 'Kegiatan', 'project' => 'Proyek', 'research' => 'Riset', 'achievement' => 'Pencapaian', 'opportunity' => 'Peluang'] as $k => $label)
        <a href="{{ route('network.feed', ['type' => $k]) }}"
           class="px-3.5 py-2 rounded-xl text-xs font-extrabold transition {{ ($type ?: 'all') === $k ? 'bg-emerald-700 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-emerald-50' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<!-- Posts List -->
<div class="space-y-4">
    @forelse($posts as $post)
        <article class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-3 shadow-2xs">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <img src="{{ $post->author?->avatar_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($post->author?->name ?? 'A') . '&background=d1fae5&color=065f46' }}" class="w-10 h-10 rounded-full object-cover border border-emerald-100">
                    <div>
                        <a href="{{ route('public.profile', $post->author?->slug ?: ($post->author?->id ?? 1)) }}" class="text-sm font-black text-slate-900 hover:text-emerald-700">{{ $post->author?->name }}</a>
                        <div class="text-[11px] text-slate-400">{{ $post->author?->alumni_number }} &bull; {{ $post->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-extrabold uppercase">{{ $post->post_type }}</span>
            </div>

            @if($post->title)
                <h2 class="text-base font-black text-slate-900">{{ $post->title }}</h2>
            @endif
            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $post->content }}</p>

            @if(!empty($post->hashtags_json))
                <div class="flex flex-wrap gap-1.5">
                    @foreach($post->hashtags_json as $tag)
                        <span class="px-2 py-0.5 rounded-lg bg-slate-100 text-emerald-700 text-[11px] font-bold">#{{ $tag }}</span>
                    @endforeach
                </div>
            @endif

            <div class="pt-3 border-t border-slate-100 flex items-center gap-4 text-xs">
                <form action="{{ route('network.feed.like', $post) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-xl font-bold cursor-pointer transition {{ in_array($post->id, $likedIds, true) ? 'bg-rose-50 text-rose-700' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }}">
                        Suka ({{ $post->likes_count }})
                    </button>
                </form>
                <span class="font-bold text-slate-500">Komentar ({{ $post->comments_count }})</span>
            </div>

            <!-- Comments -->
            <div class="space-y-2 pt-2">
                @foreach($post->comments->take(3) as $cmt)
                    <div class="p-2.5 rounded-xl bg-slate-50 text-xs">
                        <strong class="text-slate-900">{{ $cmt->author?->name }}:</strong>
                        <span class="text-slate-700">{{ $cmt->body }}</span>
                    </div>
                @endforeach
                <form action="{{ route('network.feed.comment', $post) }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="body" placeholder="Tulis komentar..." class="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs" required>
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold cursor-pointer">Kirim</button>
                </form>
            </div>
        </article>
    @empty
        <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center text-xs text-slate-400">Belum ada postingan pada kategori ini. Jadilah yang pertama berbagi!</div>
    @endforelse
</div>

<div>{{ $posts->links() }}</div>
@endsection
