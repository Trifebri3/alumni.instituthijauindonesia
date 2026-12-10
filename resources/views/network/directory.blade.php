@extends('layouts.network')

@section('title', 'Alumni Directory — Alumni Impact Network')

@section('content')
<div class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-4 shadow-2xs">
    <div>
        <h1 class="text-lg font-black text-slate-900">Find Your Alumni Network</h1>
        <p class="text-xs text-slate-500">Temukan sesama alumni terverifikasi berdasarkan nama, wilayah, profesi, atau nomor alumni.</p>
    </div>

    <form method="GET" action="{{ route('network.directory') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, kota, profesi, atau ID alumni..." class="px-3.5 py-2.5 rounded-xl border border-slate-200">
        <select name="province" class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white">
            <option value="">Semua Provinsi</option>
            @foreach($provinces as $prov)
                <option value="{{ $prov }}" @selected(request('province') === $prov)>{{ $prov }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold cursor-pointer">Cari Alumni</button>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($alumniList as $item)
        <div class="bg-white rounded-3xl border border-emerald-100 p-5 flex flex-col justify-between gap-4 shadow-2xs">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <img src="{{ $item->avatar_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($item->name) . '&background=d1fae5&color=065f46' }}" class="w-12 h-12 rounded-2xl object-cover border border-emerald-100">
                    <div class="min-w-0">
                        <a href="{{ route('public.profile', $item->slug ?: $item->id) }}" class="text-sm font-black text-slate-900 hover:text-emerald-700 truncate block">{{ $item->name }}</a>
                        <div class="text-[11px] font-bold text-emerald-700">{{ $item->alumni_number }}</div>
                    </div>
                </div>
                <div class="text-xs text-slate-600">
                    <div><strong>{{ $item->profession ?: 'Verified Alumni' }}</strong> {{ $item->organization ? '• ' . $item->organization : '' }}</div>
                    <div class="text-slate-400 mt-0.5">{{ $item->city ? $item->city . ', ' . $item->province : 'Indonesia' }}</div>
                </div>
                <div class="flex flex-wrap gap-1">
                    @foreach(array_slice($item->programs_json ?? [], 0, 2) as $prog)
                        <span class="px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-800 text-[10px] font-bold">{{ is_array($prog) ? ($prog['program_name'] ?? 'Program IHI') : $prog }}</span>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                <a href="{{ route('public.profile', $item->slug ?: $item->id) }}" class="font-extrabold text-emerald-700 hover:underline">Portofolio &rarr;</a>
                @if($profile && $profile->id !== $item->id)
                    <form action="{{ route('network.follow', $item) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-xl font-bold cursor-pointer {{ in_array($item->id, $followingIds, true) ? 'bg-slate-100 text-slate-700' : 'bg-emerald-700 text-white' }}">
                            {{ in_array($item->id, $followingIds, true) ? 'Mengikuti' : 'Ikuti' }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="sm:col-span-2 lg:col-span-3 bg-white rounded-3xl border border-slate-200 p-8 text-center text-xs text-slate-400">Belum ada alumni ditemukan.</div>
    @endforelse
</div>

<div>{{ $alumniList->links() }}</div>
@endsection
