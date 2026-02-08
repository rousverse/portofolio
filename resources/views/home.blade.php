<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Portofolio</title>
    <link href="/src/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
     <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap"
     rel="stylesheet">
    @vite('resources/css/app.css')
</head>
<body class="h-full">
        <x-nav-bar></x-nav-bar>

       <main class="relative grid min-h-screen place-items-center bg-white px-6 py-16 lg:min-h-[112vh] lg:py-24 lg:px-8">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,var(--tw-gradient-stops))] from-gray-50 via-transparent to-transparent opacity-50"></div>

            <div class="relative text-center">
                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-cinzel font-normal tracking-[0.2em] lg:tracking-[0.3em] text-gray-900 transition-all duration-700 hover:tracking-[0.25em] lg:hover:tracking-[0.35em]">
                    PORTOFOLIO
                </h1>

                <div class="mx-auto mt-6 h-px w-12 bg-gray-300"></div>

                <p class="mt-6 font-cinzel text-xs sm:text-sm lg:text-base font-light tracking-[0.3em] lg:tracking-[0.5em] text-gray-400 uppercase">
                    Syaza Rous Cania
                </p>

                <div class="mt-12 animate-bounce text-gray-300">
                    <span class="text-xs tracking-[0.2em] uppercase">Scroll</span>
                </div>
            </div>
        </main>

                <div class="bg-[#f3f4f6]">
                <div class="mx-auto max-w-7xl px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 items-center min-h-screen">

                    <!-- FOTO -->
                    <div class="flex justify-center lg:justify-start">
                        <div class="relative group">
                            <!-- Decorative elements -->
                            <div class="absolute -inset-2 bg-gradient-to-r from-gray-200 to-gray-300 rounded-2xl blur opacity-30 group-hover:opacity-50 transition-all duration-500"></div>
                            <img
                                src="/img/syaza.png"
                                alt="Syaza"
                                class="relative w-95 mt-6 max-w-xs lg:max-w-sm object-contain rounded-xl shadow-2xl ring-1 ring-gray-200/50"
                            />
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="mt-8 lg:mt-0 lg:pl-12">
                        <div class="relative">
                            <!-- Section Header -->
                            <h1 class="font-cinzel text-4xl font-normal tracking-[0.15em] text-gray-900 mb-4">
                                Tentang Saya
                            </h1>
                            <div class="h-px w-16 bg-gray-300"></div>
                        </div>

                        <!-- Description -->
                        <div class="mt-8 ml-2 space-y-6 text-lg leading-relaxed text-gray-600 text-justify ">
                            <p>
                                Merupakan mahasiswa aktif semester 6 Program Studi Sistem Informasi yang
                                memiliki minat pada pengembangan web. Selama perkuliahan, saya terbiasa
                                membangun sistem yang berkaitan dengan pengolahan data, analisis, database,
                                serta mampu beradaptasi dengan perkembangan teknologi untuk meningkatkan efisiensi
                                dan efektivitas kerja.
                            </p>
                            <p>
                                Selain itu, saya memiliki latar belakang administrasi perkantoran sehingga terbiasa
                                melakukan pengarsipan serta bekerja secara rapi, teliti, dan terstruktur dalam mengelola
                                data maupun dokumen.
                            </p>
                        </div>

                        <!-- Skills Tags -->
                        <div class="mt-10 flex flex-wrap gap-3">
                            <span class="px-5 py-2 text-sm font-medium bg-white/60 backdrop-blur-sm text-gray-700 border border-white/50 rounded-full hover:bg-white hover:shadow-md transition-all duration-300">
                                Web Development
                            </span>
                            <span class="px-5 py-2 text-sm font-medium bg-white/60 backdrop-blur-sm text-gray-700 border border-white/50 rounded-full hover:bg-white hover:shadow-md transition-all duration-300">
                                Database Management
                            </span>
                            <span class="px-5 py-2 text-sm font-medium bg-white/60 backdrop-blur-sm text-gray-700 border border-white/50 rounded-full hover:bg-white hover:shadow-md transition-all duration-300">
                                Office Administration
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>



<main class="min-h-screen px-6 py-16 lg:px-8">
  <div class="max-w-5xl mx-auto">
    <!-- Section Title -->
    <div class="text-center mb-16">
      <h1 class="font-cinzel text-4xl md:text-5xl font-normal tracking-[0.15em] text-gray-900 mb-4">
        Education Background
      </h1>
      <div class="h-px w-16 bg-gray-300 mx-auto"></div>
    </div>

    <!-- Education Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

      <!-- SMK Card -->
      <div class="group relative backdrop-blur-xl bg-white/40 border border-white/50 rounded-2xl shadow-[0_8px_32px_0_rgba(31,38,135,0.1)] overflow-hidden hover:shadow-[0_8px_32px_0_rgba(31,38,135,0.15)] transition-all duration-500">
        <!-- Glossy highlight -->
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/60 to-transparent"></div>

        <div class="p-8 md:p-10 flex flex-col items-center text-center">
          <!-- Logo -->
          <div class="relative p-4 bg-white/50 rounded-2xl mb-6 group-hover:bg-white/70 transition-all duration-300">
            <img src="/img/smk.png" alt="SMK NEGERI 1 TEBING TINGGI" class="w-24 h-24 object-contain" />
          </div>

          <!-- School Name -->
          <h2 class="font-cinzel text-xl md:text-2xl font-medium text-gray-900 mb-2 tracking-wide">
            SMK NEGERI 1 TEBING TINGGI
          </h2>

          <!-- Major -->
          <span class="inline-block px-4 py-1 rounded-full bg-white/60 text-sm text-gray-700 uppercase tracking-wider mb-4">
            Otomatisasi Tata Kelola Perkantoran
          </span>

          <!-- Year -->
          <p class="text-gray-500 font-light tracking-wide">2019 — 2022</p>

          <!-- Visit Button -->
          <a href="https://www.smkn1ttslp.sch.id/" target="_blank"
             class="mt-8 px-8 py-3 rounded-full bg-gray-800/80 hover:bg-gray-800 text-white text-sm font-medium tracking-wider uppercase transition-all duration-300">
            Kunjungi Website
          </a>
        </div>
      </div>


      <!-- University Card -->
      <div class="group relative backdrop-blur-xl bg-white/40 border border-white/50 rounded-2xl shadow-[0_8px_32px_0_rgba(31,38,135,0.1)] overflow-hidden hover:shadow-[0_8px_32px_0_rgba(31,38,135,0.15)] transition-all duration-500">
        <!-- Glossy highlight -->
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/60 to-transparent"></div>

        <div class="p-8 md:p-10 flex flex-col items-center text-center">
          <!-- Logo -->
          <div class="relative p-4 bg-white/50 rounded-2xl mb-6 group-hover:bg-white/70 transition-all duration-300">
            <img src="/img/unilak.png" alt="Universitas Lancang Kuning" class="w-24 h-24 object-contain" />
          </div>

          <!-- University Name -->
          <h2 class="font-cinzel text-xl md:text-2xl font-medium text-gray-900 mb-2 tracking-wide">
            UNIVERSITAS LANCANG KUNING
          </h2>

          <!-- Study Program -->
          <span class="inline-block px-4 py-1 rounded-full bg-white/60 text-sm text-gray-700 uppercase tracking-wider mb-4">
            Program Studi Sistem Informasi
          </span>

          <!-- Year -->
          <p class="text-gray-500 font-light tracking-wide">2023 — Sekarang</p>

          <!-- Visit Button -->
          <a href="https://unilak.ac.id" target="_blank"
             class="mt-8 px-8 py-3 rounded-full bg-gray-800/80 hover:bg-gray-800 text-white text-sm font-medium tracking-wider uppercase transition-all duration-300">
            Kunjungi Website
          </a>
        </div>
      </div>

    </div>
  </div>
</main>

<!-- Experience Section -->
<main class="bg-white px-6 py-16 lg:px-8">
  <div class="max-w-6xl mx-auto"> <div class="text-center mb-16">
      <h1 class="font-cinzel text-4xl md:text-5xl font-normal tracking-[0.15em] text-gray-900 mb-4">
        Experience
      </h1>
      <div class="h-px w-16 bg-gray-300 mx-auto"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">

      <div class="group relative backdrop-blur-xl bg-white/60 border border-gray-200 rounded-2xl shadow-[0_8px_32px_0_rgba(31,38,135,0.1)] overflow-hidden hover:shadow-[0_8px_32px_0_rgba(31,38,135,0.15)] transition-all duration-500">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-gray-300/60 to-transparent"></div>
        <div class="p-8 md:p-10 flex flex-col items-center text-center h-full">
          <div class="relative p-2 mb-6 h-32 flex items-center">
            <img src="/img/pelindo.png" alt="PT. PELINDO 1" class="w-48 h-auto object-contain" />
          </div>
          <h2 class="font-cinzel text-xl md:text-2xl font-semibold text-gray-900 tracking-wide">
            PT. PELINDO 1
          </h2>
          <span class="inline-block mt-3 px-4 py-1 rounded-full bg-gray-100 text-sm text-gray-700 uppercase tracking-wider mb-4">
            Staff Administrasi
          </span>
          <p class="text-gray-500 font-light tracking-wide mt-auto">Internship (April 2021 - Juli 2021)</p>
        </div>
      </div>

      <div class="group relative backdrop-blur-xl bg-white/60 border border-gray-200 rounded-2xl shadow-[0_8px_32px_0_rgba(31,38,135,0.1)] overflow-hidden hover:shadow-[0_8px_32px_0_rgba(31,38,135,0.15)] transition-all duration-500">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-gray-300/60 to-transparent"></div>
        <div class="p-8 md:p-10 flex flex-col items-center text-center h-full">
          <div class="relative p-2 mb-6 h-32 flex items-center">
            <img src="/img/pkm.png" alt="PKM" class="w-48 h-auto object-contain" />
          </div>
          <h2 class="font-cinzel text-xl md:text-2xl font-semibold text-gray-900 tracking-wide">
            PKM - SOFT SKILL
          </h2>
          <span class="inline-block mt-3 px-4 py-1 rounded-full bg-gray-100 text-sm text-gray-700 uppercase tracking-wider mb-4">
            Project Management
          </span>
          <p class="text-gray-500 font-light tracking-wide mt-auto">Leadership & Communication Training</p>
        </div>
      </div>

    </div> </div>
</main>

<!-- Skills Section -->
<main class="bg-white px-6 py-16 lg:px-8">
  <div class="max-w-5xl mx-auto">
    <!-- Section Title -->
    <div class="text-center mb-16">
      <h1 class="font-cinzel text-4xl md:text-5xl font-normal tracking-[0.15em] text-gray-900 mb-4">
        Skills
      </h1>
      <div class="h-px w-16 bg-gray-300 mx-auto"></div>
    </div>

    <!-- Skills Grid -->
    <div class="flex flex-wrap justify-center gap-4">

      <!-- Laravel -->
      <div class="group relative backdrop-blur-xl bg-white/40 border border-white/50 rounded-xl shadow-[0_4px_16px_0_rgba(31,38,135,0.1)] overflow-hidden hover:shadow-[0_4px_24px_0_rgba(31,38,135,0.15)] transition-all duration-500 p-6 flex flex-col items-center text-center">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/60 to-transparent"></div>
        <div class="w-12 h-12 rounded-full bg-white/50 flex items-center justify-center mb-3 group-hover:bg-white/70 transition-all duration-300">
          <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
        </div>
        <span class="text-sm font-medium text-gray-700 uppercase tracking-wider">Laravel</span>
      </div>

      <!-- PHP & MySQL -->
      <div class="group relative backdrop-blur-xl bg-white/40 border border-white/50 rounded-xl shadow-[0_4px_16px_0_rgba(31,38,135,0.1)] overflow-hidden hover:shadow-[0_4px_24px_0_rgba(31,38,135,0.15)] transition-all duration-500 p-6 flex flex-col items-center text-center">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/60 to-transparent"></div>
        <div class="w-12 h-12 rounded-full bg-white/50 flex items-center justify-center mb-3 group-hover:bg-white/70 transition-all duration-300">
          <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
          </svg>
        </div>
        <span class="text-sm font-medium text-gray-700 uppercase tracking-wider">PHP & MySQL</span>
      </div>

      <!-- HTML & CSS -->
      <div class="group relative backdrop-blur-xl bg-white/40 border border-white/50 rounded-xl shadow-[0_4px_16px_0_rgba(31,38,135,0.1)] overflow-hidden hover:shadow-[0_4px_24px_0_rgba(31,38,135,0.15)] transition-all duration-500 p-6 flex flex-col items-center text-center">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/60 to-transparent"></div>
        <div class="w-12 h-12 rounded-full bg-white/50 flex items-center justify-center mb-3 group-hover:bg-white/70 transition-all duration-300">
          <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
          </svg>
        </div>
        <span class="text-sm font-medium text-gray-700 uppercase tracking-wider">HTML & CSS</span>
      </div>

      <!-- Database Management -->
      <div class="group relative backdrop-blur-xl bg-white/40 border border-white/50 rounded-xl shadow-[0_4px_16px_0_rgba(31,38,135,0.1)] overflow-hidden hover:shadow-[0_4px_24px_0_rgba(31,38,135,0.15)] transition-all duration-500 p-6 flex flex-col items-center text-center">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/60 to-transparent"></div>
        <div class="w-12 h-12 rounded-full bg-white/50 flex items-center justify-center mb-3 group-hover:bg-white/70 transition-all duration-300">
          <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
          </svg>
        </div>
        <span class="text-sm font-medium text-gray-700 uppercase tracking-wider">Database Management</span>
      </div>

    </div>
  </div>
</main>

  </div>
</div>

    </div>

</main>

<footer class="relative backdrop-blur-xl bg-[#f3f4f6] border-t border-white/50">
    <div class="max-w-7xl mx-auto px-6 py-12">
        <!-- Social Media Icons -->
        <div class="flex justify-center space-x-4 mb-6">
            <a href="https://linkedin.com/in/syazarouscania" target="_blank" rel="noopener noreferrer"
               class="p-3 rounded-full bg-white/50 hover:bg-white text-gray-600 hover:text-gray-900 transition-all duration-300 hover:shadow-md">
                <img src="https://cdn-icons-png.flaticon.com/512/174/174857.png" width="20" alt="LinkedIn" />
            </a>

            <a href="https://instagram.com/rousverse" target="_blank" rel="noopener noreferrer"
               class="p-3 rounded-full bg-white/50 hover:bg-white text-gray-600 hover:text-gray-900 transition-all duration-300 hover:shadow-md">
                <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" width="20" alt="Instagram" />
            </a>

            <a href="https://wa.me/6281378763398" target="_blank" rel="noopener noreferrer"
               class="p-3 rounded-full bg-white/50 hover:bg-white text-gray-600 hover:text-gray-900 transition-all duration-300 hover:shadow-md">
                <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" width="20" alt="WhatsApp" />
            </a>

            <a href="mailto:syaza.rouscania1@gmail.com" target="_blank" rel="noopener noreferrer"
               class="p-3 rounded-full bg-white/50 hover:bg-white text-gray-600 hover:text-gray-900 transition-all duration-300 hover:shadow-md">
                <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png" width="20" alt="Gmail" />
            </a>
        </div>

        <!-- Copyright -->
        <div class="text-center">
            <p class="font-garamond text-sm text-gray-500 tracking-wide">
                &copy; 2026 Syaza Rous Cania. All rights reserved.
            </p>
        </div>
    </div>
</footer>



</body>
</html>

