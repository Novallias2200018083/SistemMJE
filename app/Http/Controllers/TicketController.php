<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendee;
use Barryvdh\DomPDF\Facade\Pdf;

// import untuk endroid/qr-code
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class TicketController extends Controller
{
    private function generateQrBase64($text, $size = 200)
    {
        $qrCode = QrCode::create($text)->setSize($size);
        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        return base64_encode($result->getString());
    }

    public function show($token)
    {
        $attendee = Attendee::where('token', $token)->firstOrFail();
        $qrCodeBase64 = $this->generateQrBase64($attendee->token);

        $groupTokens = session('group_tokens', []);
        $groupAttendees = collect();
        if (is_array($groupTokens) && count($groupTokens) > 1) {
            $groupAttendees = Attendee::whereIn('token', $groupTokens)->orderBy('id')->get();
        }

        return view('public.ticket', compact('attendee', 'qrCodeBase64', 'groupAttendees'));
    }

    public function download($token)
    {
        $attendee = Attendee::where('token', $token)->firstOrFail();
        $qrCodeBase64 = $this->generateQrBase64($attendee->token, 220);

        $logoPath = public_path('mjelogo.png');
        $logoBase64 = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : null;

        $pdf = PDF::loadView('public.ticket_pdf', compact('attendee', 'qrCodeBase64', 'logoBase64'));

        // Ukuran kartu tiket pas 1 halaman penuh (100mm x 171mm)
        $pdf->setPaper([0, 0, 283.46, 485], 'portrait');

        return $pdf->download('tiket-muhammadiyah-expo-' . $attendee->token . '.pdf');
    }
}
