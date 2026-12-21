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
        .top-logos {
            width: 100%;
            border-collapse: collapse;
            padding: 6mm 10mm 0 10mm;
        }
        .top-logos td {
            padding: 5mm 8mm 2mm 8mm;
            vertical-align: middle;
        }
        .white-card {
            margin: 0 14mm;
            background-color: #ffffff;
            border-radius: 10mm;
            border: 2px solid #f59e0b;
            padding: 7mm 16mm 6mm 16mm;
            text-align: center;
            height: 162mm;
            position: relative;
        }
        .title {
            font-size: 30pt;
            font-weight: bold;
            color: #0b2347;
            letter-spacing: 3px;
            margin: 0;
            line-height: 1.05;
            text-transform: uppercase;
        }
        .cert-number {
            font-size: 9pt;
            color: #334155;
            margin: 1.5mm 0 4.5mm 0;
            letter-spacing: 0.5px;
        }
        .presented-to {
            font-size: 11.5pt;
            color: #1e293b;
            margin: 0 0 3mm 0;
        }
        .student-name {
            font-family: DejaVu Serif, Georgia, serif;
            font-size: 23pt;
            font-weight: bold;
            color: #0b2347;
            margin: 0 0 1.5mm 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .school-name {
            font-size: 12pt;
            font-weight: normal;
            color: #1e293b;
            margin: 0 0 5mm 0;
            text-transform: uppercase;
        }
        .description {
            font-size: 11.5pt;
            line-height: 1.55;
            color: #1e293b;
            width: 218mm;
            margin: 0 auto 6mm auto;
        }
        .signature-block {
            margin-top: 4mm;
            text-align: center;
            position: relative;
        }
        .sign-title {
            font-size: 11pt;
            color: #0b2347;
            line-height: 1.4;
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
            bottom: 4mm;
            right: 8mm;
            font-size: 7.5pt;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="outer-canvas">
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

        <!-- White Certificate Card -->
        <div class="white-card">
            <h1 class="title">SERTIFIKAT</h1>
            <div class="cert-number">No. CERT/CFK-2026/{{ $participant->reg_code }}</div>

            <p class="presented-to">diberikan kepada:</p>
            <div class="student-name">{{ strtoupper($participant->student_name) }}</div>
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

            <div class="bottom-code">
                Kode Verifikasi: {{ $participant->reg_code }} &bull; {{ $participant->session_label }}
            </div>
        </div>
    </div>
</body>
</html>
