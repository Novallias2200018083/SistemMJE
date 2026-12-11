<?php

namespace App\Http\Controllers;

use App\Models\Attendee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AttendeeController extends Controller
{
    // Menampilkan form pendaftaran
    public function create()
    {
        return view('public.register');
    }

    // Menyimpan data pendaftaran (sendiri atau rombongan hingga 3 orang per No. HP)
    public function store(Request $request)
    {
        // Normalisasi: jika masih format single lama (name/jobs/age di root), ubah menjadi participants[0]
        if (!$request->has('participants') && $request->has('name')) {
            $request->merge([
                'participants' => [
                    [
                        'name' => $request->input('name'),
                        'jobs' => $request->input('jobs'),
                        'age' => $request->input('age'),
                    ],
                ],
            ]);
        }

        $validated = $request->validate([
            'registration_mode' => 'nullable|in:single,group',
            'phone_number' => 'required|string|min:10|max:15',
            'ticket_pin' => 'required|string|min:6|max:50',
            'full_address' => 'required|string',
            'regency' => 'required|string',
            'other_regency' => 'required_if:regency,Lain-lain|nullable|string|max:100',
            'participants' => 'required|array|min:1|max:3',
            'participants.*.name' => 'required|string|max:255',
            'participants.*.jobs' => 'required|string|max:255',
            'participants.*.age' => 'required|integer|min:1|max:120',
        ], [
            'ticket_pin.required' => 'PIN / Password tiket wajib diisi.',
            'ticket_pin.min' => 'PIN / Password tiket minimal 6 karakter.',
            'participants.required' => 'Minimal 1 data peserta harus diisi.',
            'participants.max' => 'Maksimal 3 peserta dalam satu pendaftaran (batas 3 per nomor HP).',
            'participants.*.name.required' => 'Nama lengkap setiap peserta wajib diisi.',
            'participants.*.jobs.required' => 'Pekerjaan setiap peserta wajib diisi.',
            'participants.*.age.required' => 'Usia setiap peserta wajib diisi.',
        ]);

        $phoneNumber = $validated['phone_number'];
        $requestedCount = count($validated['participants']);
        $existingCount = Attendee::where('phone_number', $phoneNumber)->count();

        if ($existingCount >= 3) {
            return back()->withErrors([
                'phone_number' => 'Pendaftaran gagal. Nomor HP ini telah mencapai batas maksimal pendaftaran (3 kali).',
            ])->withInput();
        }

        if (($existingCount + $requestedCount) > 3) {
            $remaining = 3 - $existingCount;
            return back()->withErrors([
                'phone_number' => "Nomor HP ini sudah terdaftar {$existingCount} kali. Sisa kuota untuk nomor HP ini hanya {$remaining} orang lagi (maksimal 3 orang per nomor HP).",
            ])->withInput();
        }

        $regency = $validated['regency'];
        if ($regency === 'Lain-lain' && !empty($validated['other_regency'])) {
            $regency = $validated['other_regency'];
        }

        $hashedPin = Hash::make($validated['ticket_pin']);

        $createdAttendees = DB::transaction(function () use ($validated, $regency, $hashedPin) {
            $list = [];
            foreach ($validated['participants'] as $participant) {
                $attendee = Attendee::create([
                    'name' => $participant['name'],
                    'full_address' => $validated['full_address'],
                    'regency' => $regency,
                    'phone_number' => $validated['phone_number'],
                    'age' => $participant['age'],
                    'jobs' => $participant['jobs'],
                    'token' => 'PENDING',
                    'ticket_pin' => $hashedPin,
                ]);

                $attendee->token = 'MJE-' . str_pad($attendee->id, 7, '0', STR_PAD_LEFT);
                $attendee->save();

                $list[] = $attendee;
            }
            return $list;
        });

        $firstToken = $createdAttendees[0]->token;
        $tokens = array_map(fn($a) => $a->token, $createdAttendees);

        $message = count($createdAttendees) > 1
            ? 'Pendaftaran ' . count($createdAttendees) . ' peserta berhasil! Masing-masing peserta mendapatkan token & QR unik.'
            : 'Pendaftaran berhasil!';

        return redirect()
            ->route('ticket.show', $firstToken)
            ->with('success', $message)
            ->with('group_tokens', $tokens);
    }

    public function showFindForm(Request $request)
    {
        $attendees = collect();
        $query = '';
        $pin = (string) $request->input('pin_query', '');
        $search_type = 'token';
        $pin_error = null;

        // Dukung pencarian cepat dari search bar header (?search=...)
        if ($request->filled('search') && !$request->filled('token_query') && !$request->filled('hp_query') && !$request->filled('nama_query')) {
            $quick = trim((string) $request->input('search'));
            $query = $quick;
            if (str_starts_with(strtoupper($quick), 'MJE-')) {
                $search_type = 'token';
            } elseif (preg_match('/^[0-9+\-\s]+$/', $quick)) {
                $search_type = 'hp';
            } else {
                $search_type = 'nama';
            }
            $pin_error = 'Masukkan PIN / Password pendaftaran Anda untuk menampilkan tiket.';
        } elseif ($request->filled('token_query')) {
            $query = trim((string) $request->input('token_query'));
            $search_type = 'token';

            if ($pin === '') {
                $pin_error = 'PIN / Password wajib diisi untuk pencarian menggunakan Token.';
            } else {
                $candidates = Attendee::where('token', $query)->get();
                $attendees = $candidates->filter(
                    fn($a) => !empty($a->ticket_pin) && Hash::check($pin, $a->ticket_pin)
                )->values();

                if ($candidates->isNotEmpty() && $attendees->isEmpty()) {
                    $pin_error = 'PIN / Password tidak cocok dengan nomor token tersebut.';
                }
            }
        } elseif ($request->filled('hp_query')) {
            $query = trim((string) $request->input('hp_query'));
            $search_type = 'hp';

            if ($pin === '') {
                $pin_error = 'PIN / Password wajib diisi untuk pencarian menggunakan Nomor HP.';
            } else {
                $candidates = Attendee::where('phone_number', $query)->get();
                $attendees = $candidates->filter(
                    fn($a) => !empty($a->ticket_pin) && Hash::check($pin, $a->ticket_pin)
                )->values();

                if ($candidates->isNotEmpty() && $attendees->isEmpty()) {
                    $pin_error = 'PIN / Password tidak cocok dengan nomor HP tersebut.';
                }
            }
        } elseif ($request->filled('nama_query')) {
            $query = trim((string) $request->input('nama_query'));
            $search_type = 'nama';

            if ($pin === '') {
                $pin_error = 'PIN / Password wajib diisi untuk pencarian menggunakan Nama.';
            } else {
                $candidates = Attendee::where('name', 'LIKE', "%{$query}%")->get();
                $attendees = $candidates->filter(
                    fn($a) => !empty($a->ticket_pin) && Hash::check($pin, $a->ticket_pin)
                )->values();

                if ($candidates->isNotEmpty() && $attendees->isEmpty()) {
                    $pin_error = 'PIN / Password tidak cocok dengan nama peserta tersebut.';
                }
            }
        }

        return view('public.find-ticket', [
            'attendees' => $attendees,
            'query' => $query,
            'search_type' => $search_type,
            'pin_error' => $pin_error,
        ]);
    }
}
