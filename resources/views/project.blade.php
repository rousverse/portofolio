<!DOCTYPE html>
<html lang="en" class="h-full bg-gradient-to-br from-slate-100 via-gray-100 to-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Projects</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..700&family=EB+Garamond:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

    <style>
        .font-cinzel { font-family: 'Cinzel', serif; }
        .font-garamond { font-family: 'EB Garamond', serif; }
    </style>
</head>

<body class="h-full text-gray-800" x-data="projectData()">

    <x-nav-bar></x-nav-bar>

    <!-- ================= PROJECTS ================= -->
    <main class="py-28 px-6 sm:px-10 bg-white lg:px-8">
        <div class="max-w-6xl mx-auto">

            <!-- Section Title -->
            <div class="text-center mb-16">
                <h1 class="font-cinzel text-4xl md:text-5xl font-bold tracking-[0.15em] text-gray-900 mb-4 drop-shadow-sm">
                    Project Saya
                </h1>
                <div class="h-px w-20 bg-gradient-to-r from-transparent via-gray-400 to-transparent mx-auto"></div>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                <!-- ================= E-POSYANDU ================= -->
                <div class="group relative backdrop-blur-xl bg-gradient-to-br from-white/80 to-white/40 border border-gray-200/60 rounded-3xl
                            shadow-[0_8px_32px_0_rgba(31,38,135,0.12)]
                            hover:shadow-[0_20px_50px_0_rgba(31,38,135,0.2)]
                            hover:border-gray-300/60 hover:-translate-y-2
                            transition-all duration-500 overflow-hidden">

                    <!-- Image -->
                    <div class="relative aspect-video overflow-hidden">
                        <img src="/img/py2.png"
                             alt="E-Posyandu"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100
                                    transition-all duration-500 flex items-end justify-center pb-8">
                            <button
                                @click="openGallery(
                                    'E-Posyandu',
                                    ['/img/py1.png','/img/py2.png','/img/py3.png','/img/py4.png','/img/py5.png','/img/py6.png','/img/py7.png']
                                )"
                                class="bg-white/95 backdrop-blur-sm text-gray-900 px-8 py-3 rounded-full text-sm font-semibold tracking-widest uppercase
                                       hover:bg-white hover:shadow-lg hover:scale-105 transition-all duration-300">
                                View Gallery
                            </button>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-8 md:p-10">
                        <h3 class="font-cinzel text-xl md:text-2xl font-bold tracking-wide text-gray-900 mb-4">
                            E-Posyandu
                        </h3>

                        <p class="font-garamond text-gray-700 text-[17px] leading-relaxed mb-8 font-medium">
                            Digitalisasi pengelolaan data Posyandu untuk membantu kader memantau
                            kesehatan anak.
                        </p>

                        <div class="flex flex-wrap gap-3">
                            <span class="text-sm px-5 py-2 rounded-full bg-gradient-to-r from-indigo-50 to-purple-50 text-gray-800 border border-indigo-100 hover:from-indigo-100 hover:to-purple-100 hover:shadow-md transition-all duration-300 font-semibold">PHP</span>
                            <span class="text-sm px-5 py-2 rounded-full bg-gradient-to-r from-emerald-50 to-teal-50 text-gray-800 border border-emerald-100 hover:from-emerald-100 hover:to-teal-100 hover:shadow-md transition-all duration-300 font-semibold">MySQL</span>
                            <span class="text-sm px-5 py-2 rounded-full bg-gradient-to-r from-amber-50 to-orange-50 text-gray-800 border border-amber-100 hover:from-amber-100 hover:to-orange-100 hover:shadow-md transition-all duration-300 font-semibold">XAMPP</span>
                            <span class="text-sm px-5 py-2 rounded-full bg-gradient-to-r from-blue-50 to-cyan-50 text-gray-800 border border-blue-100 hover:from-blue-100 hover:to-cyan-100 hover:shadow-md transition-all duration-300 font-semibold">VS Code</span>
                        </div>
                    </div>
                </div>

                <!-- ================= ROBUX ================= -->
                <div class="group relative backdrop-blur-xl bg-gradient-to-br from-white/80 to-white/40 border border-gray-200/60 rounded-3xl
                            shadow-[0_8px_32px_0_rgba(31,38,135,0.12)]
                            hover:shadow-[0_20px_50px_0_rgba(31,38,135,0.2)]
                            hover:border-gray-300/60 hover:-translate-y-2
                            transition-all duration-500 overflow-hidden">

                    <!-- Image -->
                    <div class="relative aspect-video overflow-hidden">
                        <img src="/img/rbx1.png"
                             alt="Web Topup Robux"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                        <span class="absolute top-4 right-4 text-sm px-4 py-2 rounded-full bg-gradient-to-r from-amber-100 to-orange-100 text-amber-800 tracking-wide font-semibold border border-amber-200">
                            UI IN PROGRESS
                        </span>

                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100
                                    transition-all duration-500 flex items-end justify-center pb-8">
                            <button
                                @click="openGallery(
                                    'Web Topup Robux',
                                    ['/img/rbx1.png','/img/rbx2.png','/img/rbx3.png']
                                )"
                                class="bg-white/95 backdrop-blur-sm text-gray-900 px-8 py-3 rounded-full text-sm font-semibold tracking-widest uppercase
                                       hover:bg-white hover:shadow-lg hover:scale-105 transition-all duration-300">
                                View Gallery
                            </button>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-8 md:p-10">
                        <h3 class="font-cinzel text-xl font-bold text-gray-900 mb-4">
                            Web Topup Robux
                        </h3>

                        <p class="font-garamond text-gray-700 text-[17px] leading-relaxed mb-8 font-medium">
                            Platform top-up game.
                        </p>

                        <div class="flex flex-wrap gap-3">
                            <span class="text-sm px-5 py-2 rounded-full bg-gradient-to-r from-red-50 to-pink-50 text-gray-800 border border-red-100 hover:from-red-100 hover:to-pink-100 hover:shadow-md transition-all duration-300 font-semibold">Laravel 12</span>
                            <span class="text-sm px-5 py-2 rounded-full bg-gradient-to-r from-cyan-50 to-sky-50 text-gray-800 border border-cyan-100 hover:from-cyan-100 hover:to-sky-100 hover:shadow-md transition-all duration-300 font-semibold">Tailwind</span>
                            <span class="text-sm px-5 py-2 rounded-full bg-gradient-to-r from-green-50 to-emerald-50 text-gray-800 border border-green-100 hover:from-green-100 hover:to-emerald-100 hover:shadow-md transition-all duration-300 font-semibold">Blade</span>
                            <span class="text-sm px-5 py-2 rounded-full bg-gradient-to-r from-blue-50 to-indigo-50 text-gray-800 border border-blue-100 hover:from-blue-100 hover:to-indigo-100 hover:shadow-md transition-all duration-300 font-semibold">MySQL</span>
                            <span class="text-sm px-5 py-2 rounded-full bg-gradient-to-r from-emerald-50 to-teal-50 text-gray-800 border border-emerald-100 hover:from-emerald-100 hover:to-teal-100 hover:shadow-md transition-all duration-300 font-semibold">Laragon</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- ================= MODAL ================= -->
    <div x-show="modalOpen"
         x-transition.opacity.duration.300ms
         class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-black/80 backdrop-blur-sm"
         style="display:none">

        <div @click="closeGallery()" class="absolute inset-0"></div>

        <div @click.stop
             class="relative bg-white rounded-3xl max-w-5xl w-full max-h-[90vh]
                    shadow-2xl overflow-hidden">

            <button @click="closeGallery()"
                    class="absolute top-6 right-6 w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200
                           flex items-center justify-center text-gray-600 hover:text-gray-900 transition">
                ✕
            </button>

            <div class="p-10 overflow-y-auto max-h-[90vh]">
                <h2 class="font-cinzel text-3xl tracking-wide mb-10 text-gray-900 font-bold" x-text="modalTitle"></h2>

                <div class="space-y-6">
                    <template x-for="(img, i) in modalImages" :key="i">
                        <img :src="img" class="w-full rounded-xl shadow-sm border border-gray-100">
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= SCRIPT ================= -->
    <script>
        function projectData() {
            return {
                modalOpen: false,
                modalTitle: '',
                modalImages: [],

                openGallery(title, images) {
                    this.modalTitle = title
                    this.modalImages = images
                    this.modalOpen = true
                    document.body.style.overflow = 'hidden'
                },

                closeGallery() {
                    this.modalOpen = false
                    this.modalTitle = ''
                    this.modalImages = []
                    document.body.style.overflow = ''
                }
            }
        }
    </script>

<footer class="relative bg-gradient-to-r from-slate-900 via-gray-900 to-zinc-900 text-white border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6 py-12">
        <!-- Social Media Icons -->
        <div class="flex justify-center space-x-4 mb-8">
            <a href="https://linkedin.com/in/syazarouscania" target="_blank" rel="noopener noreferrer"
               class="p-4 rounded-full bg-white/10 hover:bg-white/20 text-white hover:text-blue-300 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/20 hover:-translate-y-1">
                <img src="https://cdn-icons-png.flaticon.com/512/174/174857.png" width="20" alt="LinkedIn" />
            </a>

            <a href="https://instagram.com/rousverse" target="_blank" rel="noopener noreferrer"
               class="p-4 rounded-full bg-white/10 hover:bg-white/20 text-white hover:text-pink-300 transition-all duration-300 hover:shadow-lg hover:shadow-pink-500/20 hover:-translate-y-1">
                <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" width="20" alt="Instagram" />
            </a>

            <a href="https://wa.me/6281378763398" target="_blank" rel="noopener noreferrer"
               class="p-4 rounded-full bg-white/10 hover:bg-white/20 text-white hover:text-green-300 transition-all duration-300 hover:shadow-lg hover:shadow-green-500/20 hover:-translate-y-1">
                <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" width="20" alt="WhatsApp" />
            </a>

            <a href="mailto:syaza.rouscania1@gmail.com" target="_blank" rel="noopener noreferrer"
               class="p-4 rounded-full bg-white/10 hover:bg-white/20 text-white hover:text-red-300 transition-all duration-300 hover:shadow-lg hover:shadow-red-500/20 hover:-translate-y-1">
                <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png" width="20" alt="Gmail" />
            </a>
        </div>

        <!-- Copyright -->
        <div class="text-center">
            <p class="font-garamond text-sm text-gray-500 tracking-wide font-semibold">
                &copy; 2026 Syaza Rous Cania. All rights reserved.
            </p>
        </div>
    </div>
</footer>

</body>
</html>

