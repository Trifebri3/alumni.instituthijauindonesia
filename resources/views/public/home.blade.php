@extends('layouts.public-gallery')

@section('title', 'Alumni Impact Gallery — Institut Hijau Indonesia')

@section('content')
    {{-- A. HERO SECTION — Editorial Magazine Style with Wisuda Bersama Background --}}
    <section class="relative overflow-hidden bg-forest-900 pt-14 pb-16 sm:pt-20 sm:pb-24 border-b border-slate-200/70">
        {{-- Background Photo + Deep Forest Overlay --}}
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero-wisuda.jpg') }}" alt="Wisuda Bersama & Puncak YCFEST Institut Hijau Indonesia" class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-b from-forest-900/80 via-forest-900/70 to-forest-900/90"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-forest-50 text-xs font-bold uppercase tracking-[0.16em] mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Showcasing People &bull; Celebrating Achievements &bull; Inspiring Impact
                </div>

                <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-white leading-[1.08] drop-shadow-sm">
                    Every Alumni Has a Story
                    <span class="editorial-serif italic font-normal text-emerald-300">Worth Sharing.</span>
                </h1>

                <p class="mt-6 text-base sm:text-lg text-forest-100/90 max-w-2xl mx-auto leading-relaxed">
                    Jelajahi perjalanan inspiratif, prestasi nasional &amp; internasional, karya inovasi, serta kontribusi nyata alumni Institut Hijau Indonesia bagi masyarakat dan lingkungan.
                </p>

                {{-- Search Bar --}}
                <form action="{{ route('public.explore') }}" method="GET" class="mt-9 max-w-2xl mx-auto">
                    <div class="flex flex-col sm:flex-row gap-2.5 p-2 bg-white rounded-2xl shadow-xl shadow-black/20 border border-white/20">
                        <div class="flex-1 flex items-center px-3">
                            <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="q" placeholder="Cari nama alumni, program, keahlian, atau kota..." class="w-full px-3 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none bg-transparent">
                        </div>
                        <button type="submit" class="px-6 py-3 rounded-xl bg-forest-800 text-white text-sm font-bold hover:bg-forest-700 transition shadow-sm">
                            Explore Alumni
                        </button>
                    </div>
                </form>

                {{-- CTA Links --}}
                <div class="mt-6 flex flex-wrap items-center justify-center gap-4 text-sm">
                    <a href="{{ route('public.achievements') }}" class="font-semibold text-white hover:text-emerald-200 underline underline-offset-4">
                        Discover Achievements &rarr;
                    </a>
                    <span class="text-white/40">|</span>
                    <a href="{{ route('network.impact-map') }}" class="font-semibold text-emerald-200 hover:text-white">
                        Jelajahi National Impact Map &rarr;
                    </a>
                </div>
            </div>

            {{-- Ecosystem Stats --}}
            <div class="mt-14 max-w-4xl mx-auto grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 text-center shadow-sm">
                    <div class="text-2xl sm:text-3xl font-extrabold text-forest-900">{{ number_format($stats['alumni']) }}</div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-sage-600 mt-1">Verified Alumni</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 text-center shadow-sm">
                    <div class="text-2xl sm:text-3xl font-extrabold text-forest-900">{{ number_format($stats['stories']) }}</div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-sage-600 mt-1">Stories &amp; Articles</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 text-center shadow-sm">
                    <div class="text-2xl sm:text-3xl font-extrabold text-forest-900">{{ number_format($stats['projects']) }}</div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-sage-600 mt-1">Projects &amp; Karya</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 text-center shadow-sm">
                    <div class="text-2xl sm:text-3xl font-extrabold text-forest-900">{{ number_format($stats['achievements']) }}</div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-sage-600 mt-1">Achievements</div>
                </div>
            </div>
        </div>
    </section>

    {{-- B. FEATURED ALUMNI --}}
    <section class="py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.16em] text-sage-600">Etalase Tokoh</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-forest-900 mt-1">Featured Alumni</h2>
                    <p class="text-sm text-slate-600 mt-1">Profil alumni pilihan dengan rekam jejak kontribusi, inovasi, dan kepemimpinan hijau.</p>
                </div>
                <a href="{{ route('public.explore') }}" class="text-sm font-bold text-forest-800 hover:text-forest-700 whitespace-nowrap">
                    Lihat Semua Alumni &rarr;
                </a>
            </div>

            @if($featuredAlumni->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                    Belum ada profil alumni terverifikasi yang dipublikasikan.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($featuredAlumni as $alumni)
                        @php
                            $slugOrId = $alumni->slug ?: $alumni->id;
                            $programs = is_array($alumni->programs_json) ? $alumni->programs_json : [];
                            $firstItem = $programs[0] ?? null;
                            $firstProgram = is_array($firstItem) ? ($firstItem['program_name'] ?? 'Alumni IHI') : ($firstItem ?: 'Alumni IHI');
                            $batch = is_array($firstItem) ? ($firstItem['batch'] ?? null) : null;
                        @endphp
                        <a href="{{ route('public.profile', $slugOrId) }}" class="group bg-white rounded-2xl border border-slate-200/90 p-6 hover:border-forest-500/50 hover:shadow-xl hover:shadow-forest-900/5 transition flex flex-col justify-between">
                            <div>
                                <div class="flex items-start gap-4">
                                    <img src="{{ $alumni->avatar_url ?: 'https://ui-avatars.com/api/?name='.urlencode($alumni->name).'&background=164E38&color=fff&size=128' }}"
                                         alt="{{ $alumni->name }}"
                                         class="w-16 h-16 rounded-2xl object-cover border border-slate-200 shrink-0">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <h3 class="text-base font-bold text-slate-900 group-hover:text-forest-800 truncate">{{ $alumni->name }}</h3>
                                            @if($alumni->is_featured)
                                                <span class="px-2 py-0.5 rounded-full bg-gold-100 text-gold-600 text-[10px] font-bold uppercase tracking-wider">Featured</span>
                                            @endif
                                        </div>
                                        <p class="text-xs font-semibold text-forest-700 mt-0.5 truncate">{{ $alumni->headline ?: 'Environmental & Social Changemaker' }}</p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $firstProgram }}@if($batch) &bull; Angkatan {{ $batch }}@endif
                                        </p>
                                    </div>
                                </div>

                                @if($alumni->bio)
                                    <p class="mt-4 text-sm text-slate-600 line-clamp-2 leading-relaxed">
                                        {{ $alumni->bio }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-medium">
                                    {{ $alumni->city ?: $alumni->province ?: 'Indonesia' }}
                                </span>
                                <span class="inline-flex items-center gap-1 font-bold text-forest-800">
                                    {{ $alumni->posts_count ?? 0 }} Karya &bull; Portofolio &rarr;
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- C. LATEST ALUMNI STORIES --}}
    <section class="py-16 bg-sage-50/70 border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.16em] text-sage-600">Editorial &amp; Cerita</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-forest-900 mt-1">Latest Alumni Stories</h2>
                    <p class="text-sm text-slate-600 mt-1">Artikel, opini, dokumentasi kegiatan lapangan, dan refleksi perjalanan alumni.</p>
                </div>
                <a href="{{ route('public.stories') }}" class="text-sm font-bold text-forest-800 hover:text-forest-700 whitespace-nowrap">
                    Semua Stories &rarr;
                </a>
            </div>

            @if($latestStories->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                    Belum ada cerita atau artikel alumni yang dipublikasikan.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($latestStories as $story)
                        <article class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden hover:shadow-lg transition flex flex-col justify-between">
                            <div>
                                @if($story->cover_image_url)
                                    <a href="{{ route('public.post.show', $story) }}" class="block aspect-[16/9] overflow-hidden bg-slate-100">
                                        <img src="{{ $story->cover_image_url }}" alt="{{ $story->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                    </a>
                                @else
                                    <a href="{{ route('public.post.show', $story) }}" class="block h-3 bg-gradient-to-r from-forest-800 to-sage-500"></a>
                                @endif
                                <div class="p-6">
                                    <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-forest-700 mb-2.5">
                                        <span class="px-2.5 py-0.5 rounded-full bg-forest-50">{{ strtoupper($story->post_type) }}</span>
                                        @if($story->category)
                                            <span class="text-slate-400">&bull;</span>
                                            <span class="text-slate-600">{{ $story->category }}</span>
                                        @endif
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 leading-snug hover:text-forest-800">
                                        <a href="{{ route('public.post.show', $story) }}">
                                            {{ $story->title ?: Str::limit(strip_tags($story->content), 65) }}
                                        </a>
                                    </h3>
                                    <p class="mt-2.5 text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                        {{ Str::limit(strip_tags($story->content), 140) }}
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                <span class="font-semibold text-slate-800">{{ $story->author->name ?? 'Alumni IHI' }}</span>
                                <span>{{ optional($story->published_at ?? $story->created_at)->translatedFormat('d M Y') }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- D & E. ACHIEVEMENTS & PROJECTS SHOWCASE --}}
    <section class="py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            {{-- Achievements --}}
            <div>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-gold-600">Rekognisi &amp; Prestasi</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-forest-900 mt-1">Achievements &amp; Recognition</h2>
                    </div>
                    <a href="{{ route('public.achievements') }}" class="text-sm font-bold text-forest-800 hover:text-forest-700">
                        Semua Prestasi &rarr;
                    </a>
                </div>

                @if($achievements->isEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                        Belum ada publikasi prestasi alumni.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach($achievements as $item)
                            <a href="{{ route('public.post.show', $item) }}" class="bg-white rounded-2xl border border-slate-200/90 p-5 hover:border-gold-500/60 hover:shadow-md transition flex flex-col justify-between">
                                <div>
                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-gold-100 text-gold-600 text-[10px] font-bold uppercase tracking-wider mb-3">
                                        Achievement
                                    </span>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug line-clamp-2">{{ $item->title ?: 'Pencapaian Alumni' }}</h3>
                                    <p class="mt-2 text-xs text-slate-600 line-clamp-3">{{ Str::limit(strip_tags($item->content), 110) }}</p>
                                </div>
                                <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-semibold text-forest-800">
                                    {{ $item->author->name ?? 'Alumni IHI' }}
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Projects & Initiatives --}}
            <div>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-sage-600">Karya &amp; Inisiatif</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-forest-900 mt-1">Alumni Projects &amp; Innovations</h2>
                    </div>
                    <a href="{{ route('public.projects') }}" class="text-sm font-bold text-forest-800 hover:text-forest-700">
                        Semua Proyek &rarr;
                    </a>
                </div>

                @if($projects->isEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                        Belum ada proyek atau inovasi alumni yang dipublikasikan.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach($projects as $project)
                            <a href="{{ route('public.post.show', $project) }}" class="bg-white rounded-2xl border border-slate-200/90 p-5 hover:border-forest-500/60 hover:shadow-md transition flex flex-col justify-between">
                                <div>
                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-forest-50 text-forest-800 text-[10px] font-bold uppercase tracking-wider mb-3">
                                        {{ strtoupper($project->post_type) }}
                                    </span>
                                    <h3 class="font-bold text-slate-900 text-base leading-snug line-clamp-2">{{ $project->title ?: 'Proyek Inisiatif' }}</h3>
                                    <p class="mt-2 text-xs text-slate-600 line-clamp-3">{{ Str::limit(strip_tags($project->content), 110) }}</p>
                                </div>
                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                    <span class="font-semibold text-slate-800">{{ $project->author->name ?? 'Alumni IHI' }}</span>
                                    <span>{{ $project->location ?: 'Indonesia' }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- F. NATIONAL IMPACT MAP CALLOUT --}}
    <section class="pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-forest-900 text-white p-8 sm:p-12 lg:p-14 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 shadow-xl">
                <div class="max-w-2xl">
                    <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-forest-100 text-xs font-bold uppercase tracking-wider mb-4">
                        National Alumni Impact Map
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                        Memetakan Kontribusi Nyata Alumni dari Sabang sampai Merauke.
                    </h2>
                    <p class="mt-4 text-sm sm:text-base text-forest-100/85 leading-relaxed">
                        Telusuri sebaran alumni, aksi lingkungan, pemberdayaan masyarakat, dan proyek inovasi berdasarkan provinsi serta kabupaten/kota di seluruh Indonesia.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ route('network.impact-map') }}" class="px-6 py-3.5 rounded-xl bg-white text-forest-900 font-bold text-sm hover:bg-forest-50 transition shadow-sm text-center">
                        Buka Peta Dampak Nasional &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
