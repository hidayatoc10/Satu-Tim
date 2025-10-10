@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-lg animate-fadeIn mt-10">
        <div class="flex justify-between items-start">
            <h1 class="text-3xl font-bold text-blue-900">PROFIL</h1>
            <!-- icon edit -->
            <a href="{{ route('profile.edit') }}" class="p-2 text-blue-600 hover:scale-125 transition">✏️</a>
        </div>

        <hr class="my-4">

        <div class="flex items-center gap-6">
            <img src="{{ asset($user->profile_picture ?? 'https://via.placeholder.com/150') }}"
                class="w-32 h-32 rounded-full shadow-lg hover:scale-105 transition">

            <div>
                <h2 class="text-xl font-bold">{{ $user->nama }}</h2>
                <p class="text-gray-600">{{ $user->prodi }}</p>
                <p class="text-gray-500 text-sm">{{ $user->jenis_kelamin }}</p>
                <div class="flex gap-2 mt-2 flex-wrap">
                    @foreach ($user->bidang as $b)
                        <span class="px-3 py-1 bg-purple-600 text-white rounded-full text-sm">{{ $b }}</span>
                    @endforeach
                </div>

            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mt-8">
            <!-- Deskripsi -->
            <div>
                <h3 class="font-semibold text-blue-900 mb-2">Deskripsi Diri</h3>
                <p class="text-gray-700">{{ $user->deskripsi_diri }}</p>

                <h3 class="font-semibold text-blue-900 mt-4">Kontak</h3>
                <p class="flex items-center gap-2">
                    📧 {{ $user->kontak }}
                </p>
            </div>

            <!-- Prestasi -->
            <div>
                <h3 class="font-semibold text-blue-900 mb-2">Riwayat Prestasi</h3>
                <ul class="space-y-2">
                    @forelse($user->riwayat_prestasi ?? [] as $ach)
                        <li class="p-3 bg-blue-50 rounded shadow hover:bg-blue-100 transition">
                            {{ $ach['rank'] ?? '-' }} | {{ $ach['year'] ?? '-' }} - {{ $ach['event'] ?? '-' }}
                        </li>
                    @empty
                        <li class="text-gray-500">Belum ada prestasi yang ditambahkan.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
