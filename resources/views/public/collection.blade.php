@extends('layouts.public-gallery')

@section('title', ($meta['title'] ?? 'Etalase Alumni') . ' — Alumni Impact Gallery')

@section('content')
    <section class="bg-forest-50/70 border-b border-slate-200/80 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-sage-600">Etalase Kontribusi</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-forest-900 mt-1">{{ $meta['title'] }}</h1>
            <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl">{{ $meta['subtitle'] }}</p>

            <form method="GET" class="mt-6 max-w-lg flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, deskripsi, atau kategori..."
                       class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:border-forest-700">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest-800 text-white text-sm font-bold hover:bg-forest-700 transition">
                    Cari
                </button>
            </form>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @if($items->isEmpty() && $verifiedActivities->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500">
                    Belum ada konten pada kategori {{ $meta['title'] }}.
                </div>
            @endif

            @if($items->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($items as $item)
                        <article class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden hover:shadow-lg transition flex flex-col justify-between">
                            <div>
                                @if($item->cover_image_url)
                                    <a href="{{ route('public.post.show', $item) }}" class="block aspect-[16/9] overflow-hidden bg-slate-100">
                                        <img src="{{ $item->cover_image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                    </a>
                                @else
                                    <a href="{{ route('public.post.show', $item) }}" class="block h-2.5 bg-gradient-to-r from-forest-800 to-sage-500"></a>
                                @endif
                                <div class="p-6">
                                    <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-forest-700 mb-2">
                                        <span class="px-2.5 py-0.5 rounded-full bg-forest-50">{{ strtoupper($item->post_type) }}</span>
                                        @if($item->is_featured)
                                            <span class="px-2 py-0.5 rounded-full bg-gold-100 text-gold-600">Featured</span>
                                        @endif
                                    </div>
                                    <h2 class="text-lg font-bold text-slate-900 leading-snug hover:text-forest-800">
                                        <a href="{{ route('public.post.show', $item) }}">
                                            {{ $item->title ?: Str::limit(strip_tags($item->content), 65) }}
                                        </a>
                                    </h2>
                                    <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ Str::limit(strip_tags($item->content), 140) }}</p>
                                </div>
                            </div>
                            <div class="px-6 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                <span class="font-semibold text-slate-800">{{ $item->author->name ?? 'Alumni IHI' }}</span>
                                <span>{{ optional($item->published_at ?? $item->created_at)->translatedFormat('d M Y') }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div>
                    {{ $items->links() }}
                </div>
            @endif

            @if($section === 'activities' && $verifiedActivities->isNotEmpty())
                <div>
                    <h2 class="text-2xl font-extrabold text-forest-900 mb-6">Kegiatan Lapangan Terverifikasi (Impact Map)</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($verifiedActivities as $act)
                            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between">
                                <div>
                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-forest-50 text-forest-800 text-[10px] font-bold uppercase tracking-wider mb-3">
                                        Verified Activity
                                    </span>
                                    <h3 class="text-base font-bold text-slate-900">{{ $act->title }}</h3>
                                    <p class="text-xs text-forest-700 font-semibold mt-1">
                                        {{ $act->city ? $act->city . ', ' : '' }}{{ $act->province }}
                                    </p>
                                    <p class="mt-3 text-sm text-slate-600 line-clamp-3">{{ $act->description }}</p>
                                </div>
                                <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                    <span class="font-semibold text-slate-800">{{ $act->author->name ?? 'Alumni IHI' }}</span>
                                    <span>{{ optional($act->activity_date)->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
