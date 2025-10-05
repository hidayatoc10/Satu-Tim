@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-8 bg-white shadow rounded-lg">
    <h2 class="text-3xl font-bold text-blue-800 mb-6">EDIT PROFIL</h2>

    <form action="{{ route('profile.edit') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="flex items-center mb-8">
            <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                <img src="{{ asset($user->profile_picture ?? 'https://via.placeholder.com/100') }}"
                     class="w-20 h-20 rounded-full object-cover">
            </div>
            <div class="ml-4">
                <h3 class="font-bold text-lg text-blue-900">{{ $user->nama }}</h3>
                <p class="text-gray-600">{{ $user->prodi }}</p>
                <span class="text-gray-400 text-sm">Nama & Prodi permanen</span>
            </div>
        </div>

        <!-- Deskripsi -->
        <div class="mb-6">
            <label class="block font-semibold text-blue-900 mb-2">Deskripsi Diri</label>
            <textarea name="deskripsi_diri" rows="4"
                class="w-full border rounded-lg p-4 border-[#8ccdeb] focus:ring-blue-400"
                placeholder="Tuliskan deskripsi diri...">{{ old('deskripsi_diri', $user->deskripsi_diri) }}</textarea>
        </div>

        <!-- Bidang -->
        <div class="mb-6">
            <label class="block font-semibold text-blue-900 mb-2">Bidang Peminatan</label>
            <div class="flex flex-wrap gap-3">
                @foreach($bidangOptions as $b)
                    <label>
                        <input type="radio" name="bidang" value="{{ $b }}" class="hidden peer"
                            {{ old('bidang', $user->bidang) == $b ? 'checked' : '' }}>
                        <span class="px-4 py-2 border rounded-full text-blue-700 border-blue-500 peer-checked:bg-blue-500 peer-checked:text-white cursor-pointer">
                            {{ $b }}
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Kontak -->
        <div class="mb-6">
            <label class="block font-semibold text-blue-900 mb-2">Kontak Email</label>
            <input type="email" name="kontak" value="{{ old('kontak', $user->kontak) }}"
                class="w-full border rounded-lg p-4 border-[#8ccdeb]" placeholder="Masukkan email">
        </div>

        <!-- Prestasi -->
        <div class="mb-6">
            <h3 class="font-semibold text-blue-900 mb-4">Riwayat Prestasi</h3>

            <div id="prestasi-container" class="grid md:grid-cols-2 gap-6">
                @php
                    $prestasi = old('riwayat_prestasi', $user->riwayat_prestasi ?? []);
                @endphp
                @forelse($prestasi as $i => $ach)
                    <div class="prestasi-item border rounded-lg p-4 border-[#8ccdeb]">
                        <h4 class="font-medium text-blue-700 mb-3">Prestasi {{ $i+1 }}</h4>
                        <input type="text" name="riwayat_prestasi[{{ $i }}][rank]" value="{{ $ach['rank'] ?? '' }}" class="w-full border rounded p-2 mb-3" placeholder="Peringkat">
                        <input type="text" name="riwayat_prestasi[{{ $i }}][year]" value="{{ $ach['year'] ?? '' }}" class="w-full border rounded p-2 mb-3" placeholder="Tahun">
                        <input type="text" name="riwayat_prestasi[{{ $i }}][event]" value="{{ $ach['event'] ?? '' }}" class="w-full border rounded p-2" placeholder="Nama Ajang">
                        <button type="button" class="mt-3 px-3 py-1 bg-red-500 text-white rounded remove-prestasi hover:bg-red-600">Hapus</button>
                    </div>
                @empty
                    <div class="prestasi-item border rounded-lg p-4 border-[#8ccdeb]">
                        <h4 class="font-medium text-blue-700 mb-3">Prestasi 1</h4>
                        <input type="text" name="riwayat_prestasi[0][rank]" class="w-full border rounded p-2 mb-3" placeholder="Peringkat">
                        <input type="text" name="riwayat_prestasi[0][year]" class="w-full border rounded p-2 mb-3" placeholder="Tahun">
                        <input type="text" name="riwayat_prestasi[0][event]" class="w-full border rounded p-2" placeholder="Nama Ajang">
                        <button type="button" class="mt-3 px-3 py-1 bg-red-500 text-white rounded remove-prestasi hover:bg-red-600">Hapus</button>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                <button type="button" id="add-prestasi"
                    class="px-4 py-2 bg-[#8ccdeb] text-white rounded hover:bg-blue-400">
                    + Tambah Prestasi
                </button>
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-4 mt-6">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">SIMPAN</button>
            <a href="{{ route('profile.show') }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded hover:bg-gray-400">BATAL</a>
        </div>
    </form>
</div>

<script>
    let prestasiCount = {{ count($prestasi ?? [0]) }};
    document.getElementById('add-prestasi').addEventListener('click', function () {
        const container = document.getElementById('prestasi-container');
        let newItem = document.createElement('div');
        newItem.classList.add('prestasi-item','border','rounded-lg','p-4','border-[#8ccdeb]');

        newItem.innerHTML = `
            <h4 class="font-medium text-blue-700 mb-3">Prestasi ${prestasiCount + 1}</h4>
            <input type="text" name="riwayat_prestasi[${prestasiCount}][rank]" class="w-full border rounded p-2 mb-3" placeholder="Peringkat">
            <input type="text" name="riwayat_prestasi[${prestasiCount}][year]" class="w-full border rounded p-2 mb-3" placeholder="Tahun">
            <input type="text" name="riwayat_prestasi[${prestasiCount}][event]" class="w-full border rounded p-2" placeholder="Nama Ajang">
            <button type="button" class="mt-3 px-3 py-1 bg-red-500 text-white rounded remove-prestasi hover:bg-red-600">Hapus</button>
        `;
        container.appendChild(newItem);
        prestasiCount++;
        newItem.querySelector('.remove-prestasi').addEventListener('click', function () {
            newItem.remove();
        });
    });

    // Aktifkan tombol hapus untuk item awal
    document.querySelectorAll('.remove-prestasi').forEach(btn => {
        btn.addEventListener('click', function () {
            btn.closest('.prestasi-item').remove();
        });
    });
</script>
@endsection
