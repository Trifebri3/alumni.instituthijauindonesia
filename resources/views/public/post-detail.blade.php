@extends('layouts.public-gallery')

@section('title', ($post->title ?: 'Publikasi Alumni') . ' — Alumni Impact Gallery')

@section('content')
    <article class="py-12 sm:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6">
                <a href="{{ route('public.home') }}" class="hover:text-forest-800">Home</a>
                <span>/</span>
                <span class="uppercase text-forest-700">{{ $post->post_type }}</span>
            </div>

            {{-- Meta Header --}}
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="px-3 py-1 rounded-full bg-forest-50 text-forest-800 text-xs font-bold uppercase tracking-wider">
                    {{ strtoupper($post->post_type) }}
                </span>
                @if($post->category)
                    <span class="px-3 py-1 rounded-full bg-sage-50 text-sage-600 text-xs font-semibold">
                        {{ $post->category }}
                    </span>
                @endif
                @if($post->location)
                    <span class="text-xs text-slate-500 font-medium">&bull; {{ $post->location }}</span>
                @endif
            </div>

            <h1 class="text-3xl sm:text-5xl font-extrabold text-forest-900 leading-tight">
                {{ $post->title ?: 'Kontribusi Alumni Institut Hijau Indonesia' }}
            </h1>

            {{-- Author Card --}}
            @if($post->author)
                @php $authorSlug = $post->author->slug ?: $post->author->id; @endphp
                <div class="mt-6 flex items-center justify-between gap-4 py-5 border-y border-slate-200">
                    <a href="{{ route('public.profile', $authorSlug) }}" class="flex items-center gap-3.5 group">
                        <img src="{{ $post->author->avatar_url ?: 'https://ui-avatars.com/api/?name='.urlencode($post->author->name).'&background=164E38&color=fff&size=128' }}"
                             alt="{{ $post->author->name }}"
                             class="w-12 h-12 rounded-xl object-cover border border-slate-200">
                        <div>
                            <div class="text-sm font-bold text-slate-900 group-hover:text-forest-800">{{ $post->author->name }}</div>
                            <div class="text-xs text-slate-500">{{ $post->author->headline ?: 'Verified Alumni IHI' }}</div>
                        </div>
                    </a>
                    <div class="text-right text-xs text-slate-500">
                        <div>Dipublikasikan</div>
                        <div class="font-semibold text-slate-800">{{ optional($post->published_at ?? $post->created_at)->translatedFormat('d F Y') }}</div>
                    </div>
                </div>
            @endif

            {{-- Cover Image --}}
            @if($post->cover_image_url)
                <div class="mt-8 rounded-3xl overflow-hidden border border-slate-200 bg-slate-100">
                    <img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" class="w-full max-h-[520px] object-cover">
                </div>
            @endif

            {{-- Body Content --}}
            <div class="mt-8 prose prose-slate max-w-none text-slate-700 leading-relaxed whitespace-pre-line text-base sm:text-lg">
                {{ $post->content }}
            </div>

            {{-- External Link / Hashtags --}}
            @if($post->external_url)
                <div class="mt-8 p-5 rounded-2xl bg-forest-50 border border-forest-200 flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-forest-800">Tautan Eksternal / Dokumentasi</div>
                        <div class="text-sm text-slate-600 truncate max-w-md">{{ $post->external_url }}</div>
                    </div>
                    <a href="{{ $post->external_url }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl bg-forest-800 text-white text-xs font-bold hover:bg-forest-700 transition shrink-0">
                        Kunjungi Tautan &rarr;
                    </a>
                </div>
            @endif

            @if(!empty($post->hashtags_json) && is_array($post->hashtags_json))
                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach($post->hashtags_json as $tag)
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold">#{{ ltrim($tag, '#') }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </article>
@endsection
