@extends('layouts.network')

@section('title', 'Verifikasi Impact & Analitik — Admin Alumni Network')

@section('content')
<div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
    <div class="bg-white rounded-2xl border border-emerald-100 p-4"><div class="text-[10px] font-bold text-slate-400 uppercase">Verified Alumni</div><div class="text-2xl font-black text-slate-900 mt-1">{{ $institutionalStats['total_alumni'] }}</div></div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4"><div class="text-[10px] font-bold text-slate-400 uppercase">Menunggu Verifikasi</div><div class="text-2xl font-black text-amber-600 mt-1">{{ $institutionalStats['pending_reports'] }}</div></div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4"><div class="text-[10px] font-bold text-slate-400 uppercase">Impact Terverifikasi</div><div class="text-2xl font-black text-emerald-700 mt-1">{{ $institutionalStats['verified_reports'] }}</div></div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4"><div class="text-[10px] font-bold text-slate-400 uppercase">Peluang Aktif</div><div class="text-2xl font-black text-sky-700 mt-1">{{ $institutionalStats['total_opportunities'] }}</div></div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4 col-span-2 sm:col-span-1"><div class="text-[10px] font-bold text-slate-400 uppercase">Total Postingan</div><div class="text-2xl font-black text-slate-800 mt-1">{{ $institutionalStats['total_posts'] }}</div></div>
</div>

<div class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-4 shadow-2xs">
    <h1 class="text-lg font-black text-slate-900">Verification Center — Laporan Dampak Alumni</h1>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-400 uppercase text-[11px]">
                    <th class="py-2.5 pr-3">Kegiatan &amp; Lokasi</th>
                    <th class="py-2.5 px-3">Pelaksana</th>
                    <th class="py-2.5 px-3">Manfaat</th>
                    <th class="py-2.5 px-3">Status</th>
                    <th class="py-2.5 pl-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pendingReports as $rep)
                    <tr>
                        <td class="py-3 pr-3">
                            <div class="font-bold text-slate-900">{{ $rep->title }}</div>
                            <div class="text-[11px] text-slate-500">{{ $rep->city }}, {{ $rep->province }} &bull; {{ str_replace('_', ' ', $rep->category) }}</div>
                        </td>
                        <td class="py-3 px-3">{{ $rep->author?->name }}</td>
                        <td class="py-3 px-3">{{ number_format($rep->beneficiaries_count) }}</td>
                        <td class="py-3 px-3">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $rep->verification_status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($rep->verification_status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800') }}">{{ $rep->verification_status }}</span>
                        </td>
                        <td class="py-3 pl-3">
                            <div class="flex items-center gap-1.5">
                                <form action="{{ route('network.admin.verify', $rep) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="verify">
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white font-bold cursor-pointer">Verifikasi</button>
                                </form>
                                <form action="{{ route('network.admin.verify', $rep) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 font-bold cursor-pointer">Tolak</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-slate-400">Belum ada laporan dampak yang masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $pendingReports->links() }}</div>
</div>
@endsection
