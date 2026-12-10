@extends('layouts.public-gallery')

@section('title', 'Explore Alumni Directory — Alumni Impact Gallery')

@section('content')
    <section class="bg-forest-50/70 border-b border-slate-200/80 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-[0.16em] text-sage-600">Direktori Publik</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-forest-900 mt-1">Explore Alumni Network</h1>
            <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl">
                Temukan alumni terverifikasi Institut Hijau Indonesia berdasarkan program, angkatan, provinsi, keahlian, dan rekam jejak kontribusi.
            </p>

            {{-- Filter Bar --}}
            <form method="GET" action="{{ route('public.explore') }}" class="mt-8 bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama, bio, atau keahlian..."
                           class="lg:col-span-2 px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-forest-700">

                    <input type="text" name="program" value="{{ request('program') }}" placeholder="Program (cth: Green Leadership)"
                           class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-forest-700">

                    <input type="text" name="batch" value="{{ request('batch') }}" placeholder="Angkatan (cth: 2026)"
                           class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-forest-700">

                    <select name="province" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-forest-700 bg-white">
                        <option value="">Semua Provinsi</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov }}" @selected(request('province') === $prov)>{{ $prov }}</option>
                        @endforeach
                    </select>

                    <select name="sort" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-forest-700 bg-white">
                        <option value="featured" @selected($sort === 'featured')>Featured Alumni</option>
                        <option value="most_published" @selected($sort === 'most_published')>Most Published</option>
                        <option value="recently_active" @selected($sort === 'recently_active')>Recently Active</option>
                        <option value="newest" @selected($sort === 'newest')>Newest Alumni</option>
                    </select>
                </div>

                <div class="mt-3 flex items-center justify-between">
                    <a href="{{ route('public.explore') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">Reset Filter</a>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-forest-800 text-white text-sm font-bold hover:bg-forest-700 transition">
                        Terapkan Pencarian
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 text-sm text-slate-600">
                Menampilkan <span class="font-bold text-slate-900">{{ $alumniList->total() }}</span> alumni terverifikasi
            </div>

            @if($alumniList->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500">
                    Tidak ada alumni yang sesuai dengan filter pencarian Anda.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($alumniList as $alumni)
                        @php
                            $slugOrId = $alumni->slug ?: $alumni->id;
                            $programs = is_array($alumni->programs_json) ? $alumni->programs_json : [];
                            $skills = is_array($alumni->skills_json) ? array_slice($alumni->skills_json, 0, 3) : [];
                        @endphp
                        <a href="{{ route('public.profile', $slugOrId) }}" class="group bg-white rounded-2xl border border-slate-200 p-6 hover:border-forest-600/50 hover:shadow-lg transition flex flex-col justify-between">
                            <div>
                                <div class="flex items-start gap-4">
                                    <img src="{{ $alumni->avatar_url ?: 'https://ui-avatars.com/api/?name='.urlencode($alumni->name).'&background=164E38&color=fff&size=128' }}"
                                         alt="{{ $alumni->name }}"
                                         class="w-14 h-14 rounded-2xl object-cover border border-slate-200 shrink-0">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <h3 class="text-base font-bold text-slate-900 group-hover:text-forest-800 truncate">{{ $alumni->name }}</h3>
                                            @if($alumni->is_featured)
                                                <span class="px-2 py-0.5 rounded-full bg-gold-100 text-gold-600 text-[10px] font-bold uppercase">Featured</span>
                                            @endif
                                        </div>
                                        <p class="text-xs font-semibold text-forest-700 truncate">{{ $alumni->headline ?: 'Verified Alumni IHI' }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $alumni->city ?: $alumni->province ?: 'Indonesia' }}</p>
                                    </div>
                                </div>

                                @if($alumni->bio)
                                    <p class="mt-4 text-sm text-slate-600 line-clamp-2">{{ $alumni->bio }}</p>
                                @endif

                                @if(!empty($skills))
                                    <div class="mt-4 flex flex-wrap gap-1.5">
                                        @foreach($skills as $skill)
                                            <span class="px-2.5 py-0.5 rounded-md bg-sage-50 text-sage-600 text-[11px] font-semibold">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            @php $firstItem = $programs[0] ?? null; @endphp
                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500">{{ is_array($firstItem) ? ($firstItem['program_name'] ?? 'Alumni IHI') : ($firstItem ?: 'Alumni IHI') }}</span>
                                <span class="font-bold text-forest-800">{{ $alumni->posts_count ?? 0 }} Karya &rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $alumniList->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
