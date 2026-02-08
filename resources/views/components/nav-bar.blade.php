<nav class="fixed top-0 left-0 w-full z-50"
     x-data="{
       open: false,
       init() {
         this.open = false
         this.$watch('open', value => {
           document.body.style.overflow = value ? 'hidden' : ''
         })
         window.addEventListener('pageshow', () => { this.open = false })
       },
       close() { this.open = false }
     }"
     @resize.window="if (window.innerWidth >= 768) open = false"
     @click.outside="close()">

  <style>
    [x-cloak] { display: none !important; }
  </style>

  <!-- Wet Glass Navbar -->
  <div class="relative backdrop-blur-xl bg-white/20 border-b border-white/30 shadow-[0_8px_32px_0_rgba(31,38,135,0.15)]">
    <!-- Glossy highlight effect -->
    <div class="absolute inset-x-0 top-0 h-px bg-linear-to-br from-transparent via-white/80 to-transparent"></div>
    <!-- Inner glow effect -->
    <div class="absolute inset-0 bg-linear-to-br from-white/10 to-transparent pointer-events-none"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex h-16 items-center justify-between relative">
        <!-- Brand Logo -->
        <div>
          <span class="text-2xl font-bold text-gray-800 tracking-wider">
            SYAZa.
          </span>
        </div>

        <!-- Hamburger Menu - Mobile -->
        <div class="md:hidden">
          <button @click="open = !open"
                  class="relative p-2 rounded-lg text-gray-800 hover:bg-white/30 transition-all duration-300 focus:outline-none">
            <span class="absolute inset-0 rounded-full bg-linear-to-br from-white/40 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300"></span>
            <!-- Icon hamburger -->
            <svg x-show="!open" class="w-6 h-6 relative" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <!-- Icon close -->
            <svg x-show="open" x-cloak class="w-6 h-6 relative" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>

        <!-- Navigation Links - Desktop -->
        <div class="hidden md:flex absolute left-1/2 transform -translate-x-1/2">
          <div class="flex items-center space-x-2">
            <a href="/home"
               class="group relative px-6 py-2 rounded-full text-sm font-medium transition-all duration-300
                      text-gray-800 hover:text-gray-900 hover:bg-white/30 hover:shadow-[0_4px_14px_0_rgba(255,255,255,0.3)]">
              <span class="absolute inset-0 rounded-full bg-linear-to-br from-white/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
              <span class="relative">Home</span>
            </a>

            <a href="/project"
               class="group relative px-6 py-2 rounded-full text-sm font-medium transition-all duration-300
                      text-gray-800 hover:text-gray-900 hover:bg-white/30 hover:shadow-[0_4px_14px_0_rgba(255,255,255,0.3)]">
              <span class="absolute inset-0 rounded-full bg-linear-to-br from-white/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
              <span class="relative">Project</span>
            </a>

            <a href="/contact"
               class="group relative px-6 py-2 rounded-full text-sm font-medium transition-all duration-300
                      text-gray-800 hover:text-gray-900 hover:bg-white/30 hover:shadow-[0_4px_14px_0_rgba(255,255,255,0.3)]">
              <span class="absolute inset-0 rounded-full bg-linear-to-br from-white/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
              <span class="relative">Contact</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Mobile Menu Dropdown -->
  <div x-show="open" x-cloak
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="opacity-0 -translate-y-2"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-200"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 -translate-y-2"
       class="absolute top-16 left-0 right-0 z-40 md:hidden">

    <div class="backdrop-blur-xl bg-white/20 border-b border-white/30 shadow-[0_8px_32px_0_rgba(31,38,135,0.15)] py-4 px-4 space-y-2">
      <a href="/home" @click="open = false"
         class="block px-4 py-3 rounded-xl text-base font-medium transition-all duration-300
                text-gray-800 hover:text-gray-900 hover:bg-white/30">
        Home
      </a>

      <a href="/project" @click="open = false"
         class="block px-4 py-3 rounded-xl text-base font-medium transition-all duration-300
                text-gray-800 hover:text-gray-900 hover:bg-white/30">
        Project
      </a>

      <a href="/contact" @click="open = false"
         class="block px-4 py-3 rounded-xl text-base font-medium transition-all duration-300
                text-gray-800 hover:text-gray-900 hover:bg-white/30">
        Contact
      </a>
    </div>
  </div>
</nav>
