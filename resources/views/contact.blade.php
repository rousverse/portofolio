<!DOCTYPE html>
<html lang="en" class="h-full bg-[#e2dfe2]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contact - Portofolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>
<body class="h-full">
    <x-nav-bar></x-nav-bar>

    <main class="min-h-screen flex items-center justify-center px-6 py-24">
        <div class="w-full max-w-4xl">
            <!-- Section Title -->
            <div class="text-center mb-16">
                <h1 class="font-cinzel text-4xl md:text-5xl font-normal tracking-[0.15em] text-gray-900 mb-4">
                    Mari Terhubung
                </h1>
            </div>

            <!-- Glass Card Container -->
            <div class="relative backdrop-blur-xl bg-white/30 border border-white/40 rounded-2xl shadow-[0_8px_32px_0_rgba(31,38,135,0.12)] overflow-hidden">
                <!-- Glossy highlight -->
                <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/70 to-transparent"></div>

                <div class="p-8 md:p-12">
                    <div class="grid md:grid-cols-2 gap-12">
                        <!-- Contact Info -->
                        <div class="space-y-8">
                            <div class="space-y-6">
                                <!-- Email -->
                                <a href="mailto:syaza.rouscania1@gmail.com" class="group flex items-center gap-4 p-4 rounded-xl hover:bg-white/20 transition-all duration-300">
                                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-white/40 group-hover:bg-white/60 transition-all duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 uppercase tracking-wider">Email</p>
                                        <p class="text-gray-800 font-medium">syaza.rouscania1@gmail.com</p>
                                    </div>
                                </a>

                                <!-- Instagram -->
                                <a href="https://instagram.com/rousverse" target="_blank" class="group flex items-center gap-4 p-4 rounded-xl hover:bg-white/20 transition-all duration-300">
                                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-white/40 group-hover:bg-white/60 transition-all duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 uppercase tracking-wider">Instagram</p>
                                        <p class="text-gray-800 font-medium">@rousverse</p>
                                    </div>
                                </a>

                                <!-- WhatsApp -->
                                <a href="https://wa.me/6281378763398" target="_blank" class="group flex items-center gap-4 p-4 rounded-xl hover:bg-white/20 transition-all duration-300">
                                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-white/40 group-hover:bg-white/60 transition-all duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 uppercase tracking-wider">WhatsApp</p>
                                        <p class="text-gray-800 font-medium">+62 813-7876-3398</p>
                                    </div>
                                </a>

                                <!-- LinkedIn -->
                                <a href="https://linkedin.com/in/syazarouscania" target="_blank" class="group flex items-center gap-4 p-4 rounded-xl hover:bg-white/20 transition-all duration-300">
                                    <div class="flex items-center justify-center w-12 h-12 rounded-full bg-white/40 group-hover:bg-white/60 transition-all duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 uppercase tracking-wider">LinkedIn</p>
                                        <p class="text-gray-800 font-medium">Syaza Rous Cania</p>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Contact Form -->
                        <form action="https://api.web3forms.com/submit" method="POST" id="contactForm" class="space-y-6">
                            <input type="hidden" name="access_key" value="114f9fc1-d930-441f-85cf-a62ea9fa2dbd">

                            <div class="space-y-4">
                                <div>
                                    <label for="name" class="block text-sm text-gray-600 uppercase tracking-wider mb-2">Nama</label>
                                    <input type="text" id="name" name="name" required placeholder="Nama"
                                        class="w-full px-4 py-3 rounded-lg bg-white/50 border border-white/40 focus:border-white/80 focus:bg-white/70 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-300 placeholder-gray-400 text-gray-800">
                                </div>

                                <div>
                                    <label for="email" class="block text-sm text-gray-600 uppercase tracking-wider mb-2">Email</label>
                                    <input type="email" id="email" name="email" required placeholder="Email"
                                        class="w-full px-4 py-3 rounded-lg bg-white/50 border border-white/40 focus:border-white/80 focus:bg-white/70 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-300 placeholder-gray-400 text-gray-800">
                                </div>

                                <div>
                                    <label for="message" class="block text-sm text-gray-600 uppercase tracking-wider mb-2">Pesan</label>
                                    <textarea id="message" name="message" required rows="4" placeholder="Tulis pesan"
                                        class="w-full px-4 py-3 rounded-lg bg-white/50 border border-white/40 focus:border-white/80 focus:bg-white/70 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all duration-300 placeholder-gray-400 text-gray-800 resize-none"></textarea>
                                </div>
                            </div>

                            <button type="submit" class="w-full py-3 px-6 rounded-lg bg-gray-800/80 hover:bg-gray-800 text-white font-medium tracking-wider uppercase transition-all duration-300 hover:shadow-lg">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-5 right-5 hidden transform transition-all duration-300 ease-in-out translate-y-10 opacity-0 z-50">
        <div class="bg-green-600 text-white px-6 py-4 rounded-lg shadow-xl flex items-center space-x-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">Pesan terkirim!</span>
        </div>
    </div>

    <script>
        const form = document.getElementById('contactForm');
        const toast = document.getElementById('toast');

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(form);
            const object = Object.fromEntries(formData);
            const json = JSON.stringify(object);

            const btn = form.querySelector('button');
            btn.innerHTML = "Mengirim...";
            btn.disabled = true;

            fetch('https://api.web3forms.com/submit', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: json
            })
            .then(async (response) => {
                if (response.status == 200) {
                    toast.classList.remove('hidden');
                    setTimeout(() => {
                        toast.classList.remove('translate-y-10', 'opacity-0');
                    }, 100);
                    form.reset();
                    setTimeout(() => {
                        toast.classList.add('translate-y-10', 'opacity-0');
                        setTimeout(() => {
                            toast.classList.add('hidden');
                        }, 300);
                    }, 3000);
                } else {
                    alert("Ada masalah. Silakan coba lagi.");
                }
            })
            .catch(error => {
                console.log(error);
                alert("Terjadi kesalahan.");
            })
            .finally(() => {
                btn.innerHTML = "Kirim Pesan";
                btn.disabled = false;
            });
        });
    </script>
</body>
</html>

