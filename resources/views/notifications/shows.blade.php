@extends('layouts.notif')

@section('content')
<div class="container mx-auto p-6" data-aos="fade-up" data-aos-duration="1000">

    <!-- Judul -->
    <h1 class="text-2xl font-bold text-blue-900 mb-6 text-center" data-aos="fade-down">
        Profil {{ $notification['name'] ?? 'Tanpa Nama' }}
    </h1>

    <!-- Profil Card -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6 border border-[#8ccdeb]" data-aos="zoom-in">
        <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
            <img src="{{ asset($notification['profile_picture'] ?? 'images/default-profile.png') }}"
                class="w-28 h-28 rounded-full border-4 border-blue-200 shadow-md object-cover"
                alt="{{ $notification['name'] ?? 'Profile' }}">

            <div class="flex-1 text-center md:text-left">
                <h2 class="font-bold text-xl">{{ strtoupper($notification['name'] ?? 'TIDAK ADA NAMA') }}</h2>
                <p class="text-gray-600">{{ $notification['education'] ?? '-' }}</p>

                <!-- Kategori -->
                <div class="flex flex-wrap justify-center md:justify-start gap-2 mt-3">
                    @foreach ($notification['categories'] ?? [] as $cat)
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                            {{ $cat }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Deskripsi dan Prestasi -->
    <div class="grid md:grid-cols-2 gap-6 mb-6">
        <!-- Deskripsi -->
        <div class="bg-white rounded-lg shadow-md p-6 border border-[#8ccdeb]">
            <h3 class="font-semibold text-blue-800 mb-2">Deskripsi Diri</h3>
            <p class="text-sm text-gray-600">{{ $notification['description'] ?? 'Belum ada deskripsi.' }}</p>
        </div>

        <!-- Prestasi -->
        <div class="bg-white rounded-lg shadow-md p-6 border border-[#8ccdeb]">
            <h3 class="font-semibold text-blue-800 mb-2">Riwayat Prestasi</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                @foreach ($notification['achievements'] ?? [] as $ach)
                    <li class="flex items-center gap-2">
                        <span class="font-semibold text-blue-700">{{ $ach['rank'] ?? '-' }}</span>
                        <span class="text-gray-500">| {{ $ach['year'] ?? '-' }}</span>
                        <span class="text-gray-600">| {{ $ach['event'] ?? '-' }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Pesan -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6 border border-[#8ccdeb]">
        <h3 class="font-semibold text-blue-800 mb-2">Pesan Singkat dari {{ $notification['name'] ?? 'Seseorang' }}</h3>
        <p class="text-sm text-gray-600">{{ $notification['short_message'] ?? 'Belum ada pesan.' }}</p>
    </div>

    <!-- Tanggapan -->
    <div class="flex justify-center my-10">
        <div class="bg-white rounded-lg shadow-md p-6 text-center border border-[#8ccdeb] w-full max-w-lg">
            <h3 class="font-semibold text-blue-800 mb-4">Bagaimana Tanggapan Kamu?</h3>

            {{-- Kondisi status --}}
            @if ($notification['status'] === 'accepted')
                <p class="font-semibold text-lg text-green-600">✅ Anggota telah diterima</p>
            @elseif ($notification['status'] === 'rejected')
                <p class="font-semibold text-lg text-red-600">❌ Permintaan telah ditolak</p>
            @else
                <!-- Tombol aksi (jika status pending) -->
                <div id="action-buttons">
                    <form id="acceptForm" action="{{ route('notifications.respond', $id) }}" method="POST" class="inline-block mx-2">
                        @csrf
                        <input type="hidden" name="action" value="accept">
                        <button type="button" onclick="confirmAction('accept')"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition transform hover:scale-110 shadow">
                            TERIMA
                        </button>
                    </form>

                    <form id="rejectForm" action="{{ route('notifications.respond', $id) }}" method="POST" class="inline-block mx-2">
                        @csrf
                        <input type="hidden" name="action" value="reject">
                        <button type="button" onclick="confirmAction('reject')"
                            class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600 transition transform hover:scale-110 shadow">
                            TOLAK
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Gambar Dekorasi -->
<div class="relative mt-16">
    <div class="absolute bottom-0 left-0">
        <img src="{{ asset('images/web penelitianboy.png') }}"
             class="w-36 md:w-44 lg:w-56 opacity-80 animate-float hidden md:block"
             data-aos="fade-right" data-aos-delay="300">
    </div>
    <div class="absolute bottom-0 right-0">
        <img src="{{ asset('images/web penelitiangirl.png') }}"
             class="w-36 md:w-44 lg:w-56 opacity-80 animate-float hidden md:block"
             data-aos="fade-left" data-aos-delay="300">
    </div>
</div>

<!-- AOS & SweetAlert -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Script Konfirmasi -->
<script>
function confirmAction(type) {
    const form = type === 'accept' ? document.getElementById('acceptForm') : document.getElementById('rejectForm');
    const actionText = type === 'accept' ? 'Menerima' : 'Menolak';
    const confirmColor = type === 'accept' ? '#2563eb' : '#eab308';

    Swal.fire({
        title: `Yakin ingin ${actionText.toLowerCase()} anggota ini?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: `Ya, ${actionText}`,
        cancelButtonText: 'Batal',
        confirmButtonColor: confirmColor,
        cancelButtonColor: '#6b7280',
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}
</script>

<!-- Animasi -->
<style>
@keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}
.animate-float {
    animation: float 4s ease-in-out infinite;
}
</style>
@endsection
