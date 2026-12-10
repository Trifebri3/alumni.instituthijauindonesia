@extends('layouts.network')

@section('title', 'Regional & Thematic Chapters — Alumni Impact Network')

@section('content')
<div class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-2 shadow-2xs">
    <h1 class="text-lg font-black text-slate-900">Regional &amp; Thematic Alumni Chapters</h1>
    <p class="text-xs text-slate-500">Bergabunglah dengan komunitas alumni berdasarkan wilayah domisili maupun bidang keahlian isu lingkungan &amp; sosial.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($chapters as $ch)
        @php $joined = in_array($ch->id, $joinedIds, true); @endphp
        <div class="bg-white rounded-3xl border border-emerald-100 p-5 flex flex-col justify-between gap-4 shadow-2xs">
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $ch->chapter_type === 'regional' ? 'bg-emerald-50 text-emerald-800' : 'bg-sky-50 text-sky-800' }}">
                        {{ $ch->chapter_type }}
                    </span>
                    <span class="text-xs font-bold text-slate-400">{{ $ch->members_count }} Anggota</span>
                </div>
                <h2 class="text-base font-black text-slate-900">{{ $ch->name }}</h2>
                <div class="text-xs font-semibold text-emerald-700">{{ $ch->region_or_topic }}</div>
                <p class="text-xs text-slate-600 leading-relaxed">{{ $ch->description }}</p>
            </div>
            <form action="{{ route('network.chapters.toggle', $ch) }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-extrabold cursor-pointer transition {{ $joined ? 'bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-700' : 'bg-emerald-700 hover:bg-emerald-800 text-white' }}">
                    {{ $joined ? 'Sudah Bergabung (Keluar)' : 'Gabung Chapter' }}
                </button>
            </form>
        </div>
    @endforeach
</div>
@endsection
