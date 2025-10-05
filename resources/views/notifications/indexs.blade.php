@extends('layouts.notif')

@section('content')
<div class="container mx-auto p-6 max-w-4xl">
    <!-- Judul -->
    <h1 class="text-3xl font-extrabold text-blue-900 mb-8 animate-fadeInDown">
        NOTIFIKASI
    </h1>

    <!-- List Notifikasi -->
    <div class="space-y-6">
        @foreach($notifications as $index => $notif)
        @php
            // Gunakan namespace penuh untuk Str
            if (\Illuminate\Support\Str::contains($notif->judul, 'diterima')) {
                $bgColor = 'bg-blue-900';
            } elseif (\Illuminate\Support\Str::contains($notif->judul, 'ditolak')) {
                $bgColor = 'bg-red-600';
            } else {
                $bgColor = 'bg-gray-500';
            }

            // Tentukan apakah bisa diklik (selain diterima & ditolak)
            $isClickable = !(
                \Illuminate\Support\Str::contains($notif->judul, 'diterima') ||
                \Illuminate\Support\Str::contains($notif->judul, 'ditolak')
            );
        @endphp

        @if($isClickable)
            <!-- Notifikasi bisa diklik -->
            <a href="{{ route('notifications.shows', $notif->id) }}"
               class="flex items-start gap-4 border-b pb-4 hover:bg-blue-50 transition duration-300 ease-in-out animate-fadeInUp relative z-10 cursor-pointer"
               style="animation-delay: {{ $index * 0.2 }}s; animation-fill-mode: both;">
        @else
            <!-- Notifikasi tidak bisa diklik -->
            <div class="flex items-start gap-4 border-b pb-4 bg-gray-100 opacity-80 animate-fadeInUp relative z-0 cursor-not-allowed"
                 style="animation-delay: {{ $index * 0.2 }}s; animation-fill-mode: both;"
                 title="Notifikasi ini tidak dapat dibuka">
        @endif

            <div class="flex-shrink-0">
                <div class="w-10 h-10 flex items-center justify-center rounded-full {{ $bgColor }} text-white font-bold shadow-md">
                    <span class="text-sm">i</span>
                </div>
            </div>

            <div class="flex-1">
                <h2 class="font-semibold text-blue-900 mb-1">
                    {{ $notif->judul }}
                </h2>
                <p class="text-sm text-gray-600 leading-snug">
                    {{ $notif->pesan }}
                </p>
            </div>

        @if($isClickable)
            </a>
        @else
            </div>
        @endif
        @endforeach
    </div>
</div>

<!-- Animasi CSS -->
<style>
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fadeInUp {
  animation: fadeInUp 0.6s ease-out;
}
.animate-fadeInDown {
  animation: fadeInDown 0.6s ease-out;
}
</style>
@endsection
