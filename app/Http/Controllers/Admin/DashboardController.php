<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    /**
     * Admin Overview Dashboard with Dual Session Breakdown.
     */
    public function index()
    {
        $activeYear = (string) Setting::get('event_year', '2026');

        // Session 1
        $s1Name = Setting::get('session_1_name', 'Sesi 1 (Pagi)');
        $s1Time = Setting::get('session_1_time', '07:30 – 10:00 WIB');
        $s1Max = (int) Setting::get('session_1_quota', 90);
        $s1WaitlistMax = (int) Setting::get('session_1_waitlist_quota', 30);
        $s1Utama = Participant::forYear($activeYear)->session('1')->utama()->count();
        $s1Cadangan = Participant::forYear($activeYear)->session('1')->cadangan()->count();
        $s1Attended = Participant::forYear($activeYear)->session('1')->utama()->attended()->count();
        $s1Remaining = max(0, $s1Max - $s1Utama);

        // Session 2
        $s2Name = Setting::get('session_2_name', 'Sesi 2 (Siang)');
        $s2Time = Setting::get('session_2_time', '10:30 – 12:00 WIB');
        $s2Max = (int) Setting::get('session_2_quota', 90);
        $s2WaitlistMax = (int) Setting::get('session_2_waitlist_quota', 30);
        $s2Utama = Participant::forYear($activeYear)->session('2')->utama()->count();
        $s2Cadangan = Participant::forYear($activeYear)->session('2')->cadangan()->count();
        $s2Attended = Participant::forYear($activeYear)->session('2')->utama()->attended()->count();
        $s2Remaining = max(0, $s2Max - $s2Utama);

        // Global Totals
        $totalMax = $s1Max + $s2Max;
        $totalAll = Participant::forYear($activeYear)->count();
        $totalUtama = $s1Utama + $s2Utama;
        $totalCadangan = $s1Cadangan + $s2Cadangan;
        $totalDibatalkan = Participant::forYear($activeYear)->dibatalkan()->count();
        $totalAttended = $s1Attended + $s2Attended;
        $totalRemaining = $s1Remaining + $s2Remaining;

        $recentParticipants = Participant::forYear($activeYear)->orderBy('id', 'desc')->take(10)->get();
        $waitlistS1 = Participant::forYear($activeYear)->session('1')->cadangan()->take(4)->get();
        $waitlistS2 = Participant::forYear($activeYear)->session('2')->cadangan()->take(4)->get();

        return view('admin.dashboard', compact(
            's1Name', 's1Time', 's1Max', 's1WaitlistMax', 's1Utama', 's1Cadangan', 's1Attended', 's1Remaining',
            's2Name', 's2Time', 's2Max', 's2WaitlistMax', 's2Utama', 's2Cadangan', 's2Attended', 's2Remaining',
            'totalMax', 'totalAll', 'totalUtama', 'totalCadangan', 'totalDibatalkan', 'totalAttended', 'totalRemaining',
            'recentParticipants', 'waitlistS1', 'waitlistS2', 'activeYear'
        ));
    }

    /**
     * Participant List with Session Filters, Search & Year Archive.
     */
    public function participants(Request $request)
    {
        $tab = $request->query('tab', 'utama'); // 'utama', 'cadangan', 'dibatalkan', 'all'
        $sessionFilter = $request->query('session', ''); // '', '1', '2'
        $search = trim($request->query('search', ''));
        $gender = $request->query('gender', '');
        $activeYear = (string) Setting::get('event_year', '2026');
        $selectedYear = (string) $request->query('year', $activeYear);

        $availableYears = Participant::query()
            ->select('event_year')
            ->distinct()
            ->whereNotNull('event_year')
            ->where('event_year', '!=', '')
            ->orderBy('event_year', 'desc')
            ->pluck('event_year')
            ->toArray();

        if (!in_array($activeYear, $availableYears, true)) {
            array_unshift($availableYears, $activeYear);
        }

        $query = Participant::query();

        // Filter Year (Archive)
        if ($selectedYear !== 'all') {
            $query->forYear($selectedYear);
        }

        // Filter Session
        if ($sessionFilter && in_array($sessionFilter, ['1', '2'])) {
            $query->where('session', $sessionFilter);
        }

        // Filter Tab Status
        if ($tab === 'utama') {
            $query->utama()->orderBy('session', 'asc')->orderBy('id', 'asc');
        } elseif ($tab === 'cadangan') {
            $query->cadangan()->orderBy('session', 'asc');
        } elseif ($tab === 'dibatalkan') {
            $query->dibatalkan()->orderBy('updated_at', 'desc');
        } else {
            $query->orderBy('id', 'desc');
        }

        // Search
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reg_code', 'LIKE', "%{$search}%")
                  ->orWhere('student_name', 'LIKE', "%{$search}%")
                  ->orWhere('nickname', 'LIKE', "%{$search}%")
                  ->orWhere('parent_name', 'LIKE', "%{$search}%")
                  ->orWhere('whatsapp', 'LIKE', "%{$search}%")
                  ->orWhere('school_name', 'LIKE', "%{$search}%");
            });
        }

        if ($gender && in_array($gender, ['L', 'P'])) {
            $query->where('gender', $gender);
        }

        $participants = $query->paginate(25)->withQueryString();

        // Calculate dynamic counts based on year & session filter
        $countQuery = function ($status = null) use ($sessionFilter, $selectedYear) {
            $q = Participant::query();
            if ($selectedYear !== 'all') {
                $q->forYear($selectedYear);
            }
            if ($sessionFilter && in_array($sessionFilter, ['1', '2'])) {
                $q->where('session', $sessionFilter);
            }
            if ($status) {
                $q->where('status', $status);
            }
            return $q->count();
        };

        $counts = [
            'utama' => $countQuery('UTAMA'),
            'cadangan' => $countQuery('CADANGAN'),
            'dibatalkan' => $countQuery('DIBATALKAN'),
            'all' => $countQuery(),
        ];

        return view('admin.participants', compact(
            'participants', 'tab', 'sessionFilter', 'search', 'gender', 'counts',
            'activeYear', 'selectedYear', 'availableYears'
        ));
    }

    /**
     * Dedicated Attendance & Live Check-in workstation for Event Day.
     */
    public function attendance(Request $request)
    {
        $sessionFilter = $request->query('session', ''); // '', '1', '2'
        $statusFilter = $request->query('status', ''); // '', 'attended', 'unattended'
        $search = trim($request->query('search', ''));
        $activeYear = (string) Setting::get('event_year', '2026');

        // Attendance stats
        $s1Name = Setting::get('session_1_name', 'Sesi 1 (Pagi)');
        $s1Time = Setting::get('session_1_time', '07:30 – 10:00 WIB');
        $s1Max = (int) Setting::get('session_1_quota', 90);

        $s2Name = Setting::get('session_2_name', 'Sesi 2 (Siang)');
        $s2Time = Setting::get('session_2_time', '10:30 – 12:00 WIB');
        $s2Max = (int) Setting::get('session_2_quota', 90);

        $s1TotalUtama = Participant::forYear($activeYear)->session('1')->utama()->count();
        $s1Attended = Participant::forYear($activeYear)->session('1')->utama()->attended()->count();
        $s1Percent = $s1TotalUtama > 0 ? round(($s1Attended / $s1TotalUtama) * 100) : 0;

        $s2TotalUtama = Participant::forYear($activeYear)->session('2')->utama()->count();
        $s2Attended = Participant::forYear($activeYear)->session('2')->utama()->attended()->count();
        $s2Percent = $s2TotalUtama > 0 ? round(($s2Attended / $s2TotalUtama) * 100) : 0;

        $totalAttended = $s1Attended + $s2Attended;
        $totalUtama = $s1TotalUtama + $s2TotalUtama;
        $totalPercent = $totalUtama > 0 ? round(($totalAttended / $totalUtama) * 100) : 0;

        // Query participants (exclude DIBATALKAN by default)
        $query = Participant::forYear($activeYear)->where('status', '!=', 'DIBATALKAN');

        if ($sessionFilter && in_array($sessionFilter, ['1', '2'])) {
            $query->where('session', $sessionFilter);
        }

        if ($statusFilter === 'attended') {
            $query->where('is_attended', true)->orderBy('attended_at', 'desc');
        } elseif ($statusFilter === 'unattended') {
            $query->where('is_attended', false)->orderBy('student_name', 'asc');
        } else {
            $query->orderBy('is_attended', 'desc')->orderBy('attended_at', 'desc')->orderBy('id', 'desc');
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reg_code', 'LIKE', "%{$search}%")
                  ->orWhere('student_name', 'LIKE', "%{$search}%")
                  ->orWhere('school_name', 'LIKE', "%{$search}%")
                  ->orWhere('whatsapp', 'LIKE', "%{$search}%");
            });
        }

        $participants = $query->paginate(25)->withQueryString();

        $recentCheckIns = Participant::forYear($activeYear)->where('is_attended', true)
            ->orderBy('attended_at', 'desc')
            ->take(8)
            ->get();

        return view('admin.attendance', compact(
            'participants',
            'sessionFilter',
            'statusFilter',
            'search',
            's1Name', 's1Time', 's1Max', 's1TotalUtama', 's1Attended', 's1Percent',
            's2Name', 's2Time', 's2Max', 's2TotalUtama', 's2Attended', 's2Percent',
            'totalAttended', 'totalUtama', 'totalPercent',
            'recentCheckIns'
        ));
    }

    /**
     * Promote a Cadangan (Waitlist) participant to Utama within their session.
     */
    public function promote(Participant $participant)
    {
        if ($participant->status !== 'CADANGAN') {
            return back()->with('error', 'Hanya peserta dengan status CADANGAN yang dapat dipromosikan.');
        }

        $session = $participant->session;

        DB::transaction(function () use ($participant, $session) {
            $participant->update([
                'status' => 'UTAMA',
                'waitlist_order' => null,
            ]);

            // Re-sequence remaining waitlist order for this session
            $cadanganList = Participant::session($session)->cadangan()->get();
            $order = 1;
            foreach ($cadanganList as $item) {
                if ($item->waitlist_order !== $order) {
                    $item->update(['waitlist_order' => $order]);
                }
                $order++;
            }
        });

        $waLink = $participant->whatsapp_promoted_url;

        return back()->with([
            'success' => "Peserta {$participant->student_name} ({$participant->reg_code}) berhasil dipromosikan menjadi PESERTA UTAMA {$participant->session_label}!",
            'promoted_wa_url' => $waLink,
            'promoted_name' => $participant->student_name,
        ]);
    }

    /**
     * Cancel a participant (e.g. withdraws/mengundurkan diri).
     * If an UTAMA participant cancels, automatically promote the top waitlist candidate in that session!
     */
    public function cancel(Request $request, Participant $participant)
    {
        $reason = $request->input('reason', 'Mengundurkan diri / berhalangan hadir.');
        $session = $participant->session;
        $wasUtama = ($participant->status === 'UTAMA');
        $wasCadangan = ($participant->status === 'CADANGAN');

        $promotedCandidate = null;

        DB::transaction(function () use ($participant, $reason, $session, $wasUtama, $wasCadangan, &$promotedCandidate) {
            $participant->update([
                'status' => 'DIBATALKAN',
                'waitlist_order' => null,
                'cancellation_reason' => $reason,
            ]);

            // Jika peserta UTAMA mengundurkan diri / dibatalkan, otomatis naikkan antrean cadangan #1 menjadi UTAMA
            if ($wasUtama) {
                $nextCandidate = Participant::session($session)->cadangan()->orderBy('waitlist_order', 'asc')->first();
                if ($nextCandidate) {
                    $nextCandidate->update([
                        'status' => 'UTAMA',
                        'waitlist_order' => null,
                    ]);
                    $promotedCandidate = $nextCandidate;
                }
            }

            // Urutkan ulang sisa peserta cadangan pada sesi ini (urutan 1, 2, 3...)
            if ($wasCadangan || $promotedCandidate) {
                $cadanganList = Participant::session($session)->cadangan()->orderBy('waitlist_order', 'asc')->get();
                $order = 1;
                foreach ($cadanganList as $item) {
                    if ($item->waitlist_order !== $order) {
                        $item->update(['waitlist_order' => $order]);
                    }
                    $order++;
                }
            }
        });

        if ($promotedCandidate) {
            return back()->with([
                'success' => "Peserta Utama {$participant->student_name} ({$participant->reg_code}) telah berhasil dicatat mengundurkan diri. Sistem OTOMATIS mempromosikan peserta cadangan antrean #1: {$promotedCandidate->student_name} ({$promotedCandidate->reg_code}) menjadi PESERTA UTAMA {$promotedCandidate->session_label}!",
                'promoted_wa_url' => $promotedCandidate->whatsapp_promoted_url,
                'promoted_name' => $promotedCandidate->student_name,
            ]);
        }

        return back()->with('success', "Pendaftaran {$participant->student_name} ({$participant->reg_code}) berhasil dibatalkan.");
    }

    /**
     * Restore a canceled participant into their session.
     */
    public function restore(Participant $participant)
    {
        if ($participant->status !== 'DIBATALKAN') {
            return back()->with('error', 'Peserta tidak berstatus dibatalkan.');
        }

        $session = $participant->session;
        $maxMain = (int) Setting::get("session_{$session}_quota", 90);
        $currentUtama = Participant::session($session)->utama()->count();

        if ($currentUtama < $maxMain) {
            $participant->update([
                'status' => 'UTAMA',
                'waitlist_order' => null,
                'cancellation_reason' => null,
            ]);
            $msg = "Peserta {$participant->student_name} berhasil dipulihkan sebagai PESERTA UTAMA ({$participant->session_label}).";
        } else {
            $waitlistCount = Participant::session($session)->cadangan()->count();
            $participant->update([
                'status' => 'CADANGAN',
                'waitlist_order' => $waitlistCount + 1,
                'cancellation_reason' => null,
            ]);
            $msg = "Kuota utama penuh. Peserta {$participant->student_name} dipulihkan sebagai PESERTA CADANGAN (Antrean #{$participant->waitlist_order} {$participant->session_label}).";
        }

        return back()->with('success', $msg);
    }

    /**
     * Delete a participant permanently.
     * If an UTAMA participant was deleted, automatically promote the top waitlist candidate!
     */
    public function destroy(Participant $participant)
    {
        $name = $participant->student_name;
        $regCode = $participant->reg_code;
        $session = $participant->session;
        $sessionLabel = $participant->session_label;
        $wasUtama = ($participant->status === 'UTAMA');
        $wasCadangan = ($participant->status === 'CADANGAN');

        $promotedCandidate = null;

        DB::transaction(function () use ($participant, $session, $wasUtama, $wasCadangan, &$promotedCandidate) {
            $participant->delete();

            // Jika peserta UTAMA dihapus, otomatis promosikan antrean cadangan #1 menjadi UTAMA
            if ($wasUtama) {
                $nextCandidate = Participant::session($session)->cadangan()->orderBy('waitlist_order', 'asc')->first();
                if ($nextCandidate) {
                    $nextCandidate->update([
                        'status' => 'UTAMA',
                        'waitlist_order' => null,
                    ]);
                    $promotedCandidate = $nextCandidate;
                }
            }

            // Urutkan ulang sisa peserta cadangan pada sesi ini
            if ($wasCadangan || $promotedCandidate) {
                $cadanganList = Participant::session($session)->cadangan()->orderBy('waitlist_order', 'asc')->get();
                $order = 1;
                foreach ($cadanganList as $item) {
                    if ($item->waitlist_order !== $order) {
                        $item->update(['waitlist_order' => $order]);
                    }
                    $order++;
                }
            }
        });

        if ($promotedCandidate) {
            return back()->with([
                'success' => "Data pendaftaran {$name} ({$regCode}) telah berhasil dihapus. Sistem OTOMATIS mempromosikan cadangan antrean #1: {$promotedCandidate->student_name} ({$promotedCandidate->reg_code}) menjadi PESERTA UTAMA {$sessionLabel}!",
                'promoted_wa_url' => $promotedCandidate->whatsapp_promoted_url,
                'promoted_name' => $promotedCandidate->student_name,
            ]);
        }

        return back()->with('success', "Data pendaftaran {$name} ({$regCode}) telah berhasil dihapus secara permanen dari sistem.");
    }

    /**
     * Toggle Check-in status.
     */
    public function toggleCheckIn(Participant $participant)
    {
        $newStatus = !$participant->is_attended;
        $participant->update([
            'is_attended' => $newStatus,
            'attended_at' => $newStatus ? now() : null,
        ]);

        $statusText = $newStatus ? 'Hadir' : 'Batal Hadir';
        return back()->with('success', "Status absensi {$participant->student_name} ({$participant->session_label}) berhasil diubah: {$statusText}.");
    }

    /**
     * Quick Check-in via search bar / QR scanner / Camera scanner with session awareness.
     */
    public function quickCheckIn(Request $request)
    {
        $rawQuery = trim($request->input('code', ''));

        if (empty($rawQuery)) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Masukkan Kode Registrasi atau Nama Siswa.'], 400);
            }
            return back()->with('error', 'Masukkan Kode Registrasi atau Nama Siswa untuk check-in.');
        }

        // Clean query: if full URL was scanned, extract the code
        $code = $rawQuery;
        if (preg_match('#/(?:ticket)/([A-Za-z0-9\-]+)#', $rawQuery, $matches)) {
            $code = $matches[1];
        } elseif (preg_match('/[?&]code=([A-Za-z0-9\-]+)/', $rawQuery, $matches)) {
            $code = $matches[1];
        }

        $codeUpper = strtoupper($code);

        $participant = Participant::where('reg_code', $codeUpper)
            ->orWhere('reg_code', $code)
            ->orWhere('student_name', 'LIKE', "%{$rawQuery}%")
            ->first();

        if (!$participant) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => "Peserta dengan kode/nama '{$rawQuery}' tidak ditemukan."
                ], 404);
            }
            return back()->with('error', "Peserta dengan kode/nama '{$rawQuery}' tidak ditemukan.");
        }

        if ($participant->status === 'DIBATALKAN') {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => "Pendaftaran {$participant->student_name} ({$participant->reg_code}) berstatus DIBATALKAN."
                ], 422);
            }
            return back()->with('error', "Pendaftaran {$participant->student_name} ({$participant->reg_code}) berstatus DIBATALKAN.");
        }

        $alreadyAttended = $participant->is_attended;
        $participant->update([
            'is_attended' => true,
            'attended_at' => now(),
        ]);

        $statusMsg = $alreadyAttended
            ? "ℹ️ SUDAH PERNAH CHECK-IN SEBELUMNYA: {$participant->student_name} ({$participant->reg_code}) &bull; [{$participant->session_label}]"
            : "✅ CHECK-IN BERHASIL: {$participant->student_name} ({$participant->reg_code}) &bull; [{$participant->session_label}] &bull; Status: {$participant->status}";

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'already_attended' => $alreadyAttended,
                'student_name' => $participant->student_name,
                'reg_code' => $participant->reg_code,
                'session_label' => $participant->session_label,
                'status' => $participant->status,
                'message' => $statusMsg,
            ]);
        }

        return back()->with('success', $statusMsg);
    }

    /**
     * Export data to CSV with UTF-8 BOM, including session breakdown.
     */
    public function export(Request $request): StreamedResponse
    {
        $tab = $request->query('tab', 'all');
        $session = $request->query('session', '');
        $activeYear = (string) Setting::get('event_year', '2026');
        $year = (string) $request->query('year', $activeYear);

        $query = Participant::query();

        if ($year !== 'all') {
            $query->forYear($year);
        }

        if ($session && in_array($session, ['1', '2'])) {
            $query->where('session', $session);
        }

        if ($tab === 'utama') {
            $query->utama()->orderBy('session', 'asc')->orderBy('id', 'asc');
        } elseif ($tab === 'cadangan') {
            $query->cadangan()->orderBy('session', 'asc');
        } elseif ($tab === 'dibatalkan') {
            $query->dibatalkan()->orderBy('session', 'asc')->orderBy('id', 'asc');
        } else {
            $query->orderBy('event_year', 'desc')->orderBy('session', 'asc')->orderBy('id', 'asc');
        }

        $participants = $query->get();
        $sessionSuffix = $session ? "_sesi{$session}" : "_semuasesi";
        $yearSuffix = $year === 'all' ? '_semuatahun' : "_{$year}";
        $fileName = 'peserta_codingkids' . $yearSuffix . '_' . $tab . $sessionSuffix . '_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($participants) {
            $output = fopen('php://output', 'w');

            // UTF-8 BOM for Excel
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($output, [
                'No.',
                'Tahun Acara',
                'Kode Registrasi',
                'Pilihan Sesi',
                'Waktu Sesi',
                'Status Pendaftaran',
                'Nomor Antrean Cadangan',
                'Nama Lengkap Siswa',
                'Nama Panggilan (Name Tag)',
                'Asal Sekolah',
                'Jenis Kelamin',
                'Pengalaman Coding',
                'Nama Orang Tua / Wali',
                'No. WhatsApp',
                'Email',
                'Kehadiran Hari-H',
                'Waktu Check-in',
                'Waktu Mendaftar',
                'Keterangan / Alasan Pembatalan',
            ]);

            $no = 1;
            foreach ($participants as $p) {
                fputcsv($output, [
                    $no++,
                    $p->event_year ?? '2026',
                    $p->reg_code,
                    'Sesi ' . $p->session,
                    $p->session_time,
                    $p->status,
                    $p->waitlist_order ?? '-',
                    $p->student_name,
                    $p->nickname,
                    $p->school_name,
                    $p->gender === 'L' ? 'Laki-laki' : 'Perempuan',
                    $p->experience_level,
                    $p->parent_name,
                    $p->whatsapp,
                    $p->email ?? '-',
                    $p->is_attended ? 'HADIR' : 'BELUM',
                    $p->is_attended ? $p->session_time : '-',
                    $p->created_at->format('d/m/Y H:i:s'),
                    $p->cancellation_reason ?? $p->notes ?? '-',
                ]);
            }

            fclose($output);
        }, 200, $headers);
    }

    /**
     * Show event & dual-session settings.
     */
    public function settings(Request $request)
    {
        $settings = Setting::all()->keyBy('key');
        $activeTab = $request->query('tab', 'event');
        $activeSession = (int) $request->query('session', 1);
        if (!in_array($activeSession, [1, 2])) {
            $activeSession = 1;
        }

        $session1Rundown = Setting::getRundown(1);
        $session2Rundown = Setting::getRundown(2);

        $s1Time = $settings['session_1_time']->value ?? '07:30 – 10:00 WIB';
        $s2Time = $settings['session_2_time']->value ?? '10:30 – 12:00 WIB';

        $s1TotalMinutes = Setting::calculateRundownTotalMinutes($session1Rundown);
        $s2TotalMinutes = Setting::calculateRundownTotalMinutes($session2Rundown);

        $s1TargetMinutes = Setting::calculateMinutes($s1Time);
        $s2TargetMinutes = Setting::calculateMinutes($s2Time);

        return view('admin.settings', compact(
            'settings', 'activeTab', 'activeSession',
            'session1Rundown', 'session2Rundown',
            's1Time', 's2Time',
            's1TotalMinutes', 's2TotalMinutes',
            's1TargetMinutes', 's2TargetMinutes'
        ));
    }

    /**
     * Update dual-session and event settings.
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'event_name' => 'required|string|max:150',
            'event_year' => 'nullable|digits:4',
            'event_tagline' => 'nullable|string|max:200',
            'event_subtitle' => 'nullable|string|max:250',
            'event_date' => 'required|string|max:100',
            'event_location' => 'required|string|max:200',
            'school_name' => 'nullable|string|max:150',
            'principal_name' => 'nullable|string|max:150',
            'principal_nbm' => 'nullable|string|max:60',
            'cert_number_format' => 'nullable|string|max:150',
            'cert_subtitle' => 'nullable|string|max:250',
            
            'session_1_name' => 'required|string|max:100',
            'session_1_time' => 'required|string|max:100',
            'session_1_quota' => 'required|integer|min:1',
            'session_1_waitlist_quota' => 'required|integer|min:0',

            'session_2_name' => 'required|string|max:100',
            'session_2_time' => 'required|string|max:100',
            'session_2_quota' => 'required|integer|min:1',
            'session_2_waitlist_quota' => 'required|integer|min:0',

            'registration_status' => 'required|in:OPEN,CLOSED',
            'publish_selected_participants' => 'nullable|in:0,1',
            'whatsapp_group_link' => 'nullable|url|max:200',
            'contact_whatsapp' => 'nullable|string|max:30',
            'contact_email' => 'nullable|email|max:100',
        ]);

        Setting::set('publish_selected_participants', $request->input('publish_selected_participants', '0'), 'announcement', 'Publikasi Daftar Peserta Terpilih');

        foreach ($request->only([
            'event_name',
            'event_year',
            'event_tagline',
            'event_subtitle',
            'event_date',
            'event_location',
            'school_name',
            'principal_name',
            'principal_nbm',
            'cert_number_format',
            'cert_subtitle',
            'session_1_name',
            'session_1_time',
            'session_1_quota',
            'session_1_waitlist_quota',
            'session_2_name',
            'session_2_time',
            'session_2_quota',
            'session_2_waitlist_quota',
            'registration_status',
            'whatsapp_group_link',
            'contact_whatsapp',
            'contact_email',
        ]) as $key => $value) {
            if ($value !== null) {
                Setting::set($key, $value);
            }
        }

        $tab = $request->input('redirect_tab', 'event');

        return redirect()->route('admin.settings', ['tab' => $tab])
            ->with('success', 'Pengaturan sesi kegiatan & kuota pendaftaran berhasil diperbarui.');
    }

    /**
     * Update or reset stack materi / rundown for a session.
     */
    public function updateRundown(Request $request)
    {
        $session = (int) $request->input('session', 1);
        if (!in_array($session, [1, 2])) {
            $session = 1;
        }

        // Reset to default 5 stacks if requested
        if ($request->has('reset_default')) {
            $default = Setting::defaultRundown($session);
            Setting::set("session_{$session}_rundown", json_encode($default, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), 'rundown', "Stack Materi Sesi {$session}");
            return redirect()->route('admin.settings', ['tab' => 'rundown', 'session' => $session])
                ->with('success', "Stack materi Sesi {$session} berhasil direset ke format default 5 stack.");
        }

        $items = $request->input('items', []);
        $cleaned = [];

        if (is_array($items)) {
            foreach ($items as $item) {
                $time = trim($item['time'] ?? '');
                $title = trim($item['title'] ?? '');
                $description = trim($item['description'] ?? '');
                $duration = trim($item['duration'] ?? '');
                $type = trim($item['type'] ?? 'default');

                if ($duration === '' && !empty($time)) {
                    $duration = Setting::calculateDuration($time);
                }

                if (!empty($time) || !empty($title)) {
                    $cleaned[] = [
                        'time' => $time,
                        'title' => $title,
                        'description' => $description,
                        'duration' => $duration,
                        'type' => in_array($type, ['default', 'blue', 'amber', 'purple', 'emerald']) ? $type : 'default',
                    ];
                }
            }
        }

        if (empty($cleaned)) {
            return back()->with('error', 'Minimal harus ada 1 stack materi yang disimpan.');
        }

        Setting::set("session_{$session}_rundown", json_encode($cleaned, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), 'rundown', "Stack Materi Sesi {$session}");

        return redirect()->route('admin.settings', ['tab' => 'rundown', 'session' => $session])
            ->with('success', "Stack materi rundown Sesi {$session} berhasil diperbarui (" . count($cleaned) . " stack materi).");
    }

    /**
     * Toggle publishing status for selected participants announcement.
     */
    public function togglePublishSelected()
    {
        $current = Setting::get('publish_selected_participants', '0');
        $newStatus = ($current === '1' || $current === 1 || $current === true) ? '0' : '1';
        Setting::set('publish_selected_participants', $newStatus, 'announcement', 'Publikasi Daftar Peserta Terpilih');

        $msg = ($newStatus === '1')
            ? '✅ Pengumuman Daftar Peserta Terpilih Berhasil DIPUBLIKASIKAN ke publik!'
            : '🔒 Pengumuman Daftar Peserta Terpilih diubah menjadi DRAF (Masyarakat umum melihat pesan: "Data Pendaftar dalam Proses Konfirmasi dan Validasi").';

        return back()->with('success', $msg);
    }

    /**
     * List of attended participants eligible for certificate printing/downloading.
     */
    public function certificates(Request $request)
    {
        $sessionFilter = $request->query('session', '');
        $search = trim((string) $request->query('search', ''));
        $activeYear = (string) Setting::get('event_year', '2026');
        $selectedYear = (string) $request->query('year', $activeYear);

        $s1Name = Setting::get('session_1_name', 'Sesi 1 (Pagi)');
        $s2Name = Setting::get('session_2_name', 'Sesi 2 (Siang)');

        $baseQuery = Participant::where('is_attended', true)->where('status', '!=', 'DIBATALKAN');
        if ($selectedYear !== 'all') {
            $baseQuery->forYear($selectedYear);
        }

        $totalAttended = (clone $baseQuery)->count();
        $s1Attended = (clone $baseQuery)->session('1')->count();
        $s2Attended = (clone $baseQuery)->session('2')->count();

        $query = clone $baseQuery;

        if ($sessionFilter && in_array($sessionFilter, ['1', '2'])) {
            $query->where('session', $sessionFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reg_code', 'LIKE', "%{$search}%")
                  ->orWhere('student_name', 'LIKE', "%{$search}%")
                  ->orWhere('school_name', 'LIKE', "%{$search}%");
            });
        }

        $participants = $query->orderBy('attended_at', 'desc')
            ->orderBy('student_name', 'asc')
            ->paginate(25)
            ->withQueryString();

        return view('admin.certificates', compact(
            'participants',
            'sessionFilter',
            'search',
            's1Name',
            's2Name',
            'totalAttended',
            's1Attended',
            's2Attended'
        ));
    }

    /**
     * Download PDF certificate for an attended participant from admin panel.
     */
    public function downloadCertificate(Participant $participant)
    {
        if ($participant->status === 'DIBATALKAN' || !$participant->is_attended) {
            return back()->with('error', "Peserta {$participant->student_name} ({$participant->reg_code}) belum tercatat hadir sehingga sertifikat belum dapat dicetak.");
        }

        return \App\Http\Controllers\CertificateController::buildPdfResponse($participant);
    }
}
