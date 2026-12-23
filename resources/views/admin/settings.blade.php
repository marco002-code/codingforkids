@extends('layouts.admin')

@section('title', 'Pengaturan Acara, Sesi & Stack Materi - Panitia Event')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pengaturan Workshop &amp; Sesi</h1>
            <p class="text-xs text-slate-500 mt-1">Konfigurasi tanggal kegiatan, jam dan kuota per sesi (90 siswa/sesi), serta susunan stack materi rundown.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}#rundown" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-300 shadow-xs transition-colors">
                <span>Pratinjau di Web Publik &rarr;</span>
            </a>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
        <a href="{{ route('admin.settings', ['tab' => 'event']) }}" class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeTab === 'event' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <span>📅 Tanggal &amp; Acara</span>
        </a>

        <a href="{{ route('admin.settings', ['tab' => 'sessions']) }}" class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeTab === 'sessions' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>⏰ Jam &amp; Kuota Sesi</span>
        </a>

        <a href="{{ route('admin.settings', ['tab' => 'rundown']) }}" class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeTab === 'rundown' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            <span>📚 Stack Materi Sesi (Rundown)</span>
        </a>

        <a href="{{ route('admin.settings', ['tab' => 'whatsapp']) }}" class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeTab === 'whatsapp' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            <span>💬 Grup &amp; Hotline WhatsApp</span>
        </a>
    </div>

    <!-- Read-Only Notice for Panitia Role -->
    @if(Auth::user()->isPanitia())
        <style>
            /* Kunci tampilan seluruh field read-only untuk panitia dengan latar abu-abu tegas & kursor tidak bisa diklik */
            input:disabled,
            select:disabled,
            textarea:disabled,
            fieldset:disabled input,
            fieldset:disabled select,
            fieldset:disabled textarea {
                background-color: #f1f5f9 !important; /* bg-slate-100 */
                color: #475569 !important;            /* text-slate-600 */
                border-color: #cbd5e1 !important;     /* border-slate-300 */
                cursor: not-allowed !important;
                pointer-events: none !important;
                user-select: none !important;
                box-shadow: none !important;
                -webkit-text-fill-color: #475569 !important;
            }

            fieldset:disabled {
                cursor: not-allowed !important;
            }

            fieldset:disabled label,
            fieldset:disabled .relative {
                cursor: not-allowed !important;
            }
        </style>

        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs shadow-xs flex items-center gap-3">
            <span class="text-2xl shrink-0">🔒</span>
            <div>
                <strong class="font-extrabold text-amber-950 block text-sm">Mode Baca Saja (Read-Only) — Tingkat Akses Panitia</strong>
                <p class="text-amber-800 mt-0.5 leading-relaxed">
                    Anda masuk ke sistem dengan tingkat peran <strong>Panitia</strong>. Anda memiliki hak akses penuh untuk meninjau seluruh data konfigurasi acara, jam &amp; kuota sesi, susunan stack materi rundown, dan pengaturan grup WhatsApp. Seluruh isian form telah <strong>dikunci abu-abu (disabled)</strong> dan tidak dapat diklik atau diubah. Hak akses simpan konfigurasi hanya dimiliki oleh <strong>Administrator</strong>.
                </p>
            </div>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- TAB 1: PENGATURAN TANGGAL & ACARA -->
    <!-- ===================================================================== -->
    @if($activeTab === 'event')
    <form action="{{ route('admin.settings.update') }}" method="POST" class="max-w-4xl space-y-6">
        @csrf
        <input type="hidden" name="redirect_tab" value="event">

        <!-- Hidden Keep Session Values from Current Settings -->
        <input type="hidden" name="session_1_name" value="{{ $settings['session_1_name']->value ?? 'Sesi 1 (Pagi)' }}">
        <input type="hidden" name="session_1_time" value="{{ $settings['session_1_time']->value ?? '07:30 – 10:00 WIB' }}">
        <input type="hidden" name="session_1_quota" value="{{ $settings['session_1_quota']->value ?? 90 }}">
        <input type="hidden" name="session_1_waitlist_quota" value="{{ $settings['session_1_waitlist_quota']->value ?? 30 }}">
        <input type="hidden" name="session_2_name" value="{{ $settings['session_2_name']->value ?? 'Sesi 2 (Siang)' }}">
        <input type="hidden" name="session_2_time" value="{{ $settings['session_2_time']->value ?? '10:30 – 12:00 WIB' }}">
        <input type="hidden" name="session_2_quota" value="{{ $settings['session_2_quota']->value ?? 90 }}">
        <input type="hidden" name="session_2_waitlist_quota" value="{{ $settings['session_2_waitlist_quota']->value ?? 30 }}">

        <fieldset @disabled(Auth::user()->isPanitia()) class="space-y-6">
        <!-- Tanggal Pelaksanaan & Status Sistem -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <span class="text-xs font-black text-indigo-600 uppercase tracking-widest">WAKTU &amp; STATUS SISTEM</span>
                    <h3 class="font-extrabold text-slate-900 text-base mt-0.5">Tanggal Pelaksanaan &amp; Kontrol Pendaftaran</h3>
                </div>
                @if(Auth::user()->isPanitia())
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-500 border border-slate-200">
                        🔒 Terkunci (Read Only)
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pelaksanaan Kegiatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="event_date" value="{{ old('event_date', $settings['event_date']->value ?? 'Senin, 21 Desember 2026') }}" @disabled(Auth::user()->isPanitia()) required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <span class="text-[11px] text-slate-400 mt-1 block">Teks tanggal ini akan tampil di seluruh banner, e-ticket, dan halaman pengumuman (Contoh: <strong>Senin, 21 Desember 2026</strong>).</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status Pendaftaran Global <span class="text-rose-500">*</span></label>
                    <select name="registration_status" @disabled(Auth::user()->isPanitia()) required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-bold focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                        <option value="OPEN" {{ ($settings['registration_status']->value ?? 'OPEN') === 'OPEN' ? 'selected' : '' }}>🟢 DIBUKA (OPEN)</option>
                        <option value="CLOSED" {{ ($settings['registration_status']->value ?? 'OPEN') === 'CLOSED' ? 'selected' : '' }}>🔴 DITUTUP (CLOSED)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Publikasi Daftar Peserta Terpilih <span class="text-rose-500">*</span></label>
                    <select name="publish_selected_participants" @disabled(Auth::user()->isPanitia()) required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-bold focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                        <option value="0" {{ ($settings['publish_selected_participants']->value ?? '0') == '0' ? 'selected' : '' }}>⏳ Draf / Proses Validasi (Tampil pemberitahuan verifikasi)</option>
                        <option value="1" {{ ($settings['publish_selected_participants']->value ?? '0') == '1' ? 'selected' : '' }}>🟢 Sudah Rilis (Tampilkan tabel resmi peserta terpilih)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Detail Informasi Acara -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <span class="text-xs font-black text-indigo-600 uppercase tracking-widest">INFORMASI ACARA</span>
                    <h3 class="font-extrabold text-slate-900 text-base mt-0.5">Nama Kegiatan &amp; Lokasi Laboratorium</h3>
                </div>
                @if(Auth::user()->isPanitia())
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-500 border border-slate-200">
                        🔒 Terkunci (Read Only)
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kegiatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="event_name" value="{{ old('event_name', $settings['event_name']->value ?? 'Coding for Kids and A.I. for Learning') }}" @disabled(Auth::user()->isPanitia()) required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tagline / Headline</label>
                    <input type="text" name="event_tagline" value="{{ old('event_tagline', $settings['event_tagline']->value ?? 'Belajar Block Programming, Pemanfaatan A.I. & Keamanan Digital') }}" @disabled(Auth::user()->isPanitia()) class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sub Headline</label>
                    <input type="text" name="event_subtitle" value="{{ old('event_subtitle', $settings['event_subtitle']->value ?? 'Khusus Siswa SD Kelas 6 &bull; 100% Gratis') }}" @disabled(Auth::user()->isPanitia()) class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Acara Aktif <span class="text-rose-500">*</span></label>
                    <input type="text" name="event_year" value="{{ old('event_year', $settings['event_year']->value ?? '2026') }}" maxlength="4" @disabled(Auth::user()->isPanitia()) required placeholder="Contoh: 2027" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-black font-mono text-indigo-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <span class="text-[11px] text-slate-400 mt-1 block">Pendaftar baru otomatis masuk ke tahun aktif ini. Data tahun sebelumnya tetap tersimpan di Arsip.</span>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Kegiatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="event_location" value="{{ old('event_location', $settings['event_location']->value ?? 'Lab TIK 1 & Lab TIK 3 Lantai 3 Gedung Selatan, SMP Muhammadiyah 1 Yogyakarta') }}" @disabled(Auth::user()->isPanitia()) required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>
        </div>

        <!-- Data Induk Sekolah, Kepala Sekolah & Penomoran Sertifikat -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <span class="text-xs font-black text-amber-600 uppercase tracking-widest">DATA INDUK &amp; SERTIFIKAT</span>
                    <h3 class="font-extrabold text-slate-900 text-base mt-0.5">Penandatangan Kepala Sekolah &amp; Format Nomor Sertifikat</h3>
                </div>
                @if(Auth::user()->isPanitia())
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-500 border border-slate-200">
                        🔒 Terkunci (Read Only)
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Format Nomor Sertifikat</label>
                    <input type="text" name="cert_number_format" value="{{ old('cert_number_format', $settings['cert_number_format']->value ?? '365.{code}/PER/III.4.AU.201/O/{year}') }}" @disabled(Auth::user()->isPanitia()) placeholder="365.{code}/PER/III.4.AU.201/O/{year}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono font-bold text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <span class="text-[11px] text-slate-400 mt-1 block">Gunakan placeholder <code>{code}</code> untuk kode unik peserta dan <code>{year}</code> untuk tahun acara.</span>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Materi pada Sertifikat</label>
                    <input type="text" name="cert_subtitle" value="{{ old('cert_subtitle', $settings['cert_subtitle']->value ?? 'Belajar Block Programming, Pemanfaatan A.I. & Keamanan Digital untuk Siswa SD') }}" @disabled(Auth::user()->isPanitia()) class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Sekolah Penyelenggara</label>
                    <input type="text" name="school_name" value="{{ old('school_name', $settings['school_name']->value ?? 'SMP Muhammadiyah 1 Yogyakarta') }}" @disabled(Auth::user()->isPanitia()) class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kepala Sekolah</label>
                    <input type="text" name="principal_name" value="{{ old('principal_name', $settings['principal_name']->value ?? 'Suwahono, S.Pd.') }}" @disabled(Auth::user()->isPanitia()) class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NBM / NIP Kepala Sekolah</label>
                    <input type="text" name="principal_nbm" value="{{ old('principal_nbm', $settings['principal_nbm']->value ?? 'NBM. 960.434') }}" @disabled(Auth::user()->isPanitia()) class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>
        </div>

        <!-- WhatsApp & Kontak -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <span class="text-xs font-black text-indigo-600 uppercase tracking-widest">KONTAK KOORDINASI</span>
                    <h3 class="font-extrabold text-slate-900 text-base mt-0.5">Grup WhatsApp Orang Tua &amp; Hotline Panitia</h3>
                </div>
                <div class="flex items-center gap-2">
                    @if(Auth::user()->isPanitia())
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-500 border border-slate-200">
                            🔒 Terkunci (Read Only)
                        </span>
                    @endif
                    <a href="{{ route('admin.settings', ['tab' => 'whatsapp']) }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-xl border border-emerald-200 flex items-center gap-1 transition-colors self-start sm:self-auto">
                        <span>💬 Menu Khusus WhatsApp &amp; Hotline &rarr;</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Link Undangan Grup WhatsApp Koordinasi</label>
                    <input type="url" name="whatsapp_group_link" value="{{ old('whatsapp_group_link', $settings['whatsapp_group_link']->value ?? '') }}" @disabled(Auth::user()->isPanitia()) placeholder="https://chat.whatsapp.com/..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <span class="text-[11px] text-slate-400 mt-1 block">Tautan ini otomatis disertakan pada konfirmasi pendaftaran dan E-Ticket siswa.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp Hotline Panitia</label>
                    <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $settings['contact_whatsapp']->value ?? '081234567890') }}" @disabled(Auth::user()->isPanitia()) class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email Panitia</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']->value ?? 'panitia@muhijunior.id') }}" @disabled(Auth::user()->isPanitia()) class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>
        </div>
        </fieldset>

        <div class="flex items-center justify-end gap-3 pt-2">
            @if(Auth::user()->isPanitia())
                <div class="inline-flex items-center gap-2 px-6 py-3.5 bg-slate-100 text-slate-400 font-extrabold text-sm rounded-2xl border border-slate-200 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span>Simpan Dinonaktifkan (Mode Baca Saja Panitia)</span>
                </div>
            @else
                <button type="submit" class="px-8 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-indigo-600/25 transition-all">
                    Simpan Perubahan Tanggal &amp; Acara
                </button>
            @endif
        </div>
    </form>
    @endif

    <!-- ===================================================================== -->
    <!-- TAB 2: PENGATURAN JAM & KUOTA SESI -->
    <!-- ===================================================================== -->
    @if($activeTab === 'sessions')
    <form action="{{ route('admin.settings.update') }}" method="POST" class="max-w-4xl space-y-6">
        @csrf
        <input type="hidden" name="redirect_tab" value="sessions">

        <!-- Hidden Keep Event Values -->
        <input type="hidden" name="event_name" value="{{ $settings['event_name']->value ?? 'Coding for Kids and A.I. for Learning' }}">
        <input type="hidden" name="event_tagline" value="{{ $settings['event_tagline']->value ?? '' }}">
        <input type="hidden" name="event_subtitle" value="{{ $settings['event_subtitle']->value ?? '' }}">
        <input type="hidden" name="event_date" value="{{ $settings['event_date']->value ?? 'Senin, 21 Desember 2026' }}">
        <input type="hidden" name="event_location" value="{{ $settings['event_location']->value ?? 'Laboratorium Komputer SMP Muhammadiyah 1 Yogyakarta' }}">
        <input type="hidden" name="registration_status" value="{{ $settings['registration_status']->value ?? 'OPEN' }}">
        <input type="hidden" name="publish_selected_participants" value="{{ $settings['publish_selected_participants']->value ?? '0' }}">
        <input type="hidden" name="whatsapp_group_link" value="{{ $settings['whatsapp_group_link']->value ?? '' }}">
        <input type="hidden" name="contact_whatsapp" value="{{ $settings['contact_whatsapp']->value ?? '081234567890' }}">
        <input type="hidden" name="contact_email" value="{{ $settings['contact_email']->value ?? 'panitia@muhijunior.id' }}">

        <fieldset @disabled(Auth::user()->isPanitia()) class="space-y-6">
        <!-- Sesi 1 Settings -->
        <div class="bg-white rounded-3xl p-6 border-2 border-indigo-200 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <span class="text-xs font-black text-indigo-600 uppercase tracking-widest">PENGATURAN SESI 1</span>
                    <h3 class="font-extrabold text-slate-900 text-base mt-0.5">Sesi 1 (Pagi)</h3>
                </div>
                <div class="flex items-center gap-2">
                    @if(Auth::user()->isPanitia())
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-500 border border-slate-200">
                            🔒 Terkunci
                        </span>
                    @endif
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        {{ $settings['session_1_time']->value ?? '07:30 – 10:00 WIB' }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Label Sesi 1 <span class="text-rose-500">*</span></label>
                    <input type="text" name="session_1_name" value="{{ old('session_1_name', $settings['session_1_name']->value ?? 'Sesi 1 (Pagi)') }}" @disabled(Auth::user()->isPanitia()) required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jam / Waktu Pelaksanaan <span class="text-rose-500">*</span></label>
                    <input type="text" name="session_1_time" value="{{ old('session_1_time', $settings['session_1_time']->value ?? '07:30 – 10:00 WIB') }}" @disabled(Auth::user()->isPanitia()) required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-indigo-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <span class="text-[11px] text-slate-400 mt-1 block">Contoh: <strong>07:30 – 10:00 WIB</strong></span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Batas Kuota Utama Sesi 1 <span class="text-rose-500">*</span></label>
                    <input type="number" name="session_1_quota" value="{{ old('session_1_quota', $settings['session_1_quota']->value ?? 90) }}" @disabled(Auth::user()->isPanitia()) required min="1" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-black text-indigo-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <span class="text-[11px] text-slate-400 mt-1 block">Standar: 90 kursi</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Batas Kuota Cadangan Sesi 1 <span class="text-rose-500">*</span></label>
                    <input type="number" name="session_1_waitlist_quota" value="{{ old('session_1_waitlist_quota', $settings['session_1_waitlist_quota']->value ?? 30) }}" @disabled(Auth::user()->isPanitia()) required min="0" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-black text-amber-600 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <span class="text-[11px] text-slate-400 mt-1 block">Standar: 30 antrean</span>
                </div>
            </div>
        </div>

        <!-- Sesi 2 Settings -->
        <div class="bg-white rounded-3xl p-6 border-2 border-purple-200 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <span class="text-xs font-black text-purple-600 uppercase tracking-widest">PENGATURAN SESI 2</span>
                    <h3 class="font-extrabold text-slate-900 text-base mt-0.5">Sesi 2 (Siang)</h3>
                </div>
                <div class="flex items-center gap-2">
                    @if(Auth::user()->isPanitia())
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-500 border border-slate-200">
                            🔒 Terkunci
                        </span>
                    @endif
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200">
                        {{ $settings['session_2_time']->value ?? '10:30 – 12:00 WIB' }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Label Sesi 2 <span class="text-rose-500">*</span></label>
                    <input type="text" name="session_2_name" value="{{ old('session_2_name', $settings['session_2_name']->value ?? 'Sesi 2 (Siang)') }}" @disabled(Auth::user()->isPanitia()) required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-purple-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jam / Waktu Pelaksanaan <span class="text-rose-500">*</span></label>
                    <input type="text" name="session_2_time" value="{{ old('session_2_time', $settings['session_2_time']->value ?? '10:30 – 12:00 WIB') }}" @disabled(Auth::user()->isPanitia()) required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-purple-900 focus:ring-2 focus:ring-purple-500 outline-none">
                    <span class="text-[11px] text-slate-400 mt-1 block">Contoh: <strong>10:30 – 12:00 WIB</strong></span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Batas Kuota Utama Sesi 2 <span class="text-rose-500">*</span></label>
                    <input type="number" name="session_2_quota" value="{{ old('session_2_quota', $settings['session_2_quota']->value ?? 90) }}" @disabled(Auth::user()->isPanitia()) required min="1" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-black text-purple-700 focus:ring-2 focus:ring-purple-500 outline-none">
                    <span class="text-[11px] text-slate-400 mt-1 block">Standar: 90 kursi</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Batas Kuota Cadangan Sesi 2 <span class="text-rose-500">*</span></label>
                    <input type="number" name="session_2_waitlist_quota" value="{{ old('session_2_waitlist_quota', $settings['session_2_waitlist_quota']->value ?? 30) }}" @disabled(Auth::user()->isPanitia()) required min="0" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-black text-amber-600 focus:ring-2 focus:ring-purple-500 outline-none">
                    <span class="text-[11px] text-slate-400 mt-1 block">Standar: 30 antrean</span>
                </div>
            </div>
        </div>
        </fieldset>

        <div class="flex items-center justify-end gap-3 pt-2">
            @if(Auth::user()->isPanitia())
                <div class="inline-flex items-center gap-2 px-6 py-3.5 bg-slate-100 text-slate-400 font-extrabold text-sm rounded-2xl border border-slate-200 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span>Simpan Dinonaktifkan (Mode Baca Saja Panitia)</span>
                </div>
            @else
                <button type="submit" class="px-8 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-indigo-600/25 transition-all">
                    Simpan Perubahan Jam &amp; Kuota Sesi
                </button>
            @endif
        </div>
    </form>
    @endif

    <!-- ===================================================================== -->
    <!-- TAB 3: STACK MATERI DALAM SESI (RUNDOWN) -->
    <!-- ===================================================================== -->
    @if($activeTab === 'rundown')
    <div class="max-w-5xl space-y-6">

        <!-- Sesi Selector Pills -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/90 shadow-xs">
            <div>
                <span class="text-[11px] font-black uppercase text-indigo-600 tracking-wider">PILIH SESI YANG AKAN DIKELOLA:</span>
                <div class="flex items-center gap-2 mt-2">
                    <a href="{{ route('admin.settings', ['tab' => 'rundown', 'session' => 1]) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeSession === 1 ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        <span>☀️ Sesi 1 (Pagi)</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded-md {{ $activeSession === 1 ? 'bg-white/20 text-white' : 'bg-white text-slate-600' }}">{{ count($session1Rundown) }} Stack</span>
                    </a>

                    <a href="{{ route('admin.settings', ['tab' => 'rundown', 'session' => 2]) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeSession === 2 ? 'bg-purple-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        <span>🌤️ Sesi 2 (Siang)</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded-md {{ $activeSession === 2 ? 'bg-white/20 text-white' : 'bg-white text-slate-600' }}">{{ count($session2Rundown) }} Stack</span>
                    </a>
                </div>
            </div>

            <!-- Reset to Default Button (Admin Only) -->
            @if(Auth::user()->isAdmin())
            <form action="{{ route('admin.settings.updateRundown') }}" method="POST" onsubmit="return confirm('Kembalikan susunan stack materi Sesi {{ $activeSession }} ke format default (5 stack standar)?')">
                @csrf
                <input type="hidden" name="session" value="{{ $activeSession }}">
                <input type="hidden" name="reset_default" value="1">
                <button type="submit" class="px-3 py-2 text-xs font-bold text-slate-600 hover:text-rose-700 hover:bg-rose-50 rounded-xl border border-slate-300 transition-colors flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span>Reset ke 5 Stack Standar</span>
                </button>
            </form>
            @endif
        </div>

        @php
            $currentRundown = ($activeSession === 1) ? $session1Rundown : $session2Rundown;
            $sessionBadgeColor = ($activeSession === 1) ? 'text-indigo-600' : 'text-purple-600';
            $sessionBorderColor = ($activeSession === 1) ? 'border-indigo-200' : 'border-purple-200';
            $activeSessionTime = ($activeSession === 1) ? ($s1Time ?? '07:30 – 10:00 WIB') : ($s2Time ?? '10:30 – 12:00 WIB');
            $activeTargetMinutes = ($activeSession === 1) ? ($s1TargetMinutes ?? 150) : ($s2TargetMinutes ?? 90);
            $activeTotalMinutes = ($activeSession === 1) ? ($s1TotalMinutes ?? 0) : ($s2TotalMinutes ?? 0);
        @endphp

        <!-- LIVE TIMER & AUTO-CALCULATOR SUMMARY CARD -->
        <div class="bg-gradient-to-r {{ $activeSession === 1 ? 'from-indigo-900 via-blue-900 to-indigo-950' : 'from-purple-900 via-indigo-950 to-purple-950' }} text-white rounded-3xl p-6 shadow-md border-2 {{ $sessionBorderColor }}">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs font-black uppercase tracking-wider backdrop-blur-sm mb-2">
                        <span>⏱️ KALKULATOR TIMER & ESTIMASI TOTAL DURASI OTOMATIS</span>
                    </div>
                    <h3 class="font-black text-xl sm:text-2xl tracking-tight text-white">
                        Sesi {{ $activeSession }} ({{ $activeSession === 1 ? 'Pagi' : 'Siang' }}): <span id="summaryTotalMinutesText">{{ $activeTotalMinutes }} Menit</span>
                        <span class="text-xs font-bold text-amber-300 ml-1" id="summaryTotalHoursText">({{ round($activeTotalMinutes / 60, 1) }} Jam)</span>
                    </h3>
                    <p class="text-xs text-white/80 mt-1">
                        Jam Sesi Terdaftar di Sistem: <strong>{{ $activeSessionTime }}</strong> (Target: <span id="summaryTargetMinutes">{{ $activeTargetMinutes }}</span> Menit).
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div id="syncStatusBadge" class="px-3.5 py-1.5 rounded-xl text-xs font-black flex items-center gap-1.5 {{ $activeTotalMinutes == $activeTargetMinutes ? 'bg-emerald-500 text-white' : 'bg-amber-400 text-slate-900' }}">
                        @if($activeTotalMinutes == $activeTargetMinutes)
                            <span>✅ Pas Sesuai Jadwal Sesi ({{ $activeTargetMinutes }} Mnt)</span>
                        @else
                            <span>⚠️ Total Stack: {{ $activeTotalMinutes }} Mnt (Selisih {{ abs($activeTotalMinutes - $activeTargetMinutes) }} Mnt dari Jadwal)</span>
                        @endif
                    </div>

                    @if(Auth::user()->isAdmin())
                    <button type="button" onclick="autoCalculateAllDurations()" class="px-3.5 py-2 bg-white hover:bg-slate-100 text-indigo-950 rounded-xl text-xs font-black shadow-sm transition-all flex items-center gap-1.5">
                        <span>⚡ Hitung Otomatis Semua Durasi</span>
                    </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Rundown Items Form -->
        <form action="{{ route('admin.settings.updateRundown') }}" method="POST" class="space-y-4" id="rundownForm">
            @csrf
            <input type="hidden" name="session" value="{{ $activeSession }}">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-black text-slate-900 text-lg">
                        Daftar Stack Materi: Sesi {{ $activeSession }} ({{ $activeSession === 1 ? 'Pagi' : 'Siang' }})
                    </h3>
                    <p class="text-xs text-slate-500">Ketik rentang jam (misal: <strong>07:30 – 08:35</strong>), durasi per stack dan total waktu akan terhitung otomatis secara real-time.</p>
                </div>

                @if(Auth::user()->isAdmin())
                <button type="button" onclick="addNewStackItem()" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-xs transition-colors flex items-center gap-1.5 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Tambah Stack Baru</span>
                </button>
                @else
                <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-black bg-slate-100 text-slate-500 border border-slate-200">
                    🔒 Susunan Stack Terkunci (Read Only)
                </span>
                @endif
            </div>

            <fieldset @disabled(Auth::user()->isPanitia()) class="space-y-4">
            <!-- Items Container -->
            <div id="stackItemsContainer" class="space-y-4">
                @foreach($currentRundown as $index => $item)
                    <div class="stack-item-card bg-white rounded-3xl p-5 border-2 {{ $sessionBorderColor }} shadow-xs relative space-y-4 transition-all" data-index="{{ $index }}">
                        
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-lg bg-slate-900 text-white font-black text-xs flex items-center justify-center stack-number">
                                    {{ $index + 1 }}
                                </span>
                                <span class="text-xs font-black text-slate-800 uppercase tracking-wide">Stack Materi #<span class="stack-label-num">{{ $index + 1 }}</span></span>
                            </div>

                            @if(Auth::user()->isAdmin())
                            <button type="button" onclick="removeStackItem(this)" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus stack ini">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                            <!-- Waktu / Jam -->
                            <div class="sm:col-span-3">
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Jam / Rentang Waktu <span class="text-rose-500">*</span></label>
                                <input type="text" name="items[{{ $index }}][time]" value="{{ $item['time'] ?? '' }}" oninput="onTimeInputChange(this)" @disabled(Auth::user()->isPanitia()) required placeholder="Contoh: 07:30 – 08:35" class="time-input w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono font-bold focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>

                            <!-- Judul Stack -->
                            <div class="sm:col-span-4">
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Judul Modul / Kegiatan <span class="text-rose-500">*</span></label>
                                <input type="text" name="items[{{ $index }}][title]" value="{{ $item['title'] ?? '' }}" @disabled(Auth::user()->isPanitia()) required placeholder="Contoh: Modul 1: Coding Game" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>

                            <!-- Durasi (Dihitung Otomatis) -->
                            <div class="sm:col-span-3">
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-[11px] font-bold text-slate-700">Durasi (Auto-Timer)</label>
                                    <span class="calc-hint text-[10px] text-indigo-600 font-bold"></span>
                                </div>
                                <div class="relative">
                                    <input type="text" name="items[{{ $index }}][duration]" value="{{ $item['duration'] ?? '' }}" oninput="recalculateSummary()" @disabled(Auth::user()->isPanitia()) placeholder="Contoh: 65 Menit" class="duration-input w-full px-3 py-2 pr-8 rounded-xl border border-slate-300 text-xs font-bold focus:ring-2 focus:ring-indigo-500 outline-none">
                                    @if(Auth::user()->isAdmin())
                                    <button type="button" onclick="calculateSingleItem(this)" class="absolute right-2 top-2 text-slate-400 hover:text-indigo-600" title="Hitung ulang dari jam">⚡</button>
                                    @endif
                                </div>
                            </div>

                            <!-- Tema Warna / Type -->
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Tema Kartu</label>
                                <select name="items[{{ $index }}][type]" @disabled(Auth::user()->isPanitia()) class="w-full px-2.5 py-2 rounded-xl border border-slate-300 text-xs font-bold focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                                    <option value="blue" {{ ($item['type'] ?? '') === 'blue' ? 'selected' : '' }}>🔵 Biru (Coding)</option>
                                    <option value="purple" {{ ($item['type'] ?? '') === 'purple' ? 'selected' : '' }}>🟣 Ungu (A.I.)</option>
                                    <option value="emerald" {{ ($item['type'] ?? '') === 'emerald' ? 'selected' : '' }}>🟢 Hijau (Cyber Safety)</option>
                                    <option value="amber" {{ ($item['type'] ?? '') === 'amber' ? 'selected' : '' }}>🟠 Oranye (Snack / Break)</option>
                                    <option value="default" {{ ($item['type'] ?? '') === 'default' ? 'selected' : '' }}>⚪ Abu-abu (Registrasi)</option>
                                </select>
                            </div>

                            <!-- Deskripsi Singkat -->
                            <div class="sm:col-span-12">
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Deskripsi Stack Materi / Kegiatan</label>
                                <textarea name="items[{{ $index }}][description]" rows="2" @disabled(Auth::user()->isPanitia()) placeholder="Ringkasan materi atau kegiatan..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">{{ $item['description'] ?? '' }}</textarea>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
            </fieldset>

            <!-- Bottom Actions -->
            <div class="flex items-center justify-between gap-4 pt-4 border-t border-slate-200">
                @if(Auth::user()->isPanitia())
                    <div class="text-xs text-slate-500 italic">
                        Mode Baca Saja: Hanya Administrator yang dapat menambah, menghapus, atau menyimpan susunan materi rundown.
                    </div>
                    <div class="inline-flex items-center gap-2 px-6 py-3.5 bg-slate-100 text-slate-400 font-extrabold text-sm rounded-2xl border border-slate-200 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span>Simpan Dinonaktifkan (Mode Baca Saja Panitia)</span>
                    </div>
                @else
                    <button type="button" onclick="addNewStackItem()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Tambah Stack Baru</span>
                    </button>

                    <button type="submit" class="px-8 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-indigo-600/25 transition-all">
                        Simpan Susunan Stack Materi Sesi {{ $activeSession }}
                    </button>
                @endif
            </div>
        </form>

    </div>

    <!-- Script Dynamic Add/Remove Stack Items & Real-time Duration Calculator -->
    <script>
        let stackCount = {{ count($currentRundown) }};
        const activeSessionNum = {{ $activeSession }};
        const borderColor = activeSessionNum === 1 ? 'border-indigo-200' : 'border-purple-200';
        const targetMinutes = {{ $activeTargetMinutes }};

        // Helper: Parse string like "07:30 – 08:35" or "07.30 - 08.35" to minutes
        function parseRangeMinutes(timeStr) {
            if (!timeStr) return 0;
            const regex = /(\d{1,2})[:.](\d{2})\s*(?:[-–—]|s\/d|to)\s*(\d{1,2})[:.](\d{2})/i;
            const match = timeStr.match(regex);
            if (match) {
                const startM = parseInt(match[1], 10) * 60 + parseInt(match[2], 10);
                const endM = parseInt(match[3], 10) * 60 + parseInt(match[4], 10);
                if (endM >= startM) {
                    return endM - startM;
                }
            }
            return 0;
        }

        // Format minutes to label e.g. "65 Menit" or "90 Menit"
        function formatMinutesLabel(mins) {
            if (mins <= 0) return '';
            return `${mins} Menit`;
        }

        // Triggered when user types in any time input
        function onTimeInputChange(input) {
            const card = input.closest('.stack-item-card');
            const durInput = card.querySelector('.duration-input');
            const hint = card.querySelector('.calc-hint');
            const mins = parseRangeMinutes(input.value);

            if (mins > 0) {
                durInput.value = formatMinutesLabel(mins);
                if (hint) {
                    const hours = (mins / 60).toFixed(1);
                    hint.innerText = mins >= 60 ? `(${hours} Jam)` : `(${mins}m)`;
                }
            } else {
                if (hint) hint.innerText = '';
            }

            recalculateSummary();
        }

        // Single button calculate
        function calculateSingleItem(btn) {
            const card = btn.closest('.stack-item-card');
            const timeInput = card.querySelector('.time-input');
            if (timeInput) {
                onTimeInputChange(timeInput);
            }
        }

        // Auto calculate all durations across all stack items
        function autoCalculateAllDurations() {
            const cards = document.querySelectorAll('.stack-item-card');
            cards.forEach(card => {
                const timeInput = card.querySelector('.time-input');
                if (timeInput) {
                    onTimeInputChange(timeInput);
                }
            });
            recalculateSummary();
        }

        // Recalculate summary card live
        function recalculateSummary() {
            const cards = document.querySelectorAll('.stack-item-card');
            let total = 0;

            cards.forEach(card => {
                const durInput = card.querySelector('.duration-input');
                const timeInput = card.querySelector('.time-input');
                
                let mins = 0;
                if (durInput && durInput.value) {
                    const m = durInput.value.match(/(\d+)\s*menit/i);
                    if (m) {
                        mins = parseInt(m[1], 10);
                    }
                }
                
                if (mins === 0 && timeInput && timeInput.value) {
                    mins = parseRangeMinutes(timeInput.value);
                }

                total += mins;
            });

            const totalText = document.getElementById('summaryTotalMinutesText');
            const hoursText = document.getElementById('summaryTotalHoursText');
            const badge = document.getElementById('syncStatusBadge');

            if (totalText) totalText.innerText = `${total} Menit`;
            if (hoursText) hoursText.innerText = `(${(total / 60).toFixed(1)} Jam)`;

            if (badge) {
                if (targetMinutes > 0 && total === targetMinutes) {
                    badge.className = 'px-3.5 py-1.5 rounded-xl text-xs font-black flex items-center gap-1.5 bg-emerald-500 text-white';
                    badge.innerHTML = `<span>✅ Pas Sesuai Jadwal Sesi (${targetMinutes} Mnt)</span>`;
                } else if (targetMinutes > 0) {
                    const diff = Math.abs(total - targetMinutes);
                    badge.className = 'px-3.5 py-1.5 rounded-xl text-xs font-black flex items-center gap-1.5 bg-amber-400 text-slate-900';
                    badge.innerHTML = `<span>⚠️ Total Stack: ${total} Mnt (Selisih ${diff} Mnt dari Jadwal ${targetMinutes} Mnt)</span>`;
                } else {
                    badge.className = 'px-3.5 py-1.5 rounded-xl text-xs font-black flex items-center gap-1.5 bg-slate-800 text-white';
                    badge.innerHTML = `<span>Total Durasi: ${total} Menit</span>`;
                }
            }
        }

        function updateStackNumbers() {
            const cards = document.querySelectorAll('.stack-item-card');
            cards.forEach((card, idx) => {
                const num = idx + 1;
                const badge = card.querySelector('.stack-number');
                const label = card.querySelector('.stack-label-num');
                if (badge) badge.innerText = num;
                if (label) label.innerText = num;
            });
            recalculateSummary();
        }

        function addNewStackItem() {
            const container = document.getElementById('stackItemsContainer');
            const newIndex = Date.now(); // unique index
            const currentTotal = document.querySelectorAll('.stack-item-card').length + 1;

            const cardHtml = `
                <div class="stack-item-card bg-white rounded-3xl p-5 border-2 ${borderColor} shadow-xs relative space-y-4 transition-all" data-index="${newIndex}">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-emerald-600 text-white font-black text-xs flex items-center justify-center stack-number">
                                ${currentTotal}
                            </span>
                            <span class="text-xs font-black text-slate-800 uppercase tracking-wide">Stack Materi #<span class="stack-label-num">${currentTotal}</span> (Baru)</span>
                        </div>
                        <button type="button" onclick="removeStackItem(this)" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus stack ini">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Jam / Rentang Waktu <span class="text-rose-500">*</span></label>
                            <input type="text" name="items[${newIndex}][time]" oninput="onTimeInputChange(this)" required placeholder="Contoh: 08:00 – 08:45" class="time-input w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono font-bold focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div class="sm:col-span-4">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Judul Modul / Kegiatan <span class="text-rose-500">*</span></label>
                            <input type="text" name="items[${newIndex}][title]" required placeholder="Contoh: Modul Baru" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div class="sm:col-span-3">
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-[11px] font-bold text-slate-700">Durasi (Auto-Timer)</label>
                                <span class="calc-hint text-[10px] text-indigo-600 font-bold"></span>
                            </div>
                            <div class="relative">
                                <input type="text" name="items[${newIndex}][duration]" oninput="recalculateSummary()" placeholder="Contoh: 45 Menit" class="duration-input w-full px-3 py-2 pr-8 rounded-xl border border-slate-300 text-xs font-bold focus:ring-2 focus:ring-indigo-500 outline-none">
                                <button type="button" onclick="calculateSingleItem(this)" class="absolute right-2 top-2 text-slate-400 hover:text-indigo-600" title="Hitung ulang dari jam">⚡</button>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Tema Kartu</label>
                            <select name="items[${newIndex}][type]" class="w-full px-2.5 py-2 rounded-xl border border-slate-300 text-xs font-bold focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                                <option value="blue">🔵 Biru (Coding)</option>
                                <option value="purple">🟣 Ungu (A.I.)</option>
                                <option value="emerald">🟢 Hijau (Cyber Safety)</option>
                                <option value="amber">🟠 Oranye (Snack / Break)</option>
                                <option value="default" selected>⚪ Abu-abu (Registrasi)</option>
                            </select>
                        </div>

                        <div class="sm:col-span-12">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Deskripsi Stack Materi / Kegiatan</label>
                            <textarea name="items[${newIndex}][description]" rows="2" placeholder="Ringkasan materi atau kegiatan..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
                        </div>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', cardHtml);
            updateStackNumbers();
        }

        function removeStackItem(btn) {
            const cards = document.querySelectorAll('.stack-item-card');
            if (cards.length <= 1) {
                alert('Minimal harus ada 1 stack materi yang tersisa!');
                return;
            }
            if (confirm('Hapus stack materi ini?')) {
                const card = btn.closest('.stack-item-card');
                card.remove();
                updateStackNumbers();
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            recalculateSummary();
        });
    </script>
    @endif

    <!-- ===================================================================== -->
    <!-- TAB 4: PENGATURAN GRUP & NOMOR HOTLINE WHATSAPP -->
    <!-- ===================================================================== -->
    @if($activeTab === 'whatsapp')
    @php
        $rawWa = $settings['contact_whatsapp']->value ?? '081234567890';
        $cleanWa = preg_replace('/[^0-9]/', '', $rawWa);
        if (str_starts_with($cleanWa, '0')) {
            $cleanWa = '62' . substr($cleanWa, 1);
        }
        $testWaLink = 'https://wa.me/' . $cleanWa . '?text=' . urlencode('Halo Panitia Coding for Kids Muhijunior, saya ingin konfirmasi pendaftaran...');
        $currentGroupLink = $settings['whatsapp_group_link']->value ?? '';
    @endphp

    <form action="{{ route('admin.settings.update') }}" method="POST" class="max-w-4xl space-y-6">
        @csrf
        <input type="hidden" name="redirect_tab" value="whatsapp">

        <!-- Hidden Keep Event & Session Values -->
        <input type="hidden" name="event_name" value="{{ $settings['event_name']->value ?? 'Coding for Kids and A.I. for Learning' }}">
        <input type="hidden" name="event_tagline" value="{{ $settings['event_tagline']->value ?? '' }}">
        <input type="hidden" name="event_subtitle" value="{{ $settings['event_subtitle']->value ?? '' }}">
        <input type="hidden" name="event_date" value="{{ $settings['event_date']->value ?? 'Senin, 21 Desember 2026' }}">
        <input type="hidden" name="event_location" value="{{ $settings['event_location']->value ?? 'Laboratorium Komputer SMP Muhammadiyah 1 Yogyakarta' }}">
        <input type="hidden" name="registration_status" value="{{ $settings['registration_status']->value ?? 'OPEN' }}">
        <input type="hidden" name="publish_selected_participants" value="{{ $settings['publish_selected_participants']->value ?? '0' }}">
        
        <input type="hidden" name="session_1_name" value="{{ $settings['session_1_name']->value ?? 'Sesi 1 (Pagi)' }}">
        <input type="hidden" name="session_1_time" value="{{ $settings['session_1_time']->value ?? '07:30 – 10:00 WIB' }}">
        <input type="hidden" name="session_1_quota" value="{{ $settings['session_1_quota']->value ?? 90 }}">
        <input type="hidden" name="session_1_waitlist_quota" value="{{ $settings['session_1_waitlist_quota']->value ?? 30 }}">
        
        <input type="hidden" name="session_2_name" value="{{ $settings['session_2_name']->value ?? 'Sesi 2 (Siang)' }}">
        <input type="hidden" name="session_2_time" value="{{ $settings['session_2_time']->value ?? '10:30 – 12:00 WIB' }}">
        <input type="hidden" name="session_2_quota" value="{{ $settings['session_2_quota']->value ?? 90 }}">
        <input type="hidden" name="session_2_waitlist_quota" value="{{ $settings['session_2_waitlist_quota']->value ?? 30 }}">

        <fieldset @disabled(Auth::user()->isPanitia()) class="space-y-6">
        <!-- Top Banner Info -->
        <div class="bg-gradient-to-r from-emerald-600 to-teal-700 rounded-3xl p-6 text-white shadow-lg space-y-2">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-xs flex items-center justify-center text-xl shrink-0">💬</span>
                <div>
                    <h2 class="font-extrabold text-lg tracking-tight">Pengaturan WhatsApp &amp; Kontak Hotline Panitia</h2>
                    <p class="text-xs text-emerald-100">Atur tautan grup WhatsApp resmi koordinasi orang tua peserta dan nomor hotline panitia yang selalu aktif dan siap dihubungi.</p>
                </div>
            </div>
        </div>

        <!-- Section 1: Link Undangan Grup WhatsApp Koordinasi -->
        <div class="bg-white rounded-3xl p-6 border-2 border-emerald-200 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <span class="text-xs font-black text-emerald-600 uppercase tracking-widest">GRUP WHATSAPP KOORDINASI</span>
                    <h3 class="font-extrabold text-slate-900 text-base mt-0.5">Tautan Undangan Grup WhatsApp Peserta</h3>
                </div>
                <div class="flex items-center gap-2">
                    @if(Auth::user()->isPanitia())
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-500 border border-slate-200">
                            🔒 Terkunci
                        </span>
                    @endif
                    @if(!empty($currentGroupLink))
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Link Grup Terpasang
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200">
                            ⚠️ Belum Dikonfigurasi
                        </span>
                    @endif
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Link Undangan Grup WhatsApp Resmi
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-sm">🔗</span>
                        <input type="url" name="whatsapp_group_link" value="{{ old('whatsapp_group_link', $currentGroupLink) }}" @disabled(Auth::user()->isPanitia()) placeholder="https://chat.whatsapp.com/KodeUndanganGrupAnda" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none font-medium font-mono text-slate-800">
                    </div>
                    @error('whatsapp_group_link') <p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p> @enderror
                    <span class="text-[11px] text-slate-500 mt-1.5 block">Format standar link undangan grup: <code>https://chat.whatsapp.com/...</code></span>
                </div>

                <!-- Lokasi Pemakaian -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 space-y-2">
                    <span class="text-xs font-bold text-slate-700 block">Tautan grup ini otomatis terintegrasi ke:</span>
                    <ul class="text-xs text-slate-600 space-y-1.5 font-medium">
                        <li class="flex items-center gap-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span><strong>Halaman E-Ticket Siswa (<code>/ticket/{kode}</code>):</strong> Tombol hijau <em>"Gabung Grup WhatsApp Koordinasi Peserta"</em>.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span><strong>Pesan Promosi Cadangan:</strong> Otomatis disertakan dalam draf konfirmasi panitia ketika peserta cadangan naik ke kuota utama.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span><strong>Konfirmasi Pendaftaran:</strong> Tautan instan bagi wali murid setelah formulir berhasil terkirim.</span>
                        </li>
                    </ul>
                </div>

                @if(!empty($currentGroupLink))
                <div class="pt-1">
                    <a href="{{ $currentGroupLink }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-300 text-xs font-bold rounded-xl transition-colors">
                        <span>🔗 Buka &amp; Uji Tautan Grup WhatsApp &nearr;</span>
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Section 2: Nomor WhatsApp Hotline Panitia Siap Dihubungi -->
        <div class="bg-white rounded-3xl p-6 border-2 border-emerald-200 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <span class="text-xs font-black text-emerald-600 uppercase tracking-widest">HOTLINE PANITIA RESMI</span>
                    <h3 class="font-extrabold text-slate-900 text-base mt-0.5">Nomor WhatsApp Panitia yang Siap Dihubungi</h3>
                </div>
                <div class="flex items-center gap-2">
                    @if(Auth::user()->isPanitia())
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-slate-100 text-slate-500 border border-slate-200">
                            🔒 Terkunci
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                        📞 Hotline Aktif: {{ $rawWa }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Nomor WhatsApp Panitia / Call Center <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-sm">📱</span>
                        <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $rawWa) }}" @disabled(Auth::user()->isPanitia()) required placeholder="Contoh: 081234567890 atau 085640001234" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none font-bold text-slate-800">
                    </div>
                    @error('contact_whatsapp') <p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p> @enderror
                    <span class="text-[11px] text-slate-400 mt-1 block">Bisa ditulis angka diawali <code>08...</code> atau <code>62...</code>. Sistem otomatis memformat menjadi tautan WhatsApp.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email Panitia / Sekolah</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-sm">✉️</span>
                        <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']->value ?? 'panitia@muhijunior.id') }}" @disabled(Auth::user()->isPanitia()) placeholder="panitia@muhijunior.id" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none font-medium text-slate-800">
                    </div>
                    @error('contact_email') <p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p> @enderror
                    <span class="text-[11px] text-slate-400 mt-1 block">Email resmi korespondensi panitia.</span>
                </div>
            </div>

            <!-- Lokasi Pemakaian Nomor WhatsApp Panitia -->
            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 space-y-2">
                <span class="text-xs font-bold text-slate-700 block">Nomor WhatsApp panitia ini otomatis terhubung di:</span>
                <ul class="text-xs text-slate-600 space-y-1.5 font-medium">
                    <li class="flex items-center gap-2">
                        <span class="text-emerald-600 font-bold">✓</span>
                        <span><strong>Pengumuman Peserta Terpilih (<code>/peserta-terpilih</code>):</strong> Tombol hijau <em>"Hubungi Hotline Panitia"</em> bagi orang tua yang ingin konfirmasi atau bertanya.</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-emerald-600 font-bold">✓</span>
                        <span><strong>E-Ticket Peserta Cadangan (<code>/ticket/{kode}</code>):</strong> Tombol bantuan konfirmasi antrean cadangan langsung ke chat WhatsApp panitia.</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-emerald-600 font-bold">✓</span>
                        <span><strong>Footer Web Publik:</strong> Tautan WhatsApp hotline resmi sekolah bagi calon pendaftar.</span>
                    </li>
                </ul>
            </div>

            <!-- Tombol Test Chat -->
            <div class="pt-1 flex items-center gap-3">
                <a href="{{ $testWaLink }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold rounded-xl shadow-xs transition-colors">
                    <span>💬 Uji Chat WhatsApp ke Hotline Panitia &nearr;</span>
                </a>
            </div>
        </div>
        </fieldset>

        <!-- Tombol Simpan -->
        <div class="flex items-center justify-end gap-3 pt-2">
            @if(Auth::user()->isPanitia())
                <div class="inline-flex items-center gap-2 px-6 py-3.5 bg-slate-100 text-slate-400 font-extrabold text-sm rounded-2xl border border-slate-200 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span>Simpan Dinonaktifkan (Mode Baca Saja Panitia)</span>
                </div>
            @else
                <button type="submit" class="px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-emerald-600/25 transition-all">
                    Simpan Pengaturan WhatsApp &amp; Kontak Panitia
                </button>
            @endif
        </div>
    </form>
    @endif

</div>
@endsection
