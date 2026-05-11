@props([
    'transparent' => false,
])

<!-- NAVBAR -->
<div id="navbar" class="fixed top-0 left-0 w-full z-50 ">
      <nav id="navInner"
        class=" relative flex items-center px-6 py-4 lg:px-16 transition-all duration-300 {{ $transparent ? 'bg-transparent py-2' : 'bg-white shadow-md py-3 force-solid' }}">


        <!-- LOGO -->
        <div class="flex items-center gap-3">
            <img src="/images/logo_UIJ.png" class="h-10 w-auto">
            <span id="navText" class="font-semibold {{ $transparent ? 'text-white' : 'text-gray-800' }}">
                PMB Universitas Islam Jember
            </span>
        </div>

        <!-- DESKTOP MENU -->
        <div id="navMenu" class="hidden lg:flex items-center gap-8 font-medium absolute left-1/2 -translate-x-1/2 {{ $transparent ? 'text-white' : 'text-gray-800' }}">
            <a href="/home" 
            class="transition {{ request()->is('home') ? 'text-green-700 font-semibold border-b-2 border-green-700 pb-1' : 'hover:text-green-700' }}">Beranda</a>

            <a href="/daftar-fakultas"
            class="transition {{ request()->is('daftar-fakultas') ? 'text-green-700 font-semibold border-b-2 border-green-700 pb-1' : 'hover:text-green-700' }}">Fakultas</a>

            <a href="#"
            class="transition {{ request()->is('pembiayaan') ? 'text-green-700 font-semibold border-b-2 border-green-700 pb-1' : 'hover:text-green-700' }}">Pembiayaan</a>

            <a href="#"
            class="transition {{ request()->is('beasiswa') ? 'text-green-700 font-semibold border-b-2 border-green-700 pb-1' : 'hover:text-green-700' }}">Beasiswa</a>

            <!-- DROPDOWN -->
            {{-- <div class="relative group">
        <button class="flex items-center gap-1 hover:text-green-700 transition">
          Fakultas
          <svg class="w-4 h-4 transition group-hover:rotate-180" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>

        <div class="absolute top-6 left-0 invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition duration-200 bg-white shadow-lg rounded-lg p-4 w-64">
          <a href="#" class="block p-2 rounded hover:bg-gray-100">Fakultas Teknik</a>
          <a href="#" class="block p-2 rounded hover:bg-gray-100">Fakultas Ekonomi</a>
          <a href="#" class="block p-2 rounded hover:bg-gray-100">Fakultas Pertanian</a>
          <a href="#" class="block p-2 rounded hover:bg-gray-100">Fakultas Agama Islam</a>
        </div>
      </div> --}}

        </div>

        <!-- LOGIN -->
        <div class="hidden lg:block ml-auto">
            <a href="/login"
                class="bg-green-700 text-white px-5 py-2 rounded-full hover:bg-yellow-400 hover:text-gray-900 transition">
                Login
            </a>
        </div>

        <!-- MOBILE BUTTON -->
        <button onclick="openMenu()" class="lg:hidden text-2xl ml-auto">
            ☰
        </button>

    </nav>
</div>


<!-- MOBILE MENU (DI LUAR NAVBAR) -->
<div id="mobileMenu"
    class="fixed inset-0 bg-white/70 backdrop-blur-2xl z-[999] flex flex-col items-center justify-center gap-6 text-lg font-medium transform -translate-x-full transition duration-300">

    <a href="#jalur-pendaftaran" onclick="closeMenu()">Info Pendaftaran</a>

    {{-- <div>
        <button onclick="toggleDropdown()" class="flex items-center gap-1">
            Fakultas ▼
        </button>

        <div id="dropdownMobile" class="hidden flex flex-col mt-2 text-sm text-gray-600">
            <a href="#" onclick="closeMenu()">Fakultas Teknik</a>
            <a href="#" onclick="closeMenu()">Fakultas Ekonomi</a>
            <a href="#" onclick="closeMenu()">Fakultas Pertanian</a>
            <a href="#" onclick="closeMenu()">Fakultas Agama Islam</a>
        </div>
    </div> --}}

    <a href="#" onclick="closeMenu()">Biaya</a>
    <a href="#" onclick="closeMenu()">Beasiswa</a>

    <a href="/login" class="bg-green-700 text-white px-6 py-2 rounded-full" onclick="closeMenu()">Login</a>

    <button onclick="closeMenu()" class="text-3xl">✕</button>

</div>
