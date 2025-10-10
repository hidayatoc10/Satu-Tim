<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $content->judul }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    {{-- Sidebar --}}
    <aside id="sidebar"
        class="fixed top-0 left-0 w-[230px] min-h-screen bg-white border-r border-gray-200 p-5 z-50 shadow-lg">
        <div class="flex items-center justify-between mb-6">
            <img src="{{ asset('images/logo1.png') }}" alt="Logo" class="w-[100px] h-[100px] object-contain">
            <button class="lg:hidden text-xl" onclick="toggleSidebar()">✖</button>
        </div>

        <ul class="space-y-3">
            <li><a href="{{ route('dashboard') }}"
                    class="block px-3 py-2 rounded-md hover:bg-[#6c63ff] hover:text-white">Beranda</a></li>
            <li><a href="{{ route('notifications.indexs') }}"
                    class="block px-3 py-2 rounded-md hover:bg-[#6c63ff] hover:text-white">Notifikasi</a></li>
            <li><a href="{{ route('profile.show') }}"
                    class="block px-3 py-2 rounded-md hover:bg-[#6c63ff] hover:text-white">Profil</a></li>
        </ul>
    </aside>

    {{-- Content --}}
    <main class="flex-1 w-full lg:ml-[230px]">
        <div class="p-6">
            <div class="max-w-6xl mx-auto bg-white shadow rounded-2xl p-6">
                {{-- Judul --}}
                <h1 class="text-2xl font-bold text-indigo-900 mb-2">{{ $content->judul }}</h1>
                <p class="text-gray-600 mb-4">{{ $content->deskripsi_singkat }}</p>

                {{-- Tag (Perbaikan) --}}
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    {{-- Jenis konten --}}
                    <span class="px-4 py-1 text-sm font-semibold rounded-full bg-purple-600 text-white">
                        {{ $content->jenis }}
                    </span>

                    {{-- Bidang Peminatan --}}
                    @if (!empty($content->user->bidang) && is_array($content->user->bidang))
                        @foreach ($content->user->bidang as $b)
                            <span
                                class="px-3 py-1 bg-purple-500 text-white text-sm rounded-full">{{ $b }}</span>
                        @endforeach
                    @else
                        <p class="text-sm text-gray-500">Tidak ada bidang peminatan.</p>
                    @endif
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {{-- Kiri --}}
                    <div class="lg:col-span-2 space-y-4">
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-2">Deskripsi Singkat</h3>
                            <p class="text-gray-600 text-sm">{{ $content->deskripsi_singkat }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div class="flex items-center gap-2">
                                <span>📅</span>
                                <span>{{ \Carbon\Carbon::parse($content->waktu_pelaksanaan)->translatedFormat('d F Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                👥
                                {{ $content->members()->wherePivot('status', 'accepted')->count() }}/{{ $content->kapasitas_tim }}
                            </div>
                        </div>

                        <div>
                            <h3 class="font-semibold text-gray-800 mb-2">Informasi Tambahan</h3>
                            <p class="text-gray-600 text-sm">{{ $content->informasi_tambahan ?? '-' }}</p>
                        </div>

                        {{-- Form ajakan / status --}}
                        <div class="border-t pt-4">
                            @if ($isOwner)
                                <p class="font-semibold text-gray-500 text-center">Ini proyek kamu sendiri.</p>
                            @elseif($isFull)
                                <div class="text-center bg-red-100 border border-red-300 rounded-lg p-3">
                                    <p class="font-bold text-red-600 text-lg">SUDAH FULL</p>
                                    <p class="text-sm text-gray-600">Maaf, jumlah partner untuk proyek ini sudah mencapai batas maksimal.</p>
                                </div>
                            @elseif($isMember)
                                <p class="font-semibold text-green-600 text-center">Kamu sudah bergabung di proyek ini.</p>
                            @else
                                <form method="POST" action="{{ route('artikel.join', $content->id) }}">
                                    @csrf
                                    <p class="font-semibold text-yellow-600 mb-2">
                                        Yuk, ajukan diri untuk bekerja sama!
                                    </p>
                                    <textarea name="alasan" class="w-full border rounded-lg p-3 border-[#8ccdeb] text-sm focus:ring focus:ring-indigo-200"
                                        placeholder="Berikan alasan mengapa kamu cocok..."></textarea>
                                    <button type="submit"
                                        class="mt-3 w-full py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg">
                                        JADI PARTNER
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    {{-- Kanan: Profil Pemilik --}}
                    <div class="border rounded-2xl border-[#8ccdeb] p-4 bg-gray-50 space-y-4">
                        <div class="flex flex-col items-center">
                            <img src="{{ asset($content->user->profile_picture) }}"
                                class="w-24 h-24 rounded-full mb-2 object-cover" alt="Profile">
                            <h3 class="font-bold text-gray-800">{{ $content->user->nama }}</h3>
                            <p class="text-sm text-gray-500">{{ strtoupper($content->user->prodi) }}</p>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Bidang Peminatan</h4>
                            <div class="flex flex-wrap gap-2">
                                @if (!empty($content->user->bidang) && is_array($content->user->bidang))
                                    @foreach ($content->user->bidang as $b)
                                        <span class="px-3 py-1 bg-purple-500 text-white text-xs rounded-full">{{ $b }}</span>
                                    @endforeach
                                @else
                                    <p class="text-sm text-gray-500">-</p>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Deskripsi Diri</h4>
                            <p class="text-sm text-gray-600">{{ $content->user->deskripsi_diri ?? '-' }}</p>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Riwayat Prestasi</h4>
                            @if (!empty($content->user->riwayat_prestasi))
                                <ul class="list-disc pl-5 text-sm text-gray-600 space-y-1">
                                    @foreach ($content->user->riwayat_prestasi as $prestasi)
                                        <li>
                                            {{ $prestasi['rank'] ?? ($prestasi['prestasi'] ?? '') }} |
                                            {{ $prestasi['year'] ?? ($prestasi['tahun'] ?? '') }}
                                            {{ $prestasi['event'] ?? '' }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-sm text-gray-500">Belum ada data prestasi.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            window.toggleSidebar = function () {
                const sidebar = document.getElementById("sidebar");
                sidebar.classList.toggle("-translate-x-full");
            };
        });
    </script>
</body>

</html>
