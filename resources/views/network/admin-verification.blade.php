@extends('layouts.network')

@section('title', ($isSuperAdmin ? 'Management Platform (Super Admin)' : 'Moderasi & ACC (Admin Program)') . ' — Alumni Impact Network')

@section('content')
<!-- Top Role Header -->
<div class="bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 text-white rounded-3xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-md">
    <div>
        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ $isSuperAdmin ? 'bg-amber-400 text-slate-950' : 'bg-sky-400 text-slate-950' }}">
            {{ $isSuperAdmin ? 'Super Admin • Management & Monitoring Keseluruhan Platform' : 'Admin Program • Moderasi, ACC Dampak, Analisis & Teguran' }}
        </span>
        <h1 class="text-xl font-black mt-2">
            {{ $isSuperAdmin ? 'Pusat Kendali & Monitoring Alumni Platform' : 'Meja Moderasi, ACC Konten & Teguran Alumni' }}
        </h1>
    </div>
    <div class="flex flex-col sm:items-end gap-2">
        <div class="text-xs text-emerald-200 font-semibold">
            {{ now()->format('d M Y H:i') }} WIB
        </div>
        <form action="{{ route('network.admin.alumni.sync') }}" method="POST">
            @csrf
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-xs cursor-pointer transition shadow-sm">
                Sync Semua Alumni dari Program
            </button>
        </form>
    </div>
</div>

<!-- KPI Summary Strip -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
    <div class="bg-white rounded-2xl border border-emerald-100 p-4"><div class="text-[10px] font-bold text-slate-400 uppercase">Verified Alumni</div><div class="text-2xl font-black text-slate-900 mt-1">{{ $institutionalStats['total_alumni'] }}</div></div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4"><div class="text-[10px] font-bold text-slate-400 uppercase">Perlu ACC</div><div class="text-2xl font-black text-amber-600 mt-1">{{ $institutionalStats['pending_reports'] }}</div></div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4"><div class="text-[10px] font-bold text-slate-400 uppercase">Impact ACC</div><div class="text-2xl font-black text-emerald-700 mt-1">{{ $institutionalStats['verified_reports'] }}</div></div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4"><div class="text-[10px] font-bold text-slate-400 uppercase">Total Post</div><div class="text-2xl font-black text-slate-800 mt-1">{{ $institutionalStats['total_posts'] }}</div></div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4"><div class="text-[10px] font-bold text-slate-400 uppercase">Ditakedown</div><div class="text-2xl font-black text-rose-600 mt-1">{{ $institutionalStats['taken_down_posts'] }}</div></div>
    <div class="bg-white rounded-2xl border border-emerald-100 p-4"><div class="text-[10px] font-bold text-slate-400 uppercase">Teguran</div><div class="text-2xl font-black text-amber-700 mt-1">{{ $institutionalStats['total_warnings'] }}</div></div>
</div>

<!-- Separated Admin Menu Tabs -->
<div class="flex flex-wrap gap-2 bg-white p-1.5 rounded-2xl border border-emerald-100 shadow-2xs w-fit">
    @if($isSuperAdmin)
        <a href="{{ route('network.admin', ['tab' => 'overview']) }}" class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'overview' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' }}">Monitoring &amp; Keanggotaan (Super Admin)</a>
    @endif
    <a href="{{ route('network.admin', ['tab' => 'reports']) }}" class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'reports' ? 'bg-emerald-700 text-white' : 'text-slate-600 hover:bg-slate-50' }}">ACC Laporan Dampak ({{ $institutionalStats['pending_reports'] }})</a>
    <a href="{{ route('network.admin', ['tab' => 'moderation']) }}" class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'moderation' ? 'bg-rose-700 text-white' : 'text-slate-600 hover:bg-slate-50' }}">Tinjau &amp; Takedown Postingan</a>
    <a href="{{ route('network.admin', ['tab' => 'activity']) }}" class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'activity' ? 'bg-amber-600 text-white' : 'text-slate-600 hover:bg-slate-50' }}">Analisis Aktivitas &amp; Teguran</a>
</div>

@if($activeTab === 'overview' && $isSuperAdmin)
    <!-- TAB 1 (SUPER ADMIN ONLY): Platform-Wide Monitoring & Membership Management -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white rounded-3xl border border-emerald-100 p-6 space-y-3 shadow-2xs">
            <h2 class="text-sm font-black text-slate-900">Sebaran Alumni Per Provinsi</h2>
            <div class="space-y-2 text-xs">
                @forelse($provinceBreakdown as $pb)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50">
                        <span class="font-bold text-slate-800">{{ $pb->province }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-black text-[10px]">{{ $pb->total }} Alumni</span>
                    </div>
                @empty
                    <p class="text-slate-400">Belum ada data domisili provinsi.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-8 bg-white rounded-3xl border border-emerald-100 p-6 space-y-4 shadow-2xs">
            <h2 class="text-sm font-black text-slate-900">Manajemen Status Keanggotaan Alumni</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 uppercase text-[11px]">
                            <th class="py-2 pr-3">Alumni</th>
                            <th class="py-2 px-3">Impact Score</th>
                            <th class="py-2 px-3">Status Saat Ini</th>
                            <th class="py-2 pl-3">Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($alumniActivity as $al)
                            <tr>
                                <td class="py-2.5 pr-3">
                                    <div class="font-bold text-slate-900">{{ $al->name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $al->alumni_number }} &bull; {{ $al->email }}</div>
                                </td>
                                <td class="py-2.5 px-3 font-black text-emerald-700">{{ $al->impact_score }}</td>
                                <td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] font-extrabold uppercase">{{ str_replace('_', ' ', $al->membership_status) }}</span></td>
                                <td class="py-2.5 pl-3">
                                    <form action="{{ route('network.admin.alumni.status', $al) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        <select name="membership_status" class="px-2 py-1 rounded-lg border border-slate-200 text-[11px] bg-white">
                                            @foreach(['verified_alumni', 'under_review', 'alumni_inactive', 'suspended'] as $ms)
                                                <option value="{{ $ms }}" @selected($al->membership_status === $ms)>{{ strtoupper(str_replace('_', ' ', $ms)) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[11px] font-bold cursor-pointer">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@elseif($activeTab === 'moderation')
    <!-- TAB 2: Tinjau & Takedown Postingan User -->
    <div class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-4 shadow-2xs">
        <h2 class="text-base font-black text-slate-900">Moderasi &amp; Takedown Postingan Pengguna</h2>
        <div class="space-y-3">
            @forelse($recentPosts as $p)
                <div class="p-4 rounded-2xl border {{ $p->moderation_status === 'taken_down' ? 'bg-rose-50/60 border-rose-200' : 'bg-slate-50 border-slate-200/80' }} flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 text-[11px]">
                            <span class="font-black text-slate-900">{{ $p->author?->name }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-white border border-slate-200 font-bold uppercase text-[10px]">{{ $p->post_type }}</span>
                            <span class="px-2 py-0.5 rounded-full font-extrabold uppercase text-[10px] {{ $p->moderation_status === 'taken_down' ? 'bg-rose-600 text-white' : 'bg-emerald-100 text-emerald-800' }}">{{ $p->moderation_status }}</span>
                        </div>
                        @if($p->title)<div class="text-sm font-bold text-slate-900">{{ $p->title }}</div>@endif
                        <p class="text-xs text-slate-600">{{ \Illuminate\Support\Str::limit($p->content, 180) }}</p>
                        @if($p->moderation_reason)
                            <div class="text-[11px] text-rose-700 font-bold">Alasan Takedown: {{ $p->moderation_reason }} (oleh {{ $p->moderated_by }})</div>
                        @endif
                    </div>

                    <div class="shrink-0">
                        @if($p->moderation_status === 'published')
                            <form action="{{ route('network.admin.post.moderate', $p) }}" method="POST" class="flex flex-wrap items-center gap-2 text-xs">
                                @csrf
                                <input type="hidden" name="action" value="takedown">
                                <input type="text" name="reason" placeholder="Alasan diturunkan..." class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white">
                                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold cursor-pointer">Turunkan (Takedown)</button>
                            </form>
                        @else
                            <form action="{{ route('network.admin.post.moderate', $p) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="restore">
                                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold cursor-pointer">Pulihkan Postingan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">Belum ada postingan pengguna.</p>
            @endforelse
        </div>
    </div>

@elseif($activeTab === 'activity')
    <!-- TAB 3: Analisis Aktivitas & Teguran Alumni -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-3xl border border-emerald-100 p-6 space-y-4 shadow-2xs">
            <h2 class="text-base font-black text-slate-900">Analisis Aktivitas Alumni &amp; Kirim Teguran</h2>
            <div class="space-y-3">
                @foreach($alumniActivity as $al)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="text-sm font-black text-slate-900">{{ $al->name }} <span class="text-xs font-bold text-emerald-700">({{ $al->alumni_number }})</span></div>
                                <div class="text-[11px] text-slate-500">Post: <strong>{{ $al->posts_count }}</strong> &bull; Laporan Dampak: <strong>{{ $al->impact_reports_count }}</strong> &bull; Teguran: <strong class="{{ $al->warnings_count > 0 ? 'text-rose-600' : '' }}">{{ $al->warnings_count }}</strong> &bull; Score: <strong>{{ $al->impact_score }}</strong></div>
                            </div>
                        </div>
                        <form action="{{ route('network.admin.alumni.warn', $al) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-2 text-xs">
                            @csrf
                            <select name="severity" class="px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white font-bold">
                                <option value="ringan">Teguran Ringan</option>
                                <option value="sedang">Teguran Sedang</option>
                                <option value="berat">Teguran Berat</option>
                            </select>
                            <input type="text" name="reason" placeholder="Alasan teguran..." class="sm:col-span-2 px-3 py-1.5 rounded-xl border border-slate-200 bg-white" required>
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-extrabold cursor-pointer">Kirim Teguran</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-3xl border border-amber-200 p-6 space-y-3 shadow-2xs">
            <h2 class="text-base font-black text-slate-900">Riwayat Teguran Resmi</h2>
            <div class="space-y-2.5 text-xs">
                @forelse($recentWarnings as $w)
                    <div class="p-3 rounded-2xl bg-amber-50/70 border border-amber-200/80 space-y-1">
                        <div class="flex items-center justify-between">
                            <strong class="text-slate-900">{{ $w->alumni?->name }}</strong>
                            <span class="px-2 py-0.5 rounded-full bg-amber-200 text-amber-950 text-[10px] font-black uppercase">{{ $w->severity }}</span>
                        </div>
                        <div class="text-slate-700 font-semibold">{{ $w->reason }}</div>
                        <div class="text-[10px] text-slate-500">Oleh {{ $w->issued_by_name }} &bull; {{ $w->created_at->format('d M Y H:i') }}</div>
                    </div>
                @empty
                    <p class="text-slate-400">Belum ada teguran yang diterbitkan.</p>
                @endforelse
            </div>
        </div>
    </div>

@else
    <!-- TAB 4: ACC Laporan Dampak Alumni -->
    <div class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-4 shadow-2xs">
        <h2 class="text-base font-black text-slate-900">ACC &amp; Verifikasi Laporan Dampak Alumni</h2>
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
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white font-bold cursor-pointer">ACC / Verifikasi</button>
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
@endif
@endsection
