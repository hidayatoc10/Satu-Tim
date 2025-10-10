<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jelajahi</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;700&display=swap" rel="stylesheet" />

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            window.toggleSidebar = function() {
                const sidebar = document.getElementById("sidebar");
                const overlay = document.getElementById("overlay");

                sidebar.classList.toggle("-translate-x-full");
                overlay.classList.toggle("hidden");
            };
        });
    </script>

</head>

<body class="font-[Poppins] bg-white text-[#0c1d51]">

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed top-0 left-0 w-[230px] min-h-screen bg-white border-r border-gray-200 p-5
  transform transition-transform duration-300
  -translate-x-full lg:translate-x-0 z-50 shadow-lg">

        <div class="flex items-center justify-between mb-6">
            <!-- Tombol close, hanya muncul di mobile -->
            <button class="lg:hidden text-xl" onclick="toggleSidebar()">✖</button>
        </div>

        <ul class="space-y-3">
            <li>
                <a href="{{ route('dashboard') }}"
                    class="block px-3 py-2 rounded-md hover:bg-[#6c63ff] hover:text-white transition">
                    Beranda
                </a>
            </li>
            <li>
                {{-- <a href="/profile"
         class="block px-3 py-2 rounded-md hover:bg-[#6c63ff] hover:text-white transition">
         Profil
      </a> --}}
            </li>
        </ul>
    </aside>

    <!-- Overlay untuk sidebar mobile -->
    <div id="overlay" class="hidden fixed inset-0 bg-black/40 z-40 lg:hidden" onclick="toggleSidebar()">
    </div>

    <!-- Navbar Mobile -->
    <header
        class="lg:hidden flex items-center justify-between bg-white border-b border-gray-200 p-4 sticky top-0 z-30 shadow-sm">
        <h1 class="font-bold text-lg">PrestasiKita</h1>
        <button onclick="toggleSidebar()" class="text-2xl">☰</button>
    </header>

    <!-- Hero Section -->
    <header class="text-center py-10 bg-white" data-aos="fade-down">
        <h1 class="text-5xl md:text-7xl font-extrabold text-[#0a1a44] leading-tight mb-8">
            JELAJAHI <br /> BANYAK IDE
        </h1>

        <div class="flex justify-center mb-6" data-aos="zoom-in">
            <img src="{{ asset('images/search-img.png') }}" alt="header" class="w-4/5 max-w-2xl" />
        </div>

        <!-- Search Box -->
        <form action="{{ route('telusuri.index') }}" method="GET"
    class="flex flex-wrap items-center gap-2 relative max-w-3xl mx-auto px-6 py-3 border border-[#8ccdeb] rounded-full bg-white shadow"
    data-aos="fade-up">

    <!-- Badge filter yang tampil di UI -->
    <div id="selected-filters" class="flex flex-wrap items-center gap-2"></div>

    <!-- Input search -->
    <input id="searchInput" type="text" name="q" value="{{ request('q') }}"
        placeholder="Cari berdasarkan kata kunci atau gunakan filter..."
        class="flex-1 min-w-[150px] border-none outline-none text-base px-2 py-2 bg-transparent" />

    <!-- Hidden filter untuk dikirim ke backend -->
    <div id="hiddenFilters"></div>

    <!-- Tombol filter -->
    <button type="button"
        class="absolute right-14 top-1/2 -translate-y-1/2 text-[#0c1d51]" id="filterToggle">
        <i data-feather="sliders"></i>
    </button>

    <!-- Tombol search -->
    <button type="submit"
        class="absolute right-6 top-1/2 -translate-y-1/2 text-[#0c1d51]">
        <i data-feather="search"></i>
    </button>
</form>



        <div id="filterBox"
            class="hidden max-w-xl mx-auto mt-4 p-6 border border-[#8ccdeb] rounded-lg bg-white text-left shadow"
            data-aos="fade-up">
            <!-- Jenis -->
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-[#0c1d51] mb-2">JENIS</h3>
                <div class="flex flex-wrap gap-3">
                    <span
                        class="filter px-3 py-1 rounded-full text-white bg-red-600 text-sm font-semibold cursor-pointer">KOMPETISI</span>
                    <span
                        class="filter px-3 py-1 rounded-full text-white bg-blue-600 text-sm font-semibold cursor-pointer">RISET</span>
                    <span
                        class="filter px-3 py-1 rounded-full text-white bg-yellow-500 text-sm font-semibold cursor-pointer">PROYEK</span>
                </div>
            </div>
            <!-- Bidang -->
            <div>
                <h3 class="text-sm font-semibold text-[#0c1d51] mb-2">BIDANG</h3>
                <div class="flex flex-wrap gap-3">
                    <span
                        class="filter px-3 py-1 rounded-full text-white bg-purple-600 text-sm font-semibold cursor-pointer">Pendidikan</span>
                    <span
                        class="filter px-3 py-1 rounded-full text-white bg-green-600 text-sm font-semibold cursor-pointer">Sains</span>
                    <span
                        class="filter px-3 py-1 rounded-full text-white bg-teal-600 text-sm font-semibold cursor-pointer">Teknologi</span>
                    <span
                        class="filter px-3 py-1 rounded-full text-white bg-orange-600 text-sm font-semibold cursor-pointer">Bahasa</span>
                    <span
                        class="filter px-3 py-1 rounded-full text-white bg-pink-600 text-sm font-semibold cursor-pointer">Sosial</span>
                    <span
                        class="filter px-3 py-1 rounded-full text-white bg-yellow-800 text-sm font-semibold cursor-pointer">Ekonomi</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="px-6 md:px-12 py-10 max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold border-b-4 border-[#8ccdeb] mb-8" data-aos="fade-right">
            HASIL PENCARIAN
        </h2>

        <!-- Grid Card -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($data as $item)
                <div class="border border-[#8ccdeb] rounded-xl p-6 bg-white shadow hover:shadow-lg transition transform hover:-translate-y-2"
                    data-aos="zoom-in">
                    <h3 class="font-semibold text-lg mb-3 line-clamp-2">
                        {{ $item->judul }}
                    </h3>
                    <p class="text-sm text-gray-600 mb-4 line-clamp-5">
                        {{ $item->deskripsi_singkat }}
                    </p>
                    <div class="flex gap-2 mb-4">
                        <span
                            class="px-3 py-1 rounded-full text-white bg-blue-600 text-xs font-semibold">{{ $item->jenis }}</span>
                        <span
                            class="px-3 py-1 rounded-full text-white bg-green-600 text-xs font-semibold">{{ $item->bidang }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-gray-600 border-b border-[#8ccdeb] pb-2 mb-3">
                        <span class="flex items-center gap-1"><i data-feather="calendar"></i>
                            {{ \Carbon\Carbon::parse($item->waktu_pelaksanaan)->format('d M Y') }}
                        </span>
                        <span class="flex items-center gap-1"><i data-feather="user"></i>
                            {{ $item->kapasitas_tim }}</span>
                    </div>
                    <a href="{{ route('artikel.detail', $item->id) }}" class="text-sm font-semibold text-[#0c1d51] hover:text-blue-600">Selengkapnya
                        »</a>
                </div>
            @empty
                <p class="text-gray-500 col-span-4">Tidak ada hasil ditemukan.</p>
            @endforelse
        </div>

    </main>

    <!-- Icon -->
    <script src="https://unpkg.com/feather-icons"></script>
    <script>
        feather.replace();
    </script>

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <!-- Filter Script -->
    <script>
        const hiddenFilters = document.getElementById('hiddenFilters');
        const selectedFilters = document.getElementById('selected-filters');
        const filterToggle = document.getElementById("filterToggle");
        const filterBox = document.getElementById("filterBox");

        // toggle box filter
        filterToggle.addEventListener("click", () => {
            filterBox.classList.toggle("hidden");
        });

        document.querySelectorAll('#filterBox span').forEach(filter => {
            filter.addEventListener('click', () => {
                const filterText = filter.textContent.trim();
                const filterColor = getComputedStyle(filter).backgroundColor;

                // jangan duplikat filter
                if (document.querySelector(`#selected-filters span[data-filter="${filterText}"]`)) return;

                // bikin badge tampil di UI
                const badge = document.createElement('span');
                badge.className =
                    "flex items-center gap-2 text-white px-3 py-1 rounded-full text-sm font-medium cursor-default animate-bounceIn";
                badge.style.backgroundColor = filterColor;
                badge.setAttribute("data-filter", filterText);

                // bikin hidden input untuk dikirim ke form
                const hidden = document.createElement('input');
                hidden.type = "hidden";
                hidden.name = "filters[]";
                hidden.value = filterText;
                hidden.setAttribute("data-filter", filterText);

                hiddenFilters.appendChild(hidden);

                badge.innerHTML = `
                ${filterText}
                <button class="ml-1 hover:text-gray-200 transition" aria-label="Hapus filter">&times;</button>
            `;

                // hapus filter + hidden input kalau diclose
                badge.querySelector("button").addEventListener("click", () => {
                    badge.classList.add("animate-fadeOut");
                    setTimeout(() => {
                        badge.remove();
                        hidden.remove();
                    }, 300);
                });

                selectedFilters.appendChild(badge);
            });
        });
    </script>
</body>

</html>
