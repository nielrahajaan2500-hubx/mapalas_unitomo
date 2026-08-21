<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('pages.registration');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullName' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'major' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'interest' => 'required|in:nature,art,organization',
            'motivation' => 'required|string|max:2500',
        ], [
            'fullName.required' => 'Nama lengkap wajib diisi.',
            'nim.required' => 'NIM wajib diisi.',
            'major.required' => 'Fakultas / Program studi wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'interest.required' => 'Pilih salah satu divisi minat utama.',
            'motivation.required' => 'Motivasi bergabung wajib diisi.',
        ]);

        Registration::create([
            'full_name' => $validated['fullName'],
            'nim' => $validated['nim'],
            'faculty_major' => $validated['major'],
            'phone' => $validated['phone'],
            'interest' => $validated['interest'],
            'motivation' => $validated['motivation'],
            'status' => 'pending',
        ]);

        return redirect()->route('registration.create')->with('success', 'Pendaftaran berhasil dikirim! Tim panitia penerimaan anggota baru Mapalas Unitomo akan segera menghubungi Anda melalui WhatsApp untuk jadwal wawancara.');
    }
}
