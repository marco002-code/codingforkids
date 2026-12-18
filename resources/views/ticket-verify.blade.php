@extends('layouts.app')

@section('title', 'Verifikasi E-Ticket ' . $participant->reg_code . ' - ' . $eventName)

@section('content')
@php
    $cleanWa = preg_replace('/[^0-9]/', '', $contactWhatsapp ?? '081234567890');
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $waHelpUrl = 'https://wa.me/' . $cleanWa . '?text=' . urlencode("Assalamu'alaikum Panitia, saya butuh bantuan membuka E-Ticket kode {$participant->reg_code} atas nama {$participant->student_name}.");
@endphp

<section class="py-10 sm:py-16">
    <div class="max-w-md mx-auto px-4 sm:px-6">

        <div class="mb-4 flex items-center justify-between text-xs font-bold">
            <a href="{{ route('participants.selected') }}" class="text-blue-950 hover:text-amber-600 transition-colors flex items-center gap-1">
                &larr; Kembali ke Daftar Peserta
            </a>
            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 font-mono font-black border border-slate-300">
                {{ $participant->reg_code }}
            </span>
        </div>

        <div class="cartoon-box bg-white p-6 sm:p-8 space-y-6">
            <!-- Lock Icon & Heading -->
            <div class="text-center space-y-2">
                <div class="w-16 h-16 rounded-2xl bg-amber-100 border-2 border-blue-950 text-blue-950 flex items-center justify-center text-3xl mx-auto shadow-xs">
                    🔒
                </div>
                <span class="inline-block px-3 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-100 text-blue-900 border border-blue-200">
                    Perlindungan Privasi Peserta
                </span>
                <h1 class="font-display font-black text-xl sm:text-2xl text-blue-950">
                    Verifikasi Akses E-Ticket
                </h1>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Untuk membuka E-Ticket atas nama <strong class="text-blue-950">{{ $participant->student_name }}</strong>, masukkan <strong>4 digit terakhir</strong> Nomor WhatsApp Orang Tua atau Nomor HP Siswa yang didaftarkan.
                </p>
            </div>

            <!-- Error Alert -->
            @if(session('pin_error'))
                <div class="p-3.5 rounded-xl bg-rose-50 border-2 border-rose-300 text-rose-900 text-xs font-bold flex items-start gap-2">
                    <span class="text-base leading-none">⚠️</span>
                    <span>{{ session('pin_error') }}</span>
                </div>
            @endif

            @if($errors->has('pin'))
                <div class="p-3.5 rounded-xl bg-rose-50 border-2 border-rose-300 text-rose-900 text-xs font-bold flex items-start gap-2">
                    <span class="text-base leading-none">⚠️</span>
                    <span>{{ $errors->first('pin') }}</span>
                </div>
            @endif

            <!-- Verification Form -->
            <form action="{{ route('ticket.verify', $participant->reg_code) }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="pin" class="block text-xs font-black text-blue-950 uppercase tracking-wider text-center mb-2">
                        4 Digit Terakhir No. HP Ortu / Siswa
                    </label>
                    <input
                        id="pin"
                        type="tel"
                        name="pin"
                        value="{{ old('pin') }}"
                        inputmode="numeric"
                        maxlength="4"
                        pattern="[0-9]{4}"
                        autocomplete="one-time-code"
                        autofocus
                        required
                        placeholder="••••"
                        class="w-full px-4 py-3.5 rounded-2xl border-2 border-blue-950 bg-slate-50 focus:bg-white text-center font-mono font-black text-2xl tracking-[0.5em] text-blue-950 focus:ring-4 focus:ring-amber-300 outline-none transition-all"
                    >
                    <span class="block text-[11px] text-slate-400 text-center mt-1.5">
                        Contoh: jika nomor HP <code>08123456<strong>7890</strong></code>, masukkan <strong>7890</strong>.
                    </span>
                </div>

                <button type="submit" class="w-full py-3.5 px-6 bg-blue-950 hover:bg-blue-900 text-white font-display font-black text-sm rounded-2xl border-2 border-blue-950 shadow-md transition-all cursor-pointer">
                    Buka E-Ticket &rarr;
                </button>
            </form>

            <!-- Help Footer -->
            <div class="pt-4 border-t border-slate-100 text-center space-y-2">
                <p class="text-[11px] text-slate-500">
                    Lupa nomor HP yang didaftarkan atau mengalami kendala?
                </p>
                <a href="{{ $waHelpUrl }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold transition-colors">
                    <span>💬 Hubungi Panitia via WhatsApp &nearr;</span>
                </a>
            </div>
        </div>

    </div>
</section>
@endsection
