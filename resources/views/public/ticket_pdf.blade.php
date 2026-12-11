<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket - {{ $attendee->token }}</title>
    <style>
        @page {
            margin: 0;
            padding: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            background-color: #ffffff;
            color: #0f172a;
            width: 283.46pt;
            height: 485pt;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .accent-bar {
            width: 100%;
            border-collapse: collapse;
        }

        .accent-bar td {
            height: 4pt;
            padding: 0;
        }

        /* Header Gelap Solid */
        .header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 11pt 14pt;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo-box {
            width: 30pt;
            height: 30pt;
            background-color: #ffffff;
            border-radius: 6pt;
            text-align: center;
            vertical-align: middle;
            padding: 3pt;
        }

        .brand-eyebrow {
            font-size: 6.5pt;
            font-weight: bold;
            color: #fbbf24;
            letter-spacing: 1.2pt;
            text-transform: uppercase;
        }

        .brand-title {
            font-size: 11pt;
            font-weight: bold;
            color: #ffffff;
            margin-top: 2pt;
        }

        .badge-eticket {
            display: inline-block;
            background-color: #0284c7;
            color: #ffffff;
            font-size: 7pt;
            font-weight: bold;
            letter-spacing: 0.8pt;
            padding: 4pt 8pt;
            border-radius: 10pt;
            text-transform: uppercase;
        }

        /* Event Meta Bar */
        .meta-bar {
            background-color: #f8fafc;
            border-bottom: 1pt solid #e2e8f0;
            padding: 6.5pt 14pt;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }

        .meta-label {
            font-size: 6pt;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.6pt;
        }

        .meta-value {
            font-size: 8pt;
            font-weight: bold;
            color: #0f172a;
            margin-top: 1.5pt;
        }

        /* Attendee Section */
        .body-section {
            padding: 9pt 14pt 8pt 14pt;
        }

        .field-label {
            font-size: 6pt;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.6pt;
        }

        .attendee-name {
            font-size: 12pt;
            font-weight: bold;
            color: #0f172a;
            margin-top: 1.5pt;
            margin-bottom: 7pt;
            line-height: 1.2;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6pt;
        }

        .info-table td {
            vertical-align: top;
            padding-right: 6pt;
        }

        .field-value {
            font-size: 8pt;
            font-weight: bold;
            color: #1e293b;
            margin-top: 1.5pt;
            line-height: 1.3;
        }

        .address-box {
            background-color: #f8fafc;
            border: 1pt solid #e2e8f0;
            border-radius: 6pt;
            padding: 6pt 8pt;
        }

        .address-value {
            font-size: 7.5pt;
            color: #334155;
            margin-top: 1.5pt;
            line-height: 1.3;
        }

        /* Perforated Divider */
        .divider {
            border-top: 1.5pt dashed #cbd5e1;
            margin: 1pt 14pt 8pt 14pt;
        }

        /* Token & QR Section */
        .qr-wrapper {
            padding: 0 14pt 10pt 14pt;
        }

        .qr-card {
            background-color: #f0f9ff;
            border: 1.2pt solid #bae6fd;
            border-radius: 9pt;
            padding: 8pt 10pt;
            text-align: center;
        }

        .token-caption {
            font-size: 6pt;
            font-weight: bold;
            color: #0369a1;
            text-transform: uppercase;
            letter-spacing: 1pt;
        }

        .token-code {
            font-size: 16pt;
            font-weight: bold;
            color: #0284c7;
            letter-spacing: 1.5pt;
            margin: 2pt 0 6pt 0;
        }

        .qr-frame {
            display: inline-block;
            background-color: #ffffff;
            border: 1pt solid #cbd5e1;
            border-radius: 7pt;
            padding: 5pt;
        }

        .qr-note {
            font-size: 6.5pt;
            color: #0369a1;
            margin-top: 5pt;
            font-weight: bold;
        }

        /* Footer Gelap Solid (Menempel Pas di Bawah Halaman 1) */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #0f172a;
            color: #cbd5e1;
            padding: 8pt 14pt;
            text-align: center;
            font-size: 6.3pt;
            line-height: 1.35;
        }

        .footer-accent {
            color: #fbbf24;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Top Solid Accent Strip -->
    <table class="accent-bar">
        <tr>
            <td style="width: 50%; background-color: #0284c7;"></td>
            <td style="width: 25%; background-color: #0d9488;"></td>
            <td style="width: 25%; background-color: #f59e0b;"></td>
        </tr>
    </table>

    <!-- Header -->
    <div class="header">
        <table class="header-table">
            <tr>
                @if (!empty($logoBase64))
                    <td style="width: 36pt; vertical-align: middle;">
                        <div class="logo-box">
                            <img src="data:image/png;base64,{{ $logoBase64 }}" alt="MJE" width="24" height="24">
                        </div>
                    </td>
                @endif
                <td style="vertical-align: middle; padding-left: 4pt;">
                    <div class="brand-eyebrow">Official Pass • 2025</div>
                    <div class="brand-title">Muhammadiyah Jogja Expo #4</div>
                </td>
                <td style="text-align: right; vertical-align: middle; width: 58pt;">
                    <span class="badge-eticket">E-Ticket</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Event Meta Bar -->
    <div class="meta-bar">
        <table class="meta-table">
            <tr>
                <td style="width: 50%;">
                    <div class="meta-label">Tanggal Acara</div>
                    <div class="meta-value">12–14 September 2025</div>
                </td>
                <td style="width: 50%; text-align: right;">
                    <div class="meta-label">Lokasi</div>
                    <div class="meta-value">Jogja Expo Center (JEC)</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Attendee Info -->
    <div class="body-section">
        <div class="field-label">Nama Lengkap Peserta</div>
        <div class="attendee-name">{{ $attendee->name }}</div>

        <table class="info-table">
            <tr>
                <td style="width: 55%;">
                    <div class="field-label">Kabupaten / Kota</div>
                    <div class="field-value">{{ $attendee->regency }}</div>
                </td>
                <td style="width: 45%;">
                    <div class="field-label">Nomor HP</div>
                    <div class="field-value">{{ $attendee->phone_number ?? '-' }}</div>
                </td>
            </tr>
        </table>

        <div class="address-box">
            <div class="field-label">Alamat</div>
            <div class="address-value">{{ \Illuminate\Support\Str::limit($attendee->full_address, 95) }}</div>
        </div>
    </div>

    <!-- Dashed Perforation -->
    <div class="divider"></div>

    <!-- Token & QR Card -->
    <div class="qr-wrapper">
        <div class="qr-card">
            <div class="token-caption">Nomor Token Unik</div>
            <div class="token-code">{{ $attendee->token }}</div>
            <div class="qr-frame">
                <img src="data:image/png;base64,{{ $qrCodeBase64 }}" alt="QR Code" width="100" height="100">
            </div>
            <div class="qr-note">Tunjukkan QR Code ini saat registrasi &amp; presensi</div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <span class="footer-accent">Simpan E-Ticket ini dengan baik.</span><br>
        Berlaku untuk 1 peserta · Akses 3 hari acara &amp; undian doorprize MJE #4.
    </div>
</body>
</html>
