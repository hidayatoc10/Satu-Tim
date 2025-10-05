<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aplikasi Profil</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn { animation: fadeIn 0.6s ease-in-out; }
  </style>
  <script>
     document.addEventListener("DOMContentLoaded", () => {
    window.toggleSidebar = function () {
      const sidebar = document.getElementById("sidebar");
      const overlay = document.getElementById("overlay");

      // Toggle class supaya sidebar muncul/ilang
      
      sidebar.classList.toggle("-translate-x-full");
      overlay.classList.toggle("hidden");
    };
  });
  </script>
</head>
<body class="bg-gray-100">
     <!-- Sidebar -->
<aside id="sidebar"
  class="fixed top-0 left-0 w-[230px] min-h-screen bg-white border-r border-gray-200 p-5
  transform transition-transform duration-300
  -translate-x-full lg:translate-x-0 z-50 shadow-lg">

  <div class="flex items-center justify-between mb-6">
    {{-- <div class="w-[60px] h-[60px] bg-[#725cad] rounded-full"></div> --}}
    <!-- Tombol close, hanya muncul di mobile -->
    <button class="lg:hidden text-xl" onclick="toggleSidebar()">✖</button>
  </div>
  <!-- Overlay -->
    {{-- <h2 class="mb-8 text-[#111] text-xl font-semibold">Nama</h2> --}}
    <ul class="space-y-3">
      <li><a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md hover:bg-[#6c63ff] hover:text-white transition">Beranda</a></li>
      {{-- <li><a href="#" class="block px-3 py-2 rounded-md hover:bg-[#6c63ff] hover:text-white transition">Notifikasi</a></li>
      <!-- Menu di Navbar -->
      <li><a href="/profile" class="block px-3 py-2 rounded-md hover:bg-[#6c63ff] hover:text-white transition">Profil</a></li> --}}
    </ul>
</aside>


  </aside>

  <!-- Overlay untuk sidebar mobile -->
  <div id="overlay" class="hidden fixed inset-0 bg-black/40 z-40 lg:hidden" onclick="toggleSidebar()"></div>

  <!-- Content -->
  <main class="flex-1 w-full lg:ml-[230px]">

    <!-- Navbar Mobile -->
    <header class="lg:hidden flex items-center justify-between bg-white border-b border-gray-200 p-4 sticky top-0 z-30 shadow-sm" data-aos="fade-down">
      <h1 class="font-bold text-lg">Profil</h1>
      <button onclick="toggleSidebar()" class="text-2xl">☰</button>
    </header>

  <div class="min-h-screen">
    @yield('content')
  </div>
</body>
</html>
