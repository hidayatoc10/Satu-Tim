<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\ContentMember;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Tampilkan daftar notifikasi user yang login
    public function indexs()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('notifications.indexs', compact('notifications'));
    }

    // Tampilkan detail notifikasi tertentu
    public function shows($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($id);

        // Tandai notifikasi sebagai dibaca
        $notification->update(['is_read' => true]);

        preg_match('/^(.*?) tertarik/', $notification->judul, $match);
        $senderName = $match[1] ?? null;
        $sender = $senderName ? \App\Models\User::where('nama', $senderName)->first() : null;
        $ownerId = Auth::id();

        // Ambil data anggota terkait
        $relatedMember = $sender
            ? ContentMember::where('user_id', $sender->id)
            ->whereHas('content', function ($q) use ($ownerId) {
                $q->where('user_id', $ownerId);
            })
            ->first()
            : null;

        $notifData = [
            'name' => $sender->nama ?? 'Tidak diketahui',
            'education' => $sender->prodi ?? '-',

            // Decode JSON jika masih dalam bentuk string
            'categories' => is_string($sender->bidang)
                ? json_decode($sender->bidang, true)
                : ($sender->bidang ?? ['-']),

            'description' => $sender->deskripsi_diri ?? 'Belum ada deskripsi.',

            // Decode JSON juga untuk riwayat prestasi
            'achievements' => is_string($sender->riwayat_prestasi)
                ? json_decode($sender->riwayat_prestasi, true)
                : ($sender->riwayat_prestasi ?? []),

            'short_message' => $notification->pesan ?? '-',
            'profile_picture' => $sender->profile_picture ?? null,
            'status' => $relatedMember->status ?? 'pending',
        ];


        return view('notifications.shows', [
            'notification' => $notifData,
            'id' => $notification->id
        ]);
    }

    // Respon tombol TERIMA / TOLAK
    public function respond(Request $request, $id)
    {
        $notification = Notification::findOrFail($id);
        $ownerId = Auth::id();

        preg_match('/^(.*?) tertarik/', $notification->judul, $match);
        $senderName = $match[1] ?? null;
        $sender = $senderName ? \App\Models\User::where('nama', $senderName)->first() : null;

        if (!$sender) {
            return back()->with('error', 'Pengirim tidak ditemukan.');
        }

        $relatedMember = ContentMember::where('user_id', $sender->id)
            ->whereHas('content', function ($q) use ($ownerId) {
                $q->where('user_id', $ownerId);
            })
            ->first();

        if (!$relatedMember) {
            return back()->with('error', 'Data member tidak ditemukan.');
        }

        // Update status berdasarkan aksi
        if ($request->action === 'accept') {
            $relatedMember->update(['status' => 'accepted']);
            $notification->update(['is_read' => true]);

            Notification::create([
                'user_id' => $sender->id,
                'judul' => 'Permintaan kamu diterima!',
                'pesan' => 'Selamat, kamu telah diterima bergabung di tim.',
                'is_read' => false,
            ]);

            return back()->with('success', 'Kamu telah menerima anggota baru!');
        }

        if ($request->action === 'reject') {
            $relatedMember->update(['status' => 'rejected']);
            $notification->update(['is_read' => true]);

            Notification::create([
                'user_id' => $sender->id,
                'judul' => 'Permintaan kamu ditolak',
                'pesan' => 'Maaf, permintaan kamu untuk bergabung tidak diterima.',
                'is_read' => false,
            ]);

            return back()->with('success', 'Kamu telah menolak permintaan tersebut.');
        }

        return back();
    }
}
