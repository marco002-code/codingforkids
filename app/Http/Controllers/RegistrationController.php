<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RegistrationController extends Controller
{
    /**
     * Handle incoming participant registration with session choice.
     */
    public function store(Request $request)
    {
        // 1. Check if registration is explicitly closed
        $registrationStatus = Setting::get('registration_status', 'OPEN');
        if ($registrationStatus !== 'OPEN') {
            return back()->withInput()->with('error', 'Mohon maaf, pendaftaran saat ini sedang ditutup oleh panitia.');
        }

        // 2. Validate input
        $validator = Validator::make($request->all(), [
            'session' => 'required|in:1,2',
            'student_name' => 'required|string|max:120',
            'school_name' => 'required|string|max:150',
            'student_whatsapp' => 'nullable|string|min:8|max:25',
            'gender' => 'required|in:L,P',
            'experience_level' => 'required|in:Belum Pernah,Pernah Sedikit,Sudah Terbiasa',
            'whatsapp' => 'required|string|min:8|max:25',
            'notes' => 'nullable|string|max:500',
            'terms_agreement' => 'required|accepted',
            'waitlist_agreement' => 'required|accepted',
        ], [
            'session.required' => 'Pilih salah satu sesi kegiatan (Sesi 1 atau Sesi 2).',
            'session.in' => 'Pilihan sesi tidak valid.',
            'student_name.required' => 'Nama lengkap siswa wajib diisi.',
            'school_name.required' => 'Asal sekolah (SD/MI) wajib diisi.',
            'gender.required' => 'Pilih jenis kelamin siswa.',
            'experience_level.required' => 'Pilih tingkat pengalaman komputer/coding siswa.',
            'whatsapp.required' => 'Nomor WhatsApp Orang Tua / Wali wajib diisi untuk pengiriman tiket dan konfirmasi.',
            'whatsapp.min' => 'Nomor WhatsApp Orang Tua tidak valid (minimal 8 angka).',
            'student_whatsapp.min' => 'Nomor WhatsApp Murid minimal 8 angka jika diisi.',
            'terms_agreement.required' => 'Anda harus menyetujui izin keikutsertaan kegiatan.',
            'terms_agreement.accepted' => 'Anda harus menyetujui izin keikutsertaan kegiatan.',
            'waitlist_agreement.required' => 'Anda harus menyetujui ketentuan kuota utama dan sistem cadangan.',
            'waitlist_agreement.accepted' => 'Anda harus menyetujui ketentuan kuota utama dan sistem cadangan.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('error_modal', 'Terdapat kolom formulir yang belum lengkap atau tidak valid.');
        }

        $session = (string) $request->input('session');

        // 3. Process registration atomically with DB transaction per session
        try {
            $participant = DB::transaction(function () use ($request, $session) {
                $activeYear = (string) Setting::get('event_year', '2026');
                $maxMain = (int) Setting::get("session_{$session}_quota", 90);
                $maxWaitlist = (int) Setting::get("session_{$session}_waitlist_quota", 30);

                // Lock the session participants count for the active event year
                $activeMainCount = Participant::forYear($activeYear)->where('session', $session)->where('status', 'UTAMA')->lockForUpdate()->count();
                $activeWaitlistCount = Participant::forYear($activeYear)->where('session', $session)->where('status', 'CADANGAN')->lockForUpdate()->count();

                if ($activeMainCount < $maxMain) {
                    $status = 'UTAMA';
                    $waitlistOrder = null;
                } elseif ($activeWaitlistCount < $maxWaitlist) {
                    $status = 'CADANGAN';
                    $waitlistOrder = $activeWaitlistCount + 1;
                } else {
                    throw new \Exception('QUOTA_FULL');
                }

                // Generate Unique Code with Session indicator
                $regCode = Participant::generateRegCode($session);
                $studentName = trim($request->input('student_name'));
                $autoNickname = explode(' ', $studentName)[0];

                return Participant::create([
                    'reg_code' => $regCode,
                    'event_year' => $activeYear,
                    'session' => $session,
                    'student_name' => $studentName,
                    'nickname' => $autoNickname,
                    'school_name' => trim($request->input('school_name')),
                    'student_whatsapp' => $request->filled('student_whatsapp') ? trim($request->input('student_whatsapp')) : null,
                    'gender' => $request->input('gender'),
                    'experience_level' => $request->input('experience_level'),
                    'parent_name' => null,
                    'whatsapp' => trim($request->input('whatsapp')),
                    'email' => null,
                    'status' => $status,
                    'waitlist_order' => $waitlistOrder,
                    'is_attended' => false,
                    'notes' => $request->input('notes'),
                ]);
            });

            // Auto-unlock E-Ticket for freshly registered user in this session
            session(["unlocked_tickets.{$participant->reg_code}" => true]);

            // Redirect to E-Ticket page
            $sessionLabel = $participant->session_label;
            $successMessage = $participant->status === 'UTAMA'
                ? "Selamat! Pendaftaran berhasil. Ananda {$participant->student_name} terdaftar sebagai PESERTA UTAMA ({$sessionLabel})."
                : "Pendaftaran berhasil dicatat! Karena kuota utama {$sessionLabel} telah terisi 90 kursi, ananda {$participant->student_name} masuk sebagai PESERTA CADANGAN (Nomor Antrean #{$participant->waitlist_order}).";

            return redirect()->route('ticket.show', $participant->reg_code)->with('status_message', $successMessage);

        } catch (\Exception $e) {
            if ($e->getMessage() === 'QUOTA_FULL') {
                $sessionLabel = $session === '1' ? 'Sesi 1 (07:30 - 10:00 WIB)' : 'Sesi 2 (10:30 - 12:00 WIB)';
                return back()->withInput()->with('error', "Mohon maaf, kuota kursi utama dan batas antrean cadangan untuk {$sessionLabel} telah penuh. Anda dapat memilih sesi lainnya jika masih tersedia.");
            }

            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat memproses data: ' . $e->getMessage());
        }
    }

    /**
     * Display the confirmation / E-Ticket page.
     * Protected by 4-digit parent/student phone verification unless:
     * - Admin/Panitia is logged in
     * - Unlocked in current browser session (e.g. just registered or already verified)
     * - Valid WhatsApp access token query parameter is provided
     */
    public function showTicket(Request $request, $reg_code)
    {
        $participant = Participant::where('reg_code', $reg_code)->firstOrFail();

        $isUnlocked = Auth::check() || session("unlocked_tickets.{$participant->reg_code}") === true;

        if (!$isUnlocked && $request->filled('token')) {
            $token = (string) $request->query('token');
            if (hash_equals($participant->ticket_access_token, $token)) {
                session(["unlocked_tickets.{$participant->reg_code}" => true]);
                $isUnlocked = true;
            }
        }

        $eventName = Setting::get('event_name', 'Coding for Kids and A.I. for Learning');
        $contactWhatsapp = Setting::get('contact_whatsapp', '081234567890');

        if (!$isUnlocked) {
            return view('ticket-verify', compact('participant', 'eventName', 'contactWhatsapp'));
        }

        $eventDate = Setting::get('event_date', 'Senin, 21 Desember 2026');
        $eventLocation = Setting::get('event_location', 'Laboratorium Komputer SMP Muhammadiyah 1 Yogyakarta');
        $whatsappGroupLink = Setting::get('whatsapp_group_link', 'https://chat.whatsapp.com');
        $qrSvg = \App\Services\QrCodeService::svg($participant->reg_code, 200);

        return view('ticket', compact(
            'participant',
            'qrSvg',
            'eventName',
            'eventDate',
            'eventLocation',
            'whatsappGroupLink',
            'contactWhatsapp'
        ));
    }

    /**
     * Verify 4 last digits of parent or student phone number to unlock E-Ticket.
     */
    public function verifyTicket(Request $request, $reg_code)
    {
        $participant = Participant::where('reg_code', $reg_code)->firstOrFail();

        $request->validate([
            'pin' => ['required', 'digits:4'],
        ], [
            'pin.required' => 'Masukkan 4 digit terakhir nomor HP orang tua atau siswa.',
            'pin.digits' => 'Harus berupa 4 angka terakhir nomor HP (contoh: 7890).',
        ]);

        if (!$participant->matchesLast4Phone((string) $request->input('pin'))) {
            return back()->withInput()->with('pin_error', '4 digit terakhir nomor HP tidak cocok dengan data pendaftaran ananda.');
        }

        session(["unlocked_tickets.{$participant->reg_code}" => true]);

        return redirect()->route('ticket.show', $participant->reg_code);
    }
}
