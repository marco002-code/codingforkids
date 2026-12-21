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
        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            color: #0b2347;
            background: #ffffff;
        }
        .page {
            width: 297mm;
            height: 210mm;
            padding: 12mm;
            position: relative;
            background: #ffffff;
        }
        .outer-border {
            width: 100%;
            height: 100%;
            border: 5px solid #0b2347;
            padding: 4mm;
            position: relative;
        }
        .inner-border {
            width: 100%;
            height: 100%;
            border: 2px solid #f59e0b;
            padding: 10mm 16mm;
            position: relative;
            background-color: #fffdf7;
        }
        .corner-tl {
            position: absolute;
            top: 0;
            left: 0;
            width: 22mm;
            height: 22mm;
            border-top: 8px solid #f59e0b;
            border-left: 8px solid #f59e0b;
        }
        .corner-tr {
            position: absolute;
            top: 0;
            right: 0;
            width: 22mm;
            height: 22mm;
            border-top: 8px solid #f59e0b;
            border-right: 8px solid #f59e0b;
        }
        .corner-bl {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 22mm;
            height: 22mm;
            border-bottom: 8px solid #f59e0b;
            border-left: 8px solid #f59e0b;
        }
        .corner-br {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 22mm;
            height: 22mm;
            border-bottom: 8px solid #f59e0b;
            border-right: 8px solid #f59e0b;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5mm;
        }
        .header-logos img {
            height: 14mm;
            margin-right: 4mm;
            vertical-align: middle;
        }
        .cert-number {
            text-align: right;
            font-size: 9pt;
            color: #475569;
            font-weight: bold;
        }
        .cert-badge {
            display: inline-block;
            background-color: #0b2347;
            color: #fbb017;
            font-size: 9pt;
            font-weight: bold;
            letter-spacing: 2px;
            padding: 2mm 6mm;
            border-radius: 4mm;
            text-transform: uppercase;
            margin-bottom: 3mm;
        }
        .center {
            text-align: center;
        }
        .title {
            font-size: 28pt;
            font-weight: bold;
            color: #0b2347;
            letter-spacing: 2px;
            margin: 0;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 11pt;
            color: #b45309;
            font-weight: bold;
            letter-spacing: 3px;
            margin: 1mm 0 5mm 0;
            text-transform: uppercase;
        }
        .presented-to {
            font-size: 11pt;
            color: #475569;
            margin: 0 0 2mm 0;
        }
        .student-name {
            font-size: 25pt;
            font-weight: bold;
            color: #0b2347;
            margin: 0 auto 2mm auto;
            padding: 0 10mm 2mm 10mm;
            border-bottom: 2px solid #f59e0b;
            display: inline-block;
            min-width: 150mm;
        }
        .school-name {
            font-size: 12pt;
            font-weight: bold;
            color: #334155;
            margin: 2mm 0 5mm 0;
        }
        .description {
            font-size: 10.5pt;
            line-height: 1.55;
            color: #1e293b;
            max-width: 220mm;
            margin: 0 auto 7mm auto;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4mm;
        }
        .footer-table td {
            vertical-align: bottom;
            width: 33.33%;
        }
        .sign-box {
            text-align: center;
            font-size: 9.5pt;
            color: #1e293b;
        }
        .sign-line {
            width: 55mm;
            border-top: 1.5px solid #0b2347;
            margin: 14mm auto 1.5mm auto;
        }
        .verify-box {
            text-align: center;
            font-size: 8.5pt;
            color: #475569;
        }
        .verify-pill {
            display: inline-block;
            background: #fef3c7;
            border: 1px solid #f59e0b;
            color: #0b2347;
            padding: 1.5mm 4mm;
            border-radius: 2mm;
            font-weight: bold;
            font-size: 9pt;
            margin-top: 1mm;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="outer-border">
            <div class="inner-border">
                <div class="corner-tl"></div>
                <div class="corner-tr"></div>
                <div class="corner-bl"></div>
                <div class="corner-br"></div>

                <!-- Header -->
                <table class="header-table">
                    <tr>
                        <td class="header-logos">
                            @if($logoMuhiBase64 || $logoSmpBase64)
                                @if($logoMuhiBase64)
                                    <img src="{{ $logoMuhiBase64 }}" alt="Muhijunior ISS">
                                @endif
                                @if($logoSmpBase64)
                                    <img src="{{ $logoSmpBase64 }}" alt="SMP Muhammadiyah 1 Yogyakarta">
                                @endif
                            @else
                                <div style="font-size: 11pt; font-weight: bold; color: #0b2347; letter-spacing: 1px;">
                                    MUHIJUNIOR ISS <span style="color: #f59e0b;">&bull;</span> SMP MUHAMMADIYAH 1 YOGYAKARTA
                                </div>
                            @endif
                        </td>
                        <td class="cert-number">
                            No. CERT/CFK-2026/{{ $participant->reg_code }}<br>
                            <span style="color: #64748b; font-weight: normal;">{{ $participant->session_label }}</span>
                        </td>
                    </tr>
                </table>

                <!-- Main Content -->
                <div class="center">
                    <div class="cert-badge">SMP Muhammadiyah 1 Yogyakarta &bull; Muhijunior ISS</div>
                    <h1 class="title">Sertifikat</h1>
                    <p class="subtitle">Penghargaan Peserta</p>

                    <p class="presented-to">Diberikan dengan bangga kepada:</p>
                    <div class="student-name">{{ $participant->student_name }}</div>
                    <div class="school-name">{{ $participant->school_name }}</div>

                    <p class="description">
                        Telah berpartisipasi aktif dan menyelesaikan seluruh rangkaian workshop
                        <strong>{{ $eventName }}</strong>
                        (<em>Block Programming Scratch, Pemanfaatan A.I., &amp; Keamanan Digital</em>)
                        yang diselenggarakan pada <strong>{{ $eventDate }}</strong> bertempat di
                        <strong>{{ $eventLocation }}</strong>.
                    </p>
                </div>

                <!-- Signatures & Verification -->
                <table class="footer-table">
                    <tr>
                        <td class="sign-box">
                            <div>Ketua Panitia Kegiatan</div>
                            <div class="sign-line"></div>
                            <strong>Tim Muhijunior ISS</strong><br>
                            <span style="font-size: 8pt; color: #64748b;">SMP Muhammadiyah 1 Yogyakarta</span>
                        </td>
                        <td class="verify-box">
                            <div>Kode Verifikasi Peserta</div>
                            <div class="verify-pill">{{ $participant->reg_code }}</div>
                            <div style="margin-top: 1.5mm; font-size: 7.5pt; color: #64748b;">
                                Tervalidasi hadir pada {{ $participant->attended_at ? $participant->attended_at->format('d M Y, H:i') . ' WIB' : $eventDate }}
                            </div>
                        </td>
                        <td class="sign-box">
                            <div>Yogyakarta, {{ $eventDate }}</div>
                            <div class="sign-line"></div>
                            <strong>Kepala Sekolah / Penanggung Jawab</strong><br>
                            <span style="font-size: 8pt; color: #64748b;">SMP Muhammadiyah 1 Yogyakarta</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
