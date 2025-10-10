<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        $bidangOptions = ['Pendidikan', 'Sains', 'Teknologi', 'Bahasa', 'Sosial', 'Ekonomi'];
        return view('profile.edit', compact('user', 'bidangOptions'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'deskripsi_diri' => 'nullable|string',
            'bidang' => 'required|array',
            'bidang.*' => 'in:Pendidikan,Sains,Teknologi,Bahasa,Sosial,Ekonomi',
            'kontak' => 'nullable|email',
            'riwayat_prestasi' => 'nullable|array',
            'riwayat_prestasi.*.rank' => 'nullable|string',
            'riwayat_prestasi.*.year' => 'nullable|string',
            'riwayat_prestasi.*.event' => 'nullable|string',
        ]);

        // Simpan bidang sebagai array (akan otomatis di-cast jadi JSON di model)
        $user->update($data);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui!');
    }
}
