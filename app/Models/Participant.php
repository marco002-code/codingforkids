<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'reg_code',
        'event_year',
        'session',
        'student_name',
        'nickname',
        'school_name',
        'student_whatsapp',
        'gender',
        'experience_level',
        'parent_name',
        'whatsapp',
        'email',
        'status',
        'waitlist_order',
        'is_attended',
        'attended_at',
        'cancellation_reason',
        'notes',
    ];

    protected $casts = [
        'is_attended' => 'boolean',
        'attended_at' => 'datetime',
        'waitlist_order' => 'integer',
    ];

    // Scopes
    public function scopeUtama(Builder $query): Builder
    {
        return $query->where('status', 'UTAMA');
    }

    public function scopeCadangan(Builder $query): Builder
    {
        return $query->where('status', 'CADANGAN')->orderBy('waitlist_order', 'asc');
    }

    public function scopeDibatalkan(Builder $query): Builder
    {
        return $query->where('status', 'DIBATALKAN');
    }

    public function scopeAttended(Builder $query): Builder
    {
        return $query->where('is_attended', true);
    }

    public function scopeSession(Builder $query, $session): Builder
    {
        return $query->where('session', (string) $session);
    }

    public function scopeForYear(Builder $query, ?string $year = null): Builder
    {
        $targetYear = $year ?: (string) Setting::get('event_year', '2026');
        return $query->where('event_year', $targetYear);
    }

    /**
     * Format dynamic certificate number using setting template.
     * Supports {code} and {year} placeholders.
     */
    public function getFormattedCertNumberAttribute(): string
    {
        $template = (string) Setting::get('cert_number_format', '365.{code}/PER/III.4.AU.201/O/{year}');
        $year = $this->event_year ?: (string) Setting::get('event_year', '2026');

        return str_replace(['{code}', '{year}'], [$this->reg_code, $year], $template);
    }

    /**
     * Get human-readable session label with time.
     */
    public function getSessionLabelAttribute(): string
    {
        $session = $this->session === '2' ? '2' : '1';
        $name = Setting::get("session_{$session}_name", $session === '2' ? 'Sesi 2 (Siang)' : 'Sesi 1 (Pagi)');
        $time = Setting::get("session_{$session}_time", $session === '2' ? '10:30 – 12:00 WIB' : '07:30 – 10:00 WIB');
        return "{$name}: {$time}";
    }

    public function getSessionTimeAttribute(): string
    {
        $session = $this->session === '2' ? '2' : '1';
        return Setting::get("session_{$session}_time", $session === '2' ? '10:30 – 12:00 WIB' : '07:30 – 10:00 WIB');
    }

    public function getSessionNameAttribute(): string
    {
        $session = $this->session === '2' ? '2' : '1';
        return Setting::get("session_{$session}_name", $session === '2' ? 'Sesi 2 (Siang)' : 'Sesi 1 (Pagi)');
    }

    /**
     * Format WhatsApp phone number to standard international 628xxx.
     */
    public function getFormattedWhatsappAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', $this->whatsapp ?? '');
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }
        return $phone;
    }

    /**
     * Generate direct WhatsApp link.
     */
    public function getWhatsappUrlAttribute(): string
    {
        return "https://wa.me/" . $this->formatted_whatsapp;
    }

    /**
     * Deterministic access token for direct WhatsApp E-Ticket links.
     */
    public function getTicketAccessTokenAttribute(): string
    {
        return substr(hash_hmac('sha256', $this->reg_code . '|' . $this->whatsapp, (string) config('app.key')), 0, 12);
    }

    /**
     * Verify whether a 4-digit PIN matches the last 4 digits of parent or student phone number.
     */
    public function matchesLast4Phone(string $input): bool
    {
        $digits = preg_replace('/[^0-9]/', '', $input);
        if (strlen($digits) !== 4) {
            return false;
        }

        $parentClean = preg_replace('/[^0-9]/', '', (string) $this->whatsapp);
        if (strlen($parentClean) >= 4 && substr($parentClean, -4) === $digits) {
            return true;
        }

        $studentClean = preg_replace('/[^0-9]/', '', (string) $this->student_whatsapp);
        if (strlen($studentClean) >= 4 && substr($studentClean, -4) === $digits) {
            return true;
        }

        return false;
    }

    /**
     * Generate WhatsApp link with ticket confirmation text.
     */
    public function getWhatsappConfirmationUrlAttribute(): string
    {
        $eventName = Setting::get('event_name', 'Coding for Kids & A.I. for Learning');
        $eventDate = Setting::get('event_date', 'Senin, 21 Desember 2026');
        $ticketUrl = route('ticket.show', ['reg_code' => $this->reg_code, 'token' => $this->ticket_access_token]);
        $sessionInfo = $this->session_label;
        
        if ($this->status === 'UTAMA') {
            $text = "Assalamu'alaikum wrwb.\n\n"
                  . "Pendaftaran ananda *{$this->student_name}* untuk workshop *{$eventName}* telah *TERKONFIRMASI SEBAGAI PESERTA UTAMA*\n\n"
                  . "- *Kode Registrasi:* {$this->reg_code}\n"
                  . "- *Pilihan Sesi:* {$sessionInfo}\n"
                  . "- *Jadwal Acara:* {$eventDate}\n"
                  . "- *Lihat E-Ticket:* {$ticketUrl}\n\n"
                  . "Loket Registrasi dan Pembukaan Ruang Multimedia Lantai 1, disamping Pusat Informasi\n"
                  . "dari gerbang masuk tengok kiri.\n\n"
                  . "Sebaiknya hadir 15 menit sebelum acara dimulai agar bisa tepat waktu.\n\n"
                  . "terima kasih,\n\n"
                  . "Mohon simpan tiket ini dan tunjukkan saat registrasi ulang. Sampai jumpa di lokasi acara!";
        } elseif ($this->status === 'CADANGAN') {
            $text = "Halo Bapak/Ibu {$this->parent_name},\n\n"
                  . "Terima kasih telah mendaftarkan *{$this->student_name}* untuk workshop *{$eventName}*.\n\n"
                  . "Saat ini ananda tercatat sebagai *PESERTA CADANGAN (Antrean #{$this->waitlist_order})* untuk *{$sessionInfo}*\n"
                  . "- *Kode Registrasi:* {$this->reg_code}\n"
                  . "- *Cek Status Antrean:* {$ticketUrl}\n\n"
                  . "Panitia akan menghubungi Anda paling lambat H-2 apabila terdapat peserta utama yang berhalangan hadir.";
        } else {
            $text = "Halo Bapak/Ibu {$this->parent_name},\n\n"
                  . "Status pendaftaran *{$this->student_name}* ({$this->reg_code}) untuk {$sessionInfo} saat ini adalah *DIBATALKAN*.\n"
                  . "Silakan hubungi panitia jika terdapat pertanyaan. Terima kasih.";
        }

        return "https://wa.me/" . $this->formatted_whatsapp . "?text=" . rawurlencode($text);
    }

    /**
     * Generate WhatsApp notification URL when promoted to UTAMA.
     */
    public function getWhatsappPromotedUrlAttribute(): string
    {
        $eventName = Setting::get('event_name', 'Coding for Kids & A.I. for Learning');
        $eventDate = Setting::get('event_date', 'Senin, 21 Desember 2026');
        $ticketUrl = route('ticket.show', ['reg_code' => $this->reg_code, 'token' => $this->ticket_access_token]);
        $groupUrl = Setting::get('whatsapp_group_link', 'https://chat.whatsapp.com');
        $sessionInfo = $this->session_label;

        $text = "*KABAR GEMBIRA! PROMOSI PESERTA UTAMA*\n\n"
              . "Halo Bapak/Ibu {$this->parent_name},\n"
              . "Kami menginformasikan bahwa kursi utama telah tersedia untuk ananda *{$this->student_name}* dalam kegiatan *{$eventName}*!\n\n"
              . "Status ananda resmi *DIPROMOSIKAN MENJADI PESERTA UTAMA*\n"
              . "- *Kode Registrasi:* {$this->reg_code}\n"
              . "- *Jadwal Sesi:* {$sessionInfo}\n"
              . "- *Waktu:* {$eventDate}\n"
              . "- *E-Ticket Resmi:* {$ticketUrl}\n\n"
              . "Mohon segera bergabung ke Grup WhatsApp Koordinasi Peserta:\n{$groupUrl}\n\n"
              . "Terima kasih dan sampai jumpa!";

        return "https://wa.me/" . $this->formatted_whatsapp . "?text=" . rawurlencode($text);
    }

    /**
     * Generate 5 unique random uppercase letters for registration code (e.g. KMPXW).
     * Easy to read, remember, and quick for panitia presensi.
     */
    public static function generateRegCode($session = '1'): string
    {
        $letters = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $maxIndex = strlen($letters) - 1;

        do {
            $code = '';
            for ($i = 0; $i < 5; $i++) {
                $code .= $letters[random_int(0, $maxIndex)];
            }
        } while (static::where('reg_code', $code)->exists());

        return $code;
    }
}
