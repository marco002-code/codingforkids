@extends('layouts.app')

@section('title', 'Sertifikat ' . $participant->student_name . ' - ' . $eventName)

@section('content')
<section class="py-10 sm:py-14">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-bold">
            <a href="{{ route('certificate.claim') }}" class="text-blue-950 hover:text-amber-600 transition-colors flex items-center gap-1">
                &larr; Klaim Kode Lain
            </a>
            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-900 border border-emerald-300 font-black">
                ✓ Tervalidasi Hadir
            </span>
        </div>

        <div class="cartoon-box bg-white overflow-hidden">
            <!-- Banner Header -->
            <div class="bg-gradient-to-r from-blue-950 via-blue-900 to-indigo-950 text-white p-6 sm:p-8 border-b-4 border-amber-400">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-amber-400 text-blue-950 text-[10px] font-black uppercase tracking-wider mb-2">
                            E-Sertifikat Siap Diunduh
                        </span>
                        <h1 class="font-display font-black text-2xl sm:text-3xl tracking-tight">
                            {{ $participant->student_name }}
                        </h1>
                        <p class="text-xs sm:text-sm text-amber-200 font-bold mt-1">
                            {{ $participant->school_name }} &bull; {{ $participant->session_label }}
                        </p>
                    </div>

                    <div class="bg-white/10 border border-white/20 rounded-2xl px-4 py-3 text-center shrink-0">
                        <span class="block text-[10px] uppercase tracking-wider text-slate-300 font-bold">No. Sertifikat</span>
                        <span class="font-mono font-black text-sm text-amber-300">365.{{ $participant->reg_code }}/PER/III.4.AU.201/O/2026</span>
                    </div>
                </div>
            </div>

            <!-- Certificate Preview Card -->
            <div class="p-6 sm:p-8 space-y-6">
                <div class="rounded-2xl border-2 border-amber-300 bg-amber-50/50 p-6 sm:p-8 text-center space-y-3">
                    <div class="flex items-center justify-center gap-3 mb-2">
                        <img src="{{ asset('images/logo-muhijunior-iss.png') }}" alt="Muhijunior ISS" class="h-10 w-auto object-contain">
                        <span class="w-px h-7 bg-slate-300"></span>
                        <img src="{{ asset('images/logo-smp-muh1.png') }}" alt="SMP Muh 1 Yogya" class="h-10 w-auto object-contain">
                    </div>

                    <span class="text-[11px] font-black uppercase tracking-widest text-amber-700 block">
                        Sertifikat Penghargaan Peserta
                    </span>
                    <h2 class="font-display font-black text-2xl sm:text-3xl text-blue-950 border-b-2 border-amber-400 inline-block pb-1 px-4">
                        {{ $participant->student_name }}
                    </h2>
                    <p class="text-xs sm:text-sm font-bold text-slate-700">
                        {{ $participant->school_name }}
                    </p>
                    <p class="text-xs text-slate-600 max-w-xl mx-auto leading-relaxed">
                        sebagai Peserta dalam agenda <strong>&ldquo;{{ $eventName }}&rdquo;</strong> yang diselenggarakan SMP Muhammadiyah 1 Yogyakarta pada <strong>{{ $eventDate }}</strong>.
                    </p>
                    <div class="pt-3 flex flex-col items-center">
                        <p class="text-[11px] text-slate-700 font-semibold leading-snug">
                            Mengetahui Kepala Sekolah<br>SMP Muhammadiyah 1 Yogyakarta
                        </p>
                        <div class="relative w-52 h-20 flex items-center justify-center my-1">
                            @if(file_exists(public_path('images/cap-sekolah.png')))
                                <img src="{{ asset('images/cap-sekolah.png') }}" alt="Cap Sekolah" class="absolute left-3 -top-2 h-24 w-auto object-contain opacity-90 pointer-events-none">
                            @endif
                            @if(file_exists(public_path('images/ttd-kepsek.png')))
                                <img src="{{ asset('images/ttd-kepsek.png') }}" alt="TTD Kepala Sekolah" class="relative z-10 h-14 w-auto object-contain ml-6 pointer-events-none">
                            @endif
                        </div>
                        <p class="text-xs font-extrabold text-blue-950">Suwahono, S.Pd.</p>
                        <p class="text-[11px] text-slate-600">NBM. 960.434</p>
                    </div>
                    <div class="pt-2 text-[11px] text-slate-500 font-medium">
                        Tercatat hadir pada: <strong>{{ $participant->attended_at ? $participant->attended_at->format('d M Y, H:i') . ' WIB' : $eventDate }}</strong>
                    </div>
                </div>

                <!-- Download PDF Action -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('certificate.download', $participant->reg_code) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-display font-black text-base rounded-2xl border-2 border-emerald-800 shadow-lg transition-all">
                        <span>⬇️ Unduh Sertifikat Resmi (PDF)</span>
                    </a>
                    <a href="{{ route('ticket.show', $participant->reg_code) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-4 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-2xl border border-slate-300 transition-colors">
                        <span>🎫 Lihat E-Ticket</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
