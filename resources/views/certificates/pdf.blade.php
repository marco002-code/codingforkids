<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat - {{ $participant->student_name }} ({{ $participant->reg_code }})</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 209mm;
            overflow: hidden;
            font-family: DejaVu Sans, sans-serif;
            color: #0b2347;
            background-color: #fcc935;
        }
        .outer-canvas {
            width: 297mm;
            height: 209mm;
            background-color: #fcc935;
            position: relative;
            overflow: hidden;
        }
        /* Frame doodle motifs around yellow canvas */
        .doodle {
            position: absolute;
            z-index: 1;
        }
        .top-logos {
            width: 100%;
            border-collapse: collapse;
            position: relative;
            z-index: 5;
        }
        .top-logos td {
            padding: 5mm 10mm 2mm 10mm;
            vertical-align: middle;
        }
        .white-card {
            margin: 0 14mm;
            background-color: #fffef9;
            border-radius: 9mm;
            border: 3px solid #0b2347;
            padding: 2.5mm;
            height: 162mm;
            position: relative;
            z-index: 4;
            overflow: hidden;
        }
        .white-card-inner {
            width: 100%;
            height: 155.5mm;
            border: 1.5px dashed #d97706;
            border-radius: 6.5mm;
            padding: 6.5mm 14mm 5mm 14mm;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        /* Subtle decorative corner brackets inside white card */
        .corner-tl {
            position: absolute;
            top: 3mm;
            left: 3mm;
            width: 14mm;
            height: 14mm;
            border-top: 4px solid #f59e0b;
            border-left: 4px solid #f59e0b;
            border-top-left-radius: 3mm;
        }
        .corner-tr {
            position: absolute;
            top: 3mm;
            right: 3mm;
            width: 14mm;
            height: 14mm;
            border-top: 4px solid #f59e0b;
            border-right: 4px solid #f59e0b;
            border-top-right-radius: 3mm;
        }
        .corner-bl {
            position: absolute;
            bottom: 3mm;
            left: 3mm;
            width: 14mm;
            height: 14mm;
            border-bottom: 4px solid #f59e0b;
            border-left: 4px solid #f59e0b;
            border-bottom-left-radius: 3mm;
        }
        .corner-br {
            position: absolute;
            bottom: 3mm;
            right: 3mm;
            width: 14mm;
            height: 14mm;
            border-bottom: 4px solid #f59e0b;
            border-right: 4px solid #f59e0b;
            border-bottom-right-radius: 3mm;
        }
        /* Subtle watermark decorations inside white card */
        .wm-layer {
            position: absolute;
            z-index: 1;
        }
        .card-content {
            position: relative;
            z-index: 3;
        }
        .title {
            font-size: 31pt;
            font-weight: bold;
            color: #0b2347;
            letter-spacing: 3.5px;
            margin: 0;
            line-height: 1.05;
            text-transform: uppercase;
        }
        .title-divider {
            width: 68mm;
            margin: 1.5mm auto 1.5mm auto;
            border-collapse: collapse;
        }
        .title-divider td {
            padding: 0;
            vertical-align: middle;
        }
        .divider-line {
            border-top: 1.5px solid #f59e0b;
            height: 1px;
        }
        .divider-diamond {
            width: 6mm;
            text-align: center;
            font-size: 8pt;
            color: #0b2347;
        }
        .cert-number {
            font-size: 9.5pt;
            color: #0b2347;
            font-weight: bold;
            margin: 0 0 4mm 0;
            letter-spacing: 0.6px;
        }
        .presented-to {
            font-size: 11.5pt;
            color: #1e293b;
            margin: 0 0 2.5mm 0;
        }
        .student-name {
            font-family: DejaVu Serif, Georgia, serif;
            font-size: 23pt;
            font-weight: bold;
            color: #0b2347;
            margin: 0 0 1mm 0;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }
        .name-underline {
            width: 145mm;
            margin: 0 auto 2mm auto;
            border-top: 1.5px solid #f59e0b;
        }
        .school-name {
            font-size: 12pt;
            font-weight: bold;
            color: #334155;
            margin: 0 0 4.5mm 0;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .description {
            font-size: 11.2pt;
            line-height: 1.55;
            color: #1e293b;
            width: 218mm;
            margin: 0 auto 5.5mm auto;
        }
        .signature-block {
            margin-top: 2mm;
            text-align: center;
            position: relative;
        }
        .sign-title {
            font-size: 11pt;
            color: #0b2347;
            line-height: 1.38;
            margin: 0;
        }
        .sign-space {
            height: 23mm;
            position: relative;
            margin: 1mm auto;
            width: 80mm;
        }
        .sign-cap {
            position: absolute;
            left: 4mm;
            top: -5mm;
            height: 30mm;
            opacity: 0.9;
        }
        .sign-ttd {
            position: absolute;
            left: 15mm;
            top: 2mm;
            height: 20mm;
        }
        .sign-name {
            font-size: 11.5pt;
            font-weight: bold;
            color: #0b2347;
            margin: 0;
        }
        .sign-nbm {
            font-size: 10.5pt;
            color: #1e293b;
            margin: 0.5mm 0 0 0;
        }
        .bottom-code {
            position: absolute;
            bottom: 3.5mm;
            right: 8mm;
            font-size: 7.5pt;
            color: #64748b;
            z-index: 4;
        }
        .bottom-tag {
            position: absolute;
            bottom: 3.5mm;
            left: 8mm;
            font-size: 7.5pt;
            color: #b45309;
            font-weight: bold;
            letter-spacing: 0.5px;
            z-index: 4;
        }
    </style>
</head>
<body>
    <div class="outer-canvas">
        <!-- OUTER YELLOW FRAME MOTIFS (Coding, Laptop, Paper Plane, Lightbulb, Pixels) -->
        <!-- Top: Laptop doodle -->
        <svg class="doodle" style="top: -2mm; left: 74mm; width: 32mm; height: 22mm;" viewBox="0 0 120 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="20" y="10" width="80" height="48" rx="5" stroke="#d97706" stroke-width="3" opacity="0.45"/>
            <line x1="30" y1="22" x2="65" y2="22" stroke="#d97706" stroke-width="2.5" opacity="0.35"/>
            <line x1="30" y1="32" x2="82" y2="32" stroke="#d97706" stroke-width="2.5" opacity="0.35"/>
            <line x1="30" y1="42" x2="55" y2="42" stroke="#d97706" stroke-width="2.5" opacity="0.35"/>
            <polygon points="8,62 112,62 102,72 18,72" stroke="#d97706" stroke-width="3" opacity="0.45"/>
        </svg>

        <!-- Top: Paper plane doodle -->
        <svg class="doodle" style="top: 1mm; left: 152mm; width: 28mm; height: 20mm;" viewBox="0 0 110 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <polygon points="10,45 100,12 68,70 50,48" stroke="#d97706" stroke-width="3" stroke-linejoin="round" opacity="0.48"/>
            <line x1="100" y1="12" x2="50" y2="48" stroke="#d97706" stroke-width="2.5" opacity="0.42"/>
            <line x1="50" y1="48" x2="54" y2="66" stroke="#d97706" stroke-width="2.5" opacity="0.42"/>
        </svg>

        <!-- Top-right: Lightbulb doodle -->
        <svg class="doodle" style="top: 0; left: 222mm; width: 24mm; height: 24mm;" viewBox="0 0 90 90" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="45" cy="36" r="22" stroke="#d97706" stroke-width="3" opacity="0.45"/>
            <path d="M35,55 L55,55 L52,68 L38,68 Z" stroke="#d97706" stroke-width="2.5" opacity="0.45"/>
            <line x1="45" y1="4" x2="45" y2="10" stroke="#d97706" stroke-width="2.5" opacity="0.45"/>
            <line x1="15" y1="20" x2="21" y2="24" stroke="#d97706" stroke-width="2.5" opacity="0.45"/>
            <line x1="75" y1="20" x2="69" y2="24" stroke="#d97706" stroke-width="2.5" opacity="0.45"/>
        </svg>

        <!-- Left side: Geometric pixel blocks -->
        <svg class="doodle" style="top: 66mm; left: 1mm; width: 14mm; height: 48mm;" viewBox="0 0 50 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="6" y="8" width="18" height="18" rx="2" stroke="#d97706" stroke-width="2.5" opacity="0.45"/>
            <rect x="18" y="34" width="14" height="14" rx="2" fill="#f59e0b" opacity="0.4"/>
            <rect x="4" y="56" width="12" height="12" rx="2" stroke="#0b2347" stroke-width="2" opacity="0.22"/>
            <rect x="20" y="78" width="20" height="20" rx="2" stroke="#d97706" stroke-width="2.5" opacity="0.45"/>
            <rect x="6" y="108" width="14" height="14" rx="2" fill="#d97706" opacity="0.32"/>
            <rect x="16" y="132" width="18" height="18" rx="2" stroke="#d97706" stroke-width="2.5" opacity="0.45"/>
        </svg>

        <!-- Left bottom: Paper plane -->
        <svg class="doodle" style="bottom: 18mm; left: -1mm; width: 20mm; height: 18mm;" viewBox="0 0 90 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <polygon points="8,42 82,12 56,68 42,46" stroke="#d97706" stroke-width="3" stroke-linejoin="round" opacity="0.48"/>
            <line x1="82" y1="12" x2="42" y2="46" stroke="#d97706" stroke-width="2" opacity="0.4"/>
        </svg>

        <!-- Right side: Geometric pixel blocks -->
        <svg class="doodle" style="top: 62mm; right: 1mm; width: 14mm; height: 52mm;" viewBox="0 0 50 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="22" y="10" width="16" height="16" rx="2" fill="#d97706" opacity="0.32"/>
            <rect x="8" y="34" width="20" height="20" rx="2" stroke="#d97706" stroke-width="2.5" opacity="0.45"/>
            <rect x="24" y="64" width="14" height="14" rx="2" stroke="#0b2347" stroke-width="2" opacity="0.22"/>
            <rect x="10" y="88" width="18" height="18" rx="2" fill="#f59e0b" opacity="0.4"/>
            <rect x="20" y="118" width="18" height="18" rx="2" stroke="#d97706" stroke-width="2.5" opacity="0.45"/>
        </svg>

        <!-- Bottom: Lightbulb doodle -->
        <svg class="doodle" style="bottom: -1mm; left: 38mm; width: 22mm; height: 22mm;" viewBox="0 0 90 90" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="45" cy="38" r="22" stroke="#d97706" stroke-width="3" opacity="0.45"/>
            <path d="M35,58 L55,58 L52,70 L38,70 Z" stroke="#d97706" stroke-width="2.5" opacity="0.45"/>
        </svg>

        <!-- Bottom center: Code brackets doodle -->
        <svg class="doodle" style="bottom: 1mm; left: 126mm; width: 44mm; height: 18mm;" viewBox="0 0 180 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M40,12 L18,30 L40,48" stroke="#d97706" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" opacity="0.45"/>
            <line x1="100" y1="8" x2="80" y2="52" stroke="#d97706" stroke-width="4" stroke-linecap="round" opacity="0.45"/>
            <path d="M140,12 L162,30 L140,48" stroke="#d97706" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" opacity="0.45"/>
        </svg>

        <!-- Bottom right: Laptop doodle -->
        <svg class="doodle" style="bottom: -1mm; right: 28mm; width: 30mm; height: 20mm;" viewBox="0 0 120 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="20" y="10" width="80" height="48" rx="5" stroke="#d97706" stroke-width="3" opacity="0.45"/>
            <polygon points="8,62 112,62 102,72 18,72" stroke="#d97706" stroke-width="3" opacity="0.45"/>
        </svg>

        <!-- Top Logos Header -->
        <table class="top-logos">
            <tr>
                <td style="text-align: left;">
                    @if($logoMuhiBase64)
                        <img src="{{ $logoMuhiBase64 }}" alt="Muhijunior ISS" style="height: 13mm;">
                    @else
                        <span style="font-size: 11pt; font-weight: bold; color: #0b2347;">MUHIJUNIOR ISS</span>
                    @endif
                </td>
                <td style="text-align: right;">
                    @if($logoSmpBase64)
                        <img src="{{ $logoSmpBase64 }}" alt="SMP Muhammadiyah 1 Yogyakarta" style="height: 15mm;">
                    @else
                        <span style="font-size: 10pt; font-weight: bold; color: #0b2347;">SMP MUHAMMADIYAH 1 YOGYAKARTA</span>
                    @endif
                </td>
            </tr>
        </table>

        <!-- White Certificate Card with Double Border & Inner Motifs -->
        <div class="white-card">
            <div class="white-card-inner">
                <!-- Corner Ornaments -->
                <div class="corner-tl"></div>
                <div class="corner-tr"></div>
                <div class="corner-bl"></div>
                <div class="corner-br"></div>

                <!-- Subtle Watermark Motifs inside White Area -->
                <svg class="wm-layer" style="top: 18mm; left: 10mm; width: 38mm; height: 38mm;" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M42,30 L16,60 L42,90" stroke="#f59e0b" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" opacity="0.14"/>
                    <line x1="68" y1="24" x2="52" y2="96" stroke="#0b2347" stroke-width="5" stroke-linecap="round" opacity="0.08"/>
                    <path d="M78,30 L104,60 L78,90" stroke="#f59e0b" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" opacity="0.14"/>
                </svg>

                <svg class="wm-layer" style="top: 18mm; right: 10mm; width: 34mm; height: 34mm;" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="50" cy="50" r="38" stroke="#f59e0b" stroke-width="3" stroke-dasharray="6 5" opacity="0.2"/>
                    <circle cx="50" cy="50" r="24" stroke="#0b2347" stroke-width="2" opacity="0.1"/>
                    <polygon points="50,30 56,44 70,50 56,56 50,70 44,56 30,50 44,44" fill="#f59e0b" opacity="0.14"/>
                </svg>

                <!-- Faint geometric dots bottom-left -->
                <svg class="wm-layer" style="bottom: 12mm; left: 14mm; width: 36mm; height: 22mm;" viewBox="0 0 120 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="3.5" fill="#f59e0b" opacity="0.18"/>
                    <circle cx="30" cy="10" r="3.5" fill="#0b2347" opacity="0.1"/>
                    <circle cx="50" cy="10" r="3.5" fill="#f59e0b" opacity="0.18"/>
                    <circle cx="70" cy="10" r="3.5" fill="#0b2347" opacity="0.1"/>
                    <circle cx="10" cy="30" r="3.5" fill="#0b2347" opacity="0.1"/>
                    <circle cx="30" cy="30" r="3.5" fill="#f59e0b" opacity="0.18"/>
                    <circle cx="50" cy="30" r="3.5" fill="#0b2347" opacity="0.1"/>
                    <circle cx="70" cy="30" r="3.5" fill="#f59e0b" opacity="0.18"/>
                    <circle cx="10" cy="50" r="3.5" fill="#f59e0b" opacity="0.18"/>
                    <circle cx="30" cy="50" r="3.5" fill="#0b2347" opacity="0.1"/>
                    <circle cx="50" cy="50" r="3.5" fill="#f59e0b" opacity="0.18"/>
                </svg>

                <!-- Faint geometric dots bottom-right -->
                <svg class="wm-layer" style="bottom: 12mm; right: 14mm; width: 36mm; height: 22mm;" viewBox="0 0 120 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="50" cy="10" r="3.5" fill="#0b2347" opacity="0.1"/>
                    <circle cx="70" cy="10" r="3.5" fill="#f59e0b" opacity="0.18"/>
                    <circle cx="90" cy="10" r="3.5" fill="#0b2347" opacity="0.1"/>
                    <circle cx="110" cy="10" r="3.5" fill="#f59e0b" opacity="0.18"/>
                    <circle cx="70" cy="30" r="3.5" fill="#0b2347" opacity="0.1"/>
                    <circle cx="90" cy="30" r="3.5" fill="#f59e0b" opacity="0.18"/>
                    <circle cx="110" cy="30" r="3.5" fill="#0b2347" opacity="0.1"/>
                    <circle cx="90" cy="50" r="3.5" fill="#f59e0b" opacity="0.18"/>
                    <circle cx="110" cy="50" r="3.5" fill="#0b2347" opacity="0.1"/>
                </svg>

                <!-- Center subtle circular emblem watermark -->
                <svg class="wm-layer" style="top: 38mm; left: 95mm; width: 70mm; height: 70mm;" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="100" cy="100" r="88" stroke="#f59e0b" stroke-width="2" stroke-dasharray="8 8" opacity="0.14"/>
                    <circle cx="100" cy="100" r="72" stroke="#0b2347" stroke-width="1.5" opacity="0.06"/>
                </svg>

                <!-- Main Text Content -->
                <div class="card-content">
                    <h1 class="title">SERTIFIKAT</h1>

                    <table class="title-divider">
                        <tr>
                            <td class="divider-line"></td>
                            <td class="divider-diamond">&#9670;</td>
                            <td class="divider-line"></td>
                        </tr>
                    </table>

                    <div class="cert-number">365.{{ $participant->reg_code }}/PER/III.4.AU.201/O/2026</div>

                    <p class="presented-to">diberikan kepada:</p>
                    <div class="student-name">{{ strtoupper($participant->student_name) }}</div>
                    <div class="name-underline"></div>
                    <div class="school-name">{{ strtoupper($participant->school_name) }}</div>

                    <p class="description">
                        sebagai Peserta dalam agenda <strong>&ldquo;{{ $eventName }}&rdquo;</strong>
                        @if(!empty($eventTagline))
                            ({{ $eventTagline }})
                        @endif
                        yang diselenggarakan SMP Muhammadiyah 1 Yogyakarta pada {{ $eventDate }}.
                    </p>

                    <div class="signature-block">
                        <p class="sign-title">
                            Mengetahui Kepala Sekolah<br>
                            SMP Muhammadiyah 1 Yogyakarta
                        </p>

                        <div class="sign-space">
                            @if(!empty($capBase64))
                                <img src="{{ $capBase64 }}" alt="Cap Sekolah" class="sign-cap">
                            @endif
                            @if(!empty($ttdBase64))
                                <img src="{{ $ttdBase64 }}" alt="TTD Kepala Sekolah" class="sign-ttd">
                            @endif
                        </div>

                        <p class="sign-name">Suwahono, S.Pd.</p>
                        <p class="sign-nbm">NBM. 960.434</p>
                    </div>
                </div>

                <div class="bottom-tag">CODING FOR KIDS &amp; A.I. 2026</div>
                <div class="bottom-code">Kode Verifikasi: {{ $participant->reg_code }} &bull; {{ $participant->session_label }}</div>
            </div>
        </div>
    </div>
</body>
</html>
