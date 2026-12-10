@extends('layouts.public-gallery')

@section('title', $alumni->name . ' — Alumni Impact Portfolio')

@section('content')
    @php
        $programs = is_array($alumni->programs_json) ? $alumni->programs_json : [];
        $skills = is_array($alumni->skills_json) ? $alumni->skills_json : [];
        $posts = $alumni->posts ?? collect();
        $achievements = $posts->where('post_type', 'achievement');
        $projects = $posts->whereIn('post_type', ['project', 'innovation']);
        $articles = $posts->whereIn('post_type', ['article', 'general']);
        $activities = $posts->whereIn('post_type', ['activity', 'research']);
    @endphp

    {{-- Portfolio Hero Header --}}
    <section class="bg-gradient-to-b from-forest-900 to-forest-800 text-white py-14 sm:py-18">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-start md:items-center gap-7">
                <img src="{{ $alumni->avatar_url ?: 'https://ui-avatars.com/api/?name='.urlencode($alumni->name).'&background=2E6F52&color=fff&size=256' }}"
                     alt="{{ $alumni->name }}"
                     class="w-24 h-24 sm:w-32 sm:h-32 rounded-3xl object-cover border-4 border-white/20 shadow-xl shrink-0">

                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="px-3 py-1 rounded-full bg-white/15 text-forest-100 text-[11px] font-bold uppercase tracking-wider">
                            Verified Alumni IHI
                        </span>
                        @if($alumni->is_featured)
                            <span class="px-3 py-1 rounded-full bg-gold-500 text-white text-[11px] font-bold uppercase tracking-wider">
                                Featured Alumni
                            </span>
                        @endif
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">{{ $alumni->name }}</h1>
                    <p class="mt-1.5 text-base sm:text-lg text-forest-100/90 font-medium">
                        {{ $alumni->headline ?: 'Environmental & Sustainability Changemaker' }}
                    </p>

                    <div class="mt-4 flex flex-wrap items-center gap-4 text-xs sm:text-sm text-forest-100/80">
                        @if($alumni->city || $alumni->province)
                            <span>{{ $alumni->city ? $alumni->city . ', ' : '' }}{{ $alumni->province }}</span>
                        @endif
                        @if($alumni->organization || $alumni->profession)
                            <span>&bull; {{ $alumni->profession ? $alumni->profession . ($alumni->organization ? ' di ' : '') : '' }}{{ $alumni->organization }}</span>
                        @endif
                    </div>
                </div>

                {{-- Portfolio Stats --}}
                <div class="grid grid-cols-3 gap-3 w-full md:w-auto shrink-0">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-4 py-3 text-center border border-white/10">
                        <div class="text-xl font-extrabold">{{ $articles->count() }}</div>
                        <div class="text-[11px] text-forest-100/80 uppercase tracking-wider">Stories</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-4 py-3 text-center border border-white/10">
                        <div class="text-xl font-extrabold">{{ $projects->count() }}</div>
                        <div class="text-[11px] text-forest-100/80 uppercase tracking-wider">Projects</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-4 py-3 text-center border border-white/10">
                        <div class="text-xl font-extrabold">{{ $achievements->count() }}</div>
                        <div class="text-[11px] text-forest-100/80 uppercase tracking-wider">Awards</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Portfolio Body --}}
    <section class="py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Sidebar: About, Programs, Emblems, Skills --}}
            <aside class="space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-sage-600 mb-3">About Me</h2>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        {{ $alumni->bio ?: 'Alumni aktif Institut Hijau Indonesia yang berkomitmen pada pembangunan berkelanjutan dan pemberdayaan masyarakat.' }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-sage-600 mb-3">Program History &amp; Emblems</h2>
                    @php $emblems = collect($alumni->emblems_json ?? []); @endphp
                    @if(empty($programs) && $emblems->isEmpty())
                        <p class="text-sm text-slate-500">Anggota Terverifikasi Institut Hijau Indonesia.</p>
                    @else
                        <div class="space-y-2.5">
                            @foreach($programs as $prog)
                                <div class="p-3 rounded-xl bg-forest-50 border border-forest-100">
                                    <div class="text-sm font-bold text-forest-900">{{ is_array($prog) ? ($prog['program_name'] ?? 'Program IHI') : $prog }}</div>
                                    <div class="flex flex-wrap items-center gap-2 mt-1">
                                        @if(is_array($prog) && !empty($prog['nomor_induk']))
                                            <span class="px-2 py-0.5 rounded bg-white border border-forest-200 font-mono text-[11px] font-bold text-forest-800">NIP: {{ $prog['nomor_induk'] }}</span>
                                        @endif
                                        @if(is_array($prog) && !empty($prog['batch']))
                                            <span class="text-xs text-forest-700">Angkatan {{ $prog['batch'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                            @foreach($emblems as $emblem)
                                <div class="p-3 rounded-xl bg-gold-100/60 border border-gold-500/20">
                                    <div class="text-xs font-bold text-gold-600">{{ is_array($emblem) ? ($emblem['name'] ?? 'Emblem') : ($emblem->name ?? $emblem) }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if(!empty($skills))
                    <div class="bg-white rounded-2xl border border-slate-200 p-6">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-sage-600 mb-3">Skills &amp; Expertise</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($skills as $skill)
                                <span class="px-3 py-1 rounded-lg bg-sage-50 text-sage-600 text-xs font-semibold">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>

            {{-- Main Column: Showcase Feed --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                    <h2 class="text-xl font-extrabold text-forest-900">Portofolio &amp; Publikasi Karya</h2>
                    <span class="text-xs font-semibold text-slate-500">{{ $posts->count() }} Publikasi</span>
                </div>

                @if($posts->isEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                        Alumni ini belum mempublikasikan karya atau cerita di etalase publik.
                    </div>
                @else
                    <div class="space-y-5">
                        @foreach($posts as $post)
                            <article class="bg-white rounded-2xl border border-slate-200 p-6 hover:border-forest-500/40 hover:shadow-md transition">
                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <span class="px-2.5 py-0.5 rounded-full bg-forest-50 text-forest-800 text-[11px] font-bold uppercase tracking-wider">
                                        {{ strtoupper($post->post_type) }}
                                    </span>
                                    <span class="text-xs text-slate-500">{{ optional($post->published_at ?? $post->created_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="text-lg font-bold text-slate-900 hover:text-forest-800">
                                    <a href="{{ route('public.post.show', $post) }}">
                                        {{ $post->title ?: Str::limit(strip_tags($post->content), 75) }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ Str::limit(strip_tags($post->content), 180) }}
                                </p>
                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                    <span class="text-slate-500">{{ $post->location ?: $post->category ?: 'Institut Hijau Indonesia' }}</span>
                                    <a href="{{ route('public.post.show', $post) }}" class="font-bold text-forest-800 hover:text-forest-700">
                                        Baca Selengkapnya &rarr;
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
