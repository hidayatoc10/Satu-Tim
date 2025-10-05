<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\ContentMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArtikelController extends Controller
{
    public function detail($id)
    {
        $content = Content::with(['user', 'members'])->findOrFail($id);
        $isOwner = Auth::id() === $content->user_id;
        $isMember = $content->members->contains(Auth::id());

        // Gunakan query langsung ke tabel pivot agar akurat
        $acceptedCount = $content->members()
            ->wherePivot('status', 'accepted')
            ->count();

        $isFull = $acceptedCount >= $content->kapasitas_tim;

        return view('artikel.artikel', compact('content', 'isOwner', 'isMember', 'isFull'));
    }


    public function join(Request $request, $id)
    {
        $content = Content::findOrFail($id);
        $userId = Auth::id();

        // Cegah join sendiri
        if ($content->user_id === $userId) {
            return back()->with('error', 'Kamu tidak bisa menjadi partner untuk proyek kamu sendiri.');
        }

        // Cegah join kalau penuh
        $acceptedMembers = ContentMember::where('content_id', $id)
            ->where('status', 'accepted')
            ->count();
        if ($acceptedMembers >= $content->kapasitas_tim) {
            return back()->with('error', 'Tim sudah penuh.');
        }

        // Cegah join ganda
        if (ContentMember::where('content_id', $id)->where('user_id', $userId)->exists()) {
            return back()->with('error', 'Kamu sudah bergabung atau menunggu konfirmasi.');
        }

        // Simpan pengajuan
        ContentMember::create([
            'content_id' => $id,
            'user_id' => $userId,
            'status' => 'pending',
            'alasan' => $request->alasan,
        ]);

        // === Kirim notifikasi ke pemilik konten ===
        $ownerId = $content->user_id;
        $currentUser = Auth::user();

        \App\Models\Notification::create([
            'user_id' => $ownerId,
            'judul' => "{$currentUser->nama} tertarik untuk menjadi partner kamu!",
            'pesan' => "{$request->alasan}",
            'is_read' => false,
        ]);

        return back()->with('success', 'Permintaan bergabung berhasil dikirim!');
    }
}
