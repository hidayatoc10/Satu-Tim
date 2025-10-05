<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $contents = Content::latest()->take(4)->get();

        return view('dashboard.index', compact('contents'));
    }
    public function store(Request $request)
    {
        // Validasi form
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi_singkat' => 'required|string',
            'waktu_pelaksanaan' => 'required|date',
            'kapasitas_tim' => 'required|integer|min:1',
            'informasi_tambahan' => 'nullable|string',
            'jenis' => 'required|in:Kompetisi,Riset,Proyek',
            'bidang' => 'required|string|in:Pendidikan,Sains,Teknologi,Bahasa,Sosial,Ekonomi',
        ]);

        Content::create([
            'judul' => $request->judul,
            'deskripsi_singkat' => $request->deskripsi_singkat,
            'waktu_pelaksanaan' => $request->waktu_pelaksanaan,
            'kapasitas_tim' => $request->kapasitas_tim,
            'informasi_tambahan' => $request->informasi_tambahan,
            'jenis' => $request->jenis,
            'bidang' => $request->bidang,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Unggahan berhasil dibuat!');
    }

}

