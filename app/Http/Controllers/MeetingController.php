<?php

namespace App\Http\Controllers;

use App\Models\MeetingRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MeetingController extends Controller
{
    // --- BAGIAN PUBLIC (LANDING PAGE) ---

    public function create()
    {
        return view('welcome'); // Form pengajuan
    }

    public function store(Request $request)
    {
        $request->validate([
            'requester_name' => 'required',
            'email' => 'required|email',
            'whatsapp_number' => 'required',
            'project_brief' => 'required',
        ]);

        MeetingRequest::create($request->all());

        return back()->with('success', 'Request terkirim! Admin kami akan menghubungi Anda.');
    }

    // --- BAGIAN ADMIN ---

    public function index()
    {
        // Ambil data terbaru
        $requests = MeetingRequest::latest()->get();
        return view('admin.dashboard', compact('requests'));
    }

    // Update Jadwal Meeting
    public function updateSchedule(Request $request, $id)
    {
        $meeting = MeetingRequest::findOrFail($id);
        
        $meeting->update([
            'meeting_schedule' => $request->meeting_schedule,
            'status' => 'scheduled'
        ]);

        // Disini seharusnya kirim Email notifikasi ke user (via Mail::to...)
        
        return back()->with('success', 'Jadwal meeting berhasil diatur.');
    }

    // LOGIKA UTAMA: CONVERT TO CUSTOMER
    public function convertToCustomer($id)
    {
        $meeting = MeetingRequest::findOrFail($id);

        // Cek jika sudah pernah diconvert
        if ($meeting->status == 'converted') {
            return back()->with('error', 'Data ini sudah menjadi customer.');
        }

        // Cek apakah email sudah terdaftar di table user sebelumnya
        if (User::where('email', $meeting->email)->exists()) {
            return back()->with('error', 'Email user ini sudah terdaftar sebagai Customer lain.');
        }

        // Database Transaction agar aman (kalau gagal satu, gagal semua)
        DB::transaction(function () use ($meeting) {
            
            // 1. Generate Password Random
            $generatedPassword = Str::random(8); // misal: aX9zP2m1

            // 2. Insert ke Table Users
            $newUser = User::create([
                'name' => $meeting->requester_name,
                'email' => $meeting->email,
                'phone_number' => $meeting->whatsapp_number,
                'password' => Hash::make($generatedPassword),
                'role' => 'customer',
            ]);

            // 3. Update Status di Table MeetingRequests
            $meeting->update([
                'status' => 'converted',
                'converted_user_id' => $newUser->id
            ]);

            // 4. (Opsional) Simpan password plain ke session flash agar Admin bisa lihat sekali ini saja
            // atau kirim via email ke user
            session()->flash('generated_password', $generatedPassword);
            session()->flash('new_customer_name', $newUser->name);
        });

        return back()->with('success', 'Berhasil convert menjadi Customer!');
    }
}