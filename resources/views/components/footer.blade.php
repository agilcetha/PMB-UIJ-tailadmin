<footer class="bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
        
        {{-- Logo & Deskripsi --}}
        <div>
            <div class="flex items-center mb-4">
                <img src="/images/logo_UIJ.png" alt="Logo Universitas Islam Jember" class="h-16 w-16 mr-4">
                <h2 class="text-2xl font-bold text-white">Universitas Islam Jember</h2>
            </div>
          
            <p class="mt-4 text-sm">
                Universitas Islam Jember adalah lembaga pendidikan tinggi yang didirikan oleh Yayasan Pendidikan Nahdlatul Ulama (YPNU) Jember.
            </p>
        </div>

        {{-- Link Navigasi --}}
        <div>
            <h3 class="text-lg font-semibold text-white mb-4">Navigasi</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="/home" class="hover:text-yellow-400">Beranda</a></li>
                <li><a href="/register" class="hover:text-yellow-400">Pendaftaran</a></li>
                <li><a href="/about" class="hover:text-yellow-400">Tentang Kami</a></li>
                <li><a href="/contact" class="hover:text-yellow-400">Kontak</a></li>
            </ul>
        </div>

        {{-- Kontak --}}
        <div>
            <h3 class="text-lg font-semibold text-white mb-4">Kontak</h3>
            <ul class="space-y-2 text-sm">
                <li>📍 Jl. Kiai Mojo No. 101, Jember</li>
                <li>📞 (0331) 123-456</li>
                <li>📧 info@uij.ac.id</li>
            </ul>
        </div>

        {{-- Sosial Media --}}
        <div>
            <h3 class="text-lg font-semibold text-white mb-4">Ikuti Kami</h3>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-yellow-400">🌐</a>
                <a href="#" class="hover:text-yellow-400">📘</a>
                <a href="#" class="hover:text-yellow-400">📸</a>
                <a href="#" class="hover:text-yellow-400">🐦</a>
            </div>
        </div>
    </div>

    {{-- Copyright --}}
    <div class="border-t border-gray-700 mt-8">
        <p class="text-center text-sm py-4">
            © {{ date('Y') }} Universitas Islam Jember. All rights reserved.
        </p>
    </div>
</footer>
