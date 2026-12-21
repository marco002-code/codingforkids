@extends('layouts.admin')

@section('title', 'List Cetak Sertifikat Peserta Hadir - Panel Panitia')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black bg-amber-50 text-amber-800 border border-amber-200 uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    OTOMATIS DARI PRESENSI HADIR
                </span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">List Cetak Sertifikat</h1>
            <p class="text-xs text-slate-500 mt-0.5">Daftar peserta yang sudah tercatat hadir di acara dan berhak mengunduh atau dicetakkan E-Sertifikat resmi (PDF).</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.attendance') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-300 shadow-xs transition-colors">
                <span>&larr; Kembali ke Presensi</span>
            </a>
            <a href="{{ route('certificate.claim') }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black rounded-xl shadow-xs transition-colors">
                <span>🎓 Halaman Klaim Publik &nearr;</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-black uppercase tracking-wider text-slate-400 block">Total Siap Sertifikat</span>
                <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $totalAttended }} Siswa</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                🎓
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-indigo-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-black uppercase tracking-wider text-indigo-500 block">{{ $s1Name }}</span>
                <span class="text-2xl font-black text-indigo-900 mt-1 block">{{ $s1Attended }} Hadir</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                ☀️
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-purple-200 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-black uppercase tracking-wider text-purple-500 block">{{ $s2Name }}</span>
                <span class="text-2xl font-black text-purple-900 mt-1 block">{{ $s2Attended }} Hadir</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                🌤️
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/90 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-1.5 bg-slate-100 p-1 rounded-xl">
            <a href="{{ route('admin.certificates', ['session' => '', 'search' => $search]) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ empty($sessionFilter) ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Semua Sesi
            </a>
            <a href="{{ route('admin.certificates', ['session' => '1', 'search' => $search]) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $sessionFilter === '1' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Sesi 1
            </a>
            <a href="{{ route('admin.certificates', ['session' => '2', 'search' => $search]) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $sessionFilter === '2' ? 'bg-purple-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Sesi 2
            </a>
        </div>

        <form method="GET" action="{{ route('admin.certificates') }}" class="flex items-center gap-2 w-full md:w-auto">
            <input type="hidden" name="session" value="{{ $sessionFilter }}">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode, nama siswa, sekolah..." class="w-full md:w-72 px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition-colors shrink-0">
                Cari
            </button>
            @if($search !== '')
                <a href="{{ route('admin.certificates', ['session' => $sessionFilter]) }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition-colors shrink-0">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Certificates Table -->
    <div class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900 text-base">Daftar Peserta Terrecord Hadir</h3>
            <span class="text-xs text-slate-400">Menampilkan <strong>{{ $participants->total() }} Peserta</strong></span>
        </div>

        @if($participants->isEmpty())
            <div class="p-12 text-center">
                <div class="text-4xl mb-2">🎓</div>
                <h4 class="font-extrabold text-slate-800 text-base">Belum Ada Peserta yang Tercatat Hadir</h4>
                <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                    Peserta yang sudah melakukan check-in pada menu <strong>Presensi Kehadiran</strong> akan otomatis masuk ke daftar cetak sertifikat ini.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-black text-slate-500 uppercase tracking-wider">
                            <th class="py-3.5 px-4 text-center w-12">No</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Kode Unik</th>
                            <th class="py-3.5 px-4">Nama Siswa &amp; Sekolah</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Sesi</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Waktu Hadir</th>
                            <th class="py-3.5 px-4 text-right whitespace-nowrap">Cetak / Unduh PDF</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-medium">
                        @foreach($participants as $index => $p)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-4 text-center text-slate-400 font-bold">
                                    {{ $participants->firstItem() + $index }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-300 font-mono font-black text-xs text-slate-900 tracking-widest">
                                        {{ $p->reg_code }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900 text-sm">{{ $p->student_name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $p->school_name }}</div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black {{ $p->session === '1' ? 'bg-indigo-50 text-indigo-700' : 'bg-purple-50 text-purple-700' }}">
                                        Sesi {{ $p->session }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-600 text-[11px]">
                                    {{ $p->attended_at ? $p->attended_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('certificate.show', $p->reg_code) }}" target="_blank" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-bold transition-colors">
                                            Pratinjau
                                        </a>
                                        <a href="{{ route('admin.certificates.download', $p) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow-xs transition-colors">
                                            <span>⬇️ Unduh PDF</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($participants->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $participants->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
