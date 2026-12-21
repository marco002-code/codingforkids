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
        .canvas {
            position: relative;
            width: 297mm;
            height: 209mm;
            overflow: hidden;
        }
        .bg-img {
            position: absolute;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
            z-index: 1;
        }
        .logo-left {
            position: absolute;
            top: 3.5mm;
            left: 5mm;
            z-index: 5;
        }
        .logo-left img {
            height: 20mm;
        }
        .logo-right {
            position: absolute;
            top: 2.5mm;
            right: 6mm;
            z-index: 5;
        }
        .logo-right img {
            height: 23mm;
        }
        .content-box {
            position: absolute;
            top: 38mm;
            left: 38mm;
            right: 38mm;
            z-index: 4;
            text-align: center;
        }
        .title {
            font-size: 32pt;
            font-weight: bold;
            color: #0b2347;
            letter-spacing: 4px;
            margin: 0;
            line-height: 1;
            text-transform: uppercase;
        }
        .title-line {
            width: 64mm;
            height: 1mm;
            background-color: #f59e0b;
            margin: 1.5mm auto 1.5mm auto;
            border-radius: 1mm;
        }
        .cert-number {
            font-size: 9pt;
            color: #0b2347;
            font-weight: bold;
            margin: 0 0 4.5mm 0;
            letter-spacing: 0.6px;
        }
        .presented-to {
            font-size: 11pt;
            color: #334155;
            margin: 0 0 1.5mm 0;
        }
        .student-name {
            font-family: DejaVu Serif, Georgia, serif;
            font-size: 22pt;
            font-weight: bold;
            color: #0b2347;
            margin: 0 0 1mm 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.15;
        }
        .name-underline {
            width: 145mm;
            margin: 0 auto 1.5mm auto;
            border-top: 1.5px solid #f59e0b;
        }
        .school-name {
            font-size: 11.5pt;
            font-weight: bold;
            color: #334155;
            margin: 0 0 4.5mm 0;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .description {
            font-size: 10.5pt;
            line-height: 1.48;
            color: #1e293b;
            width: 212mm;
            margin: 0 auto 4.5mm auto;
        }
        .signature-block {
            margin-top: 1mm;
            text-align: center;
        }
        .sign-title {
            font-size: 10.5pt;
            color: #0b2347;
            line-height: 1.32;
            margin: 0;
        }
        .sign-space {
            height: 20mm;
            position: relative;
            margin: 0.5mm auto;
            width: 82mm;
        }
        .sign-cap {
            position: absolute;
            left: 1mm;
            top: -9mm;
            width: 38mm;
            height: 38mm;
            opacity: 0.9;
        }
        .sign-ttd {
            position: absolute;
            left: 17mm;
            top: 1.5mm;
            height: 17.5mm;
        }
        .sign-name {
            font-size: 11pt;
            font-weight: bold;
            color: #0b2347;
            margin: 0;
        }
        .sign-nbm {
            font-size: 10pt;
            color: #1e293b;
            margin: 0.5mm 0 0 0;
        }
        .bottom-verify {
            position: absolute;
            bottom: 39mm;
            right: 40mm;
            font-size: 7.5pt;
            color: #64748b;
            z-index: 5;
        }
        .bottom-event {
            position: absolute;
            bottom: 39mm;
            left: 40mm;
            font-size: 7.5pt;
            color: #b45309;
            font-weight: bold;
            letter-spacing: 0.5px;
            z-index: 5;
        }
    </style>
</head>
<body>
    <div class="canvas">
        @if(!empty($bgBase64))
            <img src="{{ $bgBase64 }}" alt="Background Sertifikat" class="bg-img">
        @endif

        <!-- Top Logos -->
        <div class="logo-left">
            @if(!empty($logoMuhiBase64))
                <img src="{{ $logoMuhiBase64 }}" alt="Muhijunior ISS">
            @else
                <span style="font-size: 10pt; font-weight: bold; color: #0b2347;">MUHIJUNIOR ISS</span>
            @endif
        </div>

        <div class="logo-right">
            @if(!empty($logoSmpBase64))
                <img src="{{ $logoSmpBase64 }}" alt="SMP Muhammadiyah 1 Yogyakarta">
            @else
                <span style="font-size: 9pt; font-weight: bold; color: #0b2347;">SMP MUH 1 YOGYA</span>
            @endif
        </div>

        <!-- Centered Certificate Content -->
        <div class="content-box">
            <h1 class="title">SERTIFIKAT</h1>
            <div class="title-line"></div>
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

        <div class="bottom-event">CODING FOR KIDS &amp; A.I. 2026</div>
        <div class="bottom-verify">Kode Verifikasi: {{ $participant->reg_code }} &bull; {{ $participant->session_label }}</div>
    </div>
</body>
</html>
