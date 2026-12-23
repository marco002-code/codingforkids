<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    /**
     * Show public certificate claim page where participants enter their unique 5-letter code.
     */
    public function claim(Request $request)
    {
        $eventName = Setting::get('event_name', 'Coding for Kids and A.I. for Learning');
        $eventDate = Setting::get('event_date', 'Senin, 21 Desember 2026');
        $contactWhatsapp = Setting::get('contact_whatsapp', '081234567890');
        $prefillCode = strtoupper(trim((string) $request->query('code', '')));

        return view('certificates.claim', compact(
            'eventName',
            'eventDate',
            'contactWhatsapp',
            'prefillCode'
        ));
    }

    /**
     * Verify unique registration code and check attendance eligibility.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'reg_code' => ['required', 'string', 'min:3', 'max:10'],
        ], [
            'reg_code.required' => 'Masukkan kode unik pendaftaran Anda (5 huruf, contoh: VXCWU).',
            'reg_code.min' => 'Kode pendaftaran minimal 3 karakter.',
        ]);

        $code = strtoupper(trim((string) $request->input('reg_code')));
        $participant = Participant::where('reg_code', $code)->first();

        if (!$participant) {
            return back()
                ->withInput()
                ->with('claim_error', "Kode pendaftaran '{$code}' tidak ditemukan. Pastikan 5 huruf kode unik sudah sesuai dengan E-Ticket Anda.");
        }

        if ($participant->status === 'DIBATALKAN' || !$participant->is_attended) {
            return back()
                ->withInput()
                ->with('claim_error', "Mohon maaf, sertifikat atas nama {$participant->student_name} ({$code}) belum tersedia karena belum tercatat hadir saat presensi acara.");
        }

        return redirect()->route('certificate.show', $participant->reg_code);
    }

    /**
     * Display the claimed certificate page with preview info and PDF download button.
     */
    public function show($reg_code)
    {
        $code = strtoupper(trim((string) $reg_code));
        $participant = Participant::where('reg_code', $code)->firstOrFail();

        if ($participant->status === 'DIBATALKAN' || !$participant->is_attended) {
            return redirect()
                ->route('certificate.claim', ['code' => $participant->reg_code])
                ->with('claim_error', "Sertifikat atas nama {$participant->student_name} ({$participant->reg_code}) hanya tersedia bagi peserta yang sudah tercatat hadir di acara.");
        }

        $eventName = Setting::get('event_name', 'Coding for Kids and A.I. for Learning');
        $eventDate = Setting::get('event_date', 'Senin, 21 Desember 2026');
        $eventLocation = Setting::get('event_location', 'Lab TIK SMP Muhammadiyah 1 Yogyakarta');
        $contactWhatsapp = Setting::get('contact_whatsapp', '081234567890');
        $schoolName = Setting::get('school_name', 'SMP Muhammadiyah 1 Yogyakarta');
        $principalName = Setting::get('principal_name', 'Suwahono, S.Pd.');
        $principalNbm = Setting::get('principal_nbm', 'NBM. 960.434');
        $certSubtitle = Setting::get('cert_subtitle', 'Belajar Block Programming, Pemanfaatan A.I. & Keamanan Digital untuk Siswa SD');

        return view('certificates.show', compact(
            'participant',
            'eventName',
            'eventDate',
            'eventLocation',
            'contactWhatsapp',
            'schoolName',
            'principalName',
            'principalNbm',
            'certSubtitle'
        ));
    }

    /**
     * Generate and download the official A4 Landscape PDF certificate.
     */
    public function download($reg_code)
    {
        $code = strtoupper(trim((string) $reg_code));
        $participant = Participant::where('reg_code', $code)->firstOrFail();

        if ($participant->status === 'DIBATALKAN' || !$participant->is_attended) {
            return redirect()
                ->route('certificate.claim', ['code' => $participant->reg_code])
                ->with('claim_error', "Sertifikat atas nama {$participant->student_name} ({$participant->reg_code}) hanya tersedia bagi peserta yang sudah tercatat hadir di acara.");
        }

        return self::buildPdfResponse($participant);
    }

    /**
     * Download the official workshop e-Modul PDF for attended participants.
     */
    public function downloadModule($reg_code)
    {
        $code = strtoupper(trim((string) $reg_code));
        $participant = Participant::where('reg_code', $code)->firstOrFail();

        if ($participant->status === 'DIBATALKAN' || !$participant->is_attended) {
            return redirect()
                ->route('certificate.claim', ['code' => $participant->reg_code])
                ->with('claim_error', "e-Modul dan e-Sertifikat atas nama {$participant->student_name} ({$participant->reg_code}) hanya tersedia bagi peserta yang sudah tercatat hadir di acara.");
        }

        $modulePath = public_path('files/e-modul-coding-ai-2026.pdf');
        if (!file_exists($modulePath)) {
            abort(404, 'File e-Modul workshop belum tersedia.');
        }

        return response()->download($modulePath, 'e-Modul-Coding-AI-Google-Interland-2026.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Build a downloadable PDF response for a verified attended participant.
     */
    public static function buildPdfResponse(Participant $participant)
    {
        $eventName = Setting::get('event_name', 'Coding for Kids and A.I. for Learning');
        $eventTagline = Setting::get('event_tagline', 'Belajar Block Programming, Pemanfaatan A.I. & Keamanan Digital');
        $eventDate = Setting::get('event_date', 'Senin, 21 Desember 2026');
        $eventLocation = Setting::get('event_location', 'SMP Muhammadiyah 1 Yogyakarta');
        $eventYear = $participant->event_year ?: (string) Setting::get('event_year', '2026');
        $schoolName = Setting::get('school_name', 'SMP Muhammadiyah 1 Yogyakarta');
        $principalName = Setting::get('principal_name', 'Suwahono, S.Pd.');
        $principalNbm = Setting::get('principal_nbm', 'NBM. 960.434');
        $certSubtitle = Setting::get('cert_subtitle', 'Belajar Block Programming, Pemanfaatan A.I. & Keamanan Digital untuk Siswa SD');

        $bgPath = public_path('images/cert-bg-2026.jpg');
        $logoMuhiPath = public_path('images/logo-muhijunior-iss.png');
        $logoSmpPath = public_path('images/logo-smp-muh1.png');
        $ttdPath = public_path('images/ttd-kepsek.png');
        $capPath = public_path('images/cap-sekolah.png');

        $bgBase64 = file_exists($bgPath)
            ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($bgPath))
            : null;

        $hasGd = extension_loaded('gd');
        $logoMuhiBase64 = ($hasGd && file_exists($logoMuhiPath))
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoMuhiPath))
            : null;
        $logoSmpBase64 = ($hasGd && file_exists($logoSmpPath))
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoSmpPath))
            : null;
        $ttdBase64 = ($hasGd && file_exists($ttdPath))
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($ttdPath))
            : null;
        $capBase64 = ($hasGd && file_exists($capPath))
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($capPath))
            : null;

        $pdf = Pdf::loadView('certificates.pdf', compact(
            'participant',
            'eventName',
            'eventTagline',
            'eventDate',
            'eventLocation',
            'eventYear',
            'schoolName',
            'principalName',
            'principalNbm',
            'certSubtitle',
            'bgBase64',
            'logoMuhiBase64',
            'logoSmpBase64',
            'ttdBase64',
            'capBase64'
        ))->setPaper('a4', 'landscape');

        $filename = 'Sertifikat-' . $participant->reg_code . '-' . Str::slug($participant->student_name) . '.pdf';

        return $pdf->download($filename);
    }
}
