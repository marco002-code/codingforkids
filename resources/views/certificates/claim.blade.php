@extends('layouts.app')

@section('title', 'Klaim e-Sertifikat dan e-Modul Workshop - ' . $eventName)

@section('content')
@php
    $cleanWa = preg_replace('/[^0-9]/', '', $contactWhatsapp ?? '081234567890');
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $waHelpUrl = 'https://wa.me/' . $cleanWa . '?text=' . urlencode("Assalamu'alaikum Panitia, saya ingin menanyakan klaim sertifikat workshop {$eventName}.");
@endphp

<section class="py-10 sm:py-16">
    <div class="max-w-lg mx-auto px-4 sm:px-6">

        <div class="mb-4 flex items-center justify-between text-xs font-bold">
            <a href="{{ route('home') }}" class="text-blue-950 hover:text-amber-600 transition-colors flex items-center gap-1">
                &larr; Kembali ke Beranda
            </a>
            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-900 font-black border border-amber-300 text-[10px] uppercase tracking-wider">
                E-Sertifikat Resmi
            </span>
        </div>

        <div class="cartoon-box bg-white p-6 sm:p-8 space-y-6">
            <div class="text-center space-y-2">
                <div class="w-16 h-16 rounded-2xl bg-amber-100 border-2 border-blue-950 text-blue-950 flex items-center justify-center text-3xl mx-auto shadow-xs">
                    🎓
                </div>
                <span class="inline-block px-3 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-900 border border-emerald-300">
                    Khusus Peserta yang Hadir di Acara
                </span>
                <h1 class="font-display font-black text-2xl sm:text-3xl text-blue-950">
                    Klaim e-Sertifikat dan e-Modul Workshop
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Masukkan <strong>5 huruf kode unik pendaftaran</strong> Anda untuk mengunduh <strong>e-Modul</strong> dan <strong>e-Sertifikat</strong> resmi format <strong>PDF</strong> sesuai nama peserta.
                </p>
            </div>

            @if(session('claim_error'))
                <div class="p-4 rounded-xl bg-rose-50 border-2 border-rose-300 text-rose-900 text-xs font-bold flex items-start gap-2.5">
                    <span class="text-base leading-none">⚠️</span>
                    <span>{{ session('claim_error') }}</span>
                </div>
            @endif

            @if($errors->has('reg_code'))
                <div class="p-4 rounded-xl bg-rose-50 border-2 border-rose-300 text-rose-900 text-xs font-bold flex items-start gap-2.5">
                    <span class="text-base leading-none">⚠️</span>
                    <span>{{ $errors->first('reg_code') }}</span>
                </div>
            @endif

            <form action="{{ route('certificate.verify') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="reg_code" class="block text-xs font-black text-blue-950 uppercase tracking-wider text-center mb-2">
                        Kode Unik Pendaftaran (5 Huruf)
                    </label>
                    <input
                        id="reg_code"
                        type="text"
                        name="reg_code"
                        value="{{ old('reg_code', $prefillCode) }}"
                        maxlength="10"
                        autofocus
                        required
                        placeholder="CONTOH: VXCWU"
                        class="w-full px-4 py-3.5 rounded-2xl border-2 border-blue-950 bg-slate-50 focus:bg-white text-center font-mono font-black text-2xl uppercase tracking-[0.35em] text-blue-950 focus:ring-4 focus:ring-amber-300 outline-none transition-all"
                    >
                    <span class="block text-[11px] text-slate-400 text-center mt-1.5">
                        Kode unik tertera di halaman E-Ticket dan pesan WhatsApp konfirmasi.
                    </span>
                </div>

                <button type="submit" class="w-full py-3.5 px-6 bg-blue-950 hover:bg-blue-900 text-white font-display font-black text-sm sm:text-base rounded-2xl border-2 border-blue-950 shadow-md transition-all cursor-pointer">
                    Cek &amp; Klaim e-Sertifikat &amp; e-Modul &rarr;
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 text-center space-y-2">
                <p class="text-[11px] text-slate-500">
                    Lupa kode pendaftaran atau status kehadiran belum tercatat?
                </p>
                <a href="{{ $waHelpUrl }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold transition-colors">
                    <span>💬 Hubungi Panitia via WhatsApp &nearr;</span>
                </a>
            </div>
        </div>

    </div>
</section>
@endsection
