<x-layout title="Beranda" :transparent="true">
    
        <section class="relative h-screen flex items-center justify-start overflow-hidden">
          <!-- Background Image -->
          <img src="/images/mahasiswa-uij2.jpeg"
              class="absolute inset-0 w-full h-full object-cover"
              alt="Background">

          <!-- Overlay -->
          <div class="absolute inset-0 bg-black/40"></div>

          <!-- Content -->
          <div class="relative z-10 max-w-7xl px-6 lg:px-20">

              <div data-aos="fade-up">
                  <h1 class="text-white text-4xl md:text-6xl font-bold leading-tight">
                      Penerimaan Mahasiswa Baru
                  </h1>
              </div>

              <div data-aos="fade-up" data-aos-delay="200">
                  <p class="text-white/90 mt-6 text-lg max-w-xl">
                      Universitas Islam Jember adalah lembaga pendidikan tinggi yang
                      didirikan oleh Yayasan Pendidikan Nahdlatul Ulama (YPNU) Jember
                  </p>
              </div>

              <div data-aos="fade-up" data-aos-delay="400" class="mt-8">
                  <a href="/register"
                      class="inline-block  bg-green-700 text-white px-6 py-3 rounded-full
                            hover:bg-yellow-400 hover:text-gray-900 transition duration-300">
                      Daftar Sekarang
                  </a>
              </div>

          </div>

        </section>

   
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <section id="alur-pendaftaran" class="py-16 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-3xl font-bold text-center text-green-700 mb-4">Alur Pendaftaran Mahasiswa Baru</h2>
                <p class="text-center text-gray-600 mb-12">Ikuti langkah-langkah berikut untuk melakukan pendaftaran
                    mahasiswa baru</p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    <!-- Step 1 -->
                    <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition duration-300">
                        <div
                            class="flex items-center justify-center w-16 h-16 rounded-full bg-green-100 text-green-700 text-xl font-bold mx-auto mb-4">
                            1</div>
                        <h3 class="text-xl font-semibold text-center text-gray-800 mb-2">Registrasi Akun</h3>
                        <p class="text-center text-gray-600">Buat akun pendaftaran dengan mengisi data diri dan email
                            aktif.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition duration-300">
                        <div
                            class="flex items-center justify-center w-16 h-16 rounded-full bg-green-100 text-green-700 text-xl font-bold mx-auto mb-4">
                            2</div>
                        <h3 class="text-xl font-semibold text-center text-gray-800 mb-2">Isi Formulir</h3>
                        <p class="text-center text-gray-600">Lengkapi data pendidikan, program studi, dan upload dokumen
                            yang diperlukan.</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition duration-300">
                        <div
                            class="flex items-center justify-center w-16 h-16 rounded-full bg-green-100 text-green-700 text-xl font-bold mx-auto mb-4">
                            3</div>
                        <h3 class="text-xl font-semibold text-center text-gray-800 mb-2">Cetak Bukti & Verifikasi</h3>
                        <p class="text-center text-gray-600">Cetak bukti pendaftaran dan tunggu proses verifikasi oleh
                            admin kampus.</p>
                    </div>

                </div>
            </div>
        </section>


        {{-- Jalur Pendaftaran --}}
        <section class="py-12 px-4 max-w-7xl mx-auto" id="jalur-pendaftaran">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-center text-green-700 mb-4">Jalur Pendaftaran</h2>

                <p class="mt-2 text-lg text-gray-600">Universitas Islam Jember memiliki berbagai macam jalur pendaftaran
                    mahasiswa baru.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Card 1 -->
                <div
                    class="bg-white rounded-xl p-6 shadow-md hover:bg-green-700 transition duration-300 transform hover:-translate-y-1 hover:text-white hover:shadow-lg">
                    <h3 class="text-lg font-semibold mb-2">Reguler</h3>
                    <p>Adalah jalur untuk menjaring mahasiswa baru jenjang Diploma 3 (D3), Sarjana (S1), Profesi dan
                        Pascasarjana (S2) melalui tes Seleksi Penerimaan Mahasiswa Baru (SPMB) Universitas Islam jember
                    </p>
                </div>

                <!-- Card 2 -->
                <div
                    class="bg-white rounded-xl p-6 shadow-md hover:bg-green-700 transition duration-300 transform hover:-translate-y-1 hover:text-white hover:shadow-lg">
                    <h3 class="text-lg font-semibold mb-2">Beasiswa Tahfidz Al-Qur'an</h3>
                    <p>Jalur Pendaftaran bagi calon mahasiswa yang memiliki kemampuan hafalan Al-Qur'an sebanyak 10, 20
                        dan 30 Juz</p>
                </div>

                <!-- Card 3 -->
                <div
                    class="bg-white rounded-xl p-6 shadow-md hover:bg-green-700 transition duration-300 transform hover:-translate-y-1 hover:text-white hover:shadow-lg">
                    <h3 class="text-lg font-semibold mb-2">Beasiswa Baca Kitab Kuning</h3>
                    <p>Jalur Pendaftaran bagi calon mahasiswa yang memiliki kemampuan baca kitab kuning (kitab gundul).
                    </p>
                </div>

                <!-- Card 4 -->
                <div
                    class="bg-white rounded-xl p-6 shadow-md hover:bg-green-700 transition duration-300 transform hover:-translate-y-1 hover:text-white hover:shadow-lg">
                    <h3 class="text-lg font-semibold mb-2">Beasiswa Prestasi Akademik</h3>
                    <p>Jalur beasiswa Prestasi Akademik merupakan Jalur Pendaftaran untuk menjaring calon mahasiswa baru
                        yang memiliki prestasi akademik di jenis jalur asal.</p>
                </div>

                <!-- Card 5 -->
                <div
                    class="bg-white rounded-xl p-6 shadow-md hover:bg-green-700 transition duration-300 transform hover:-translate-y-1 hover:text-white hover:shadow-lg">
                    <h3 class="text-lg font-semibold mb-2">Beasiswa Penelusuran Minat & Kemampuan</h3>
                    <p>Adalah jalur penelusuran prestasi minat dan kemampuan yang pernah diraih oleh calon mahasiswa
                        mulai tingkat kabupaten, provinsi, nasional sampai internasional.</p>
                </div>

                <!-- Card 6 -->
                <div
                    class="bg-white rounded-xl p-6 shadow-md hover:bg-green-700 transition duration-300 transform hover:-translate-y-1 hover:text-white hover:shadow-lg">
                    <h3 class="text-lg font-semibold mb-2">Beasiswa Aktif Organisasi</h3>
                    <p>Merupakan Jalur Pendaftaran untuk menjaring calon mahasiswa baru yang memiliki prestasi dalam
                        keaktifan berorganisasi atau keikutsertaan keorganisasian intra maupun ekstra jenis jalur.</p>
                </div>

            </div>
        </section>



        {{--  --}}
        <div class="py-24 sm:py-32">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <dl class="grid grid-cols-1 gap-x-8 gap-y-16 text-center lg:grid-cols-3">
                    <div class="mx-auto flex max-w-xs flex-col gap-y-4">
                        <dt class="text-base/7 text-gray-600">Mahasiswa</dt>
                        <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl">3000 +
                        </dd>
                    </div>
                    <div class="mx-auto flex max-w-xs flex-col gap-y-4">
                        <dt class="text-base/7 text-gray-600">Dosen</dt>
                        <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl">100 +
                        </dd>
                    </div>
                    <div class="mx-auto flex max-w-xs flex-col gap-y-4">
                        <dt class="text-base/7 text-gray-600">Program Studi</dt>
                        <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl">14</dd>
                    </div>
                </dl>
            </div>
        </div>

    </div>
</x-layout>
