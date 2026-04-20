<nav
    x-data="{ mobileOpen: false, searchOpen: false, profilOpen: false, arahOpen: false, mobileProfil: false, mobileArah: false }"
    @click.away="profilOpen = false; arahOpen = false"
    class="absolute top-0 left-0 right-0 z-50 px-4 pt-3"
>
    <div class="max-w-7xl mx-auto">

        <div class="flex items-center justify-between bg-white/5 backdrop-blur-xl rounded-full px-3 py-2 border border-white/10">

            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 pl-1">
                <div class="w-10 h-10 rounded-full overflow-hidden shrink-0">
                    <img src="{{ asset('assets/image/logo.png') }}" alt="PKB Garut" class="w-full h-full object-cover">
                </div>
                <span class="text-white font-bold text-base tracking-widest uppercase">PKB GARUT</span>
            </a>

            <div class="hidden lg:flex items-center">
                <a href="#" class="text-[#D0FF00] font-semibold text-sm px-4 py-1.5 rounded-full bg-white/10">Home</a>

                <div class="relative" x-data>
                    <button
                        @click="profilOpen = !profilOpen; arahOpen = false"
                        class="flex items-center gap-1 text-white/70 hover:text-white font-medium text-sm px-4 py-1.5 rounded-full hover:bg-white/8 transition-all duration-200"
                    >
                        Profil
                        <svg class="w-3 h-3 transition-transform duration-200" :class="profilOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div
                        x-show="profilOpen"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute top-full left-0 mt-2 w-48 bg-[#D0FF00]/15 backdrop-blur-2xl border border-[#D0FF00]/30 rounded-2xl py-2 shadow-xl"
                        style="display:none;"
                    >
                        <a href="#" class="block px-4 py-2.5 text-sm text-white font-medium hover:text-[#D0FF00] hover:bg-[#D0FF00]/10 transition-all duration-150">Sejarah</a>
                        <a href="#" class="block px-4 py-2.5 text-sm text-white font-medium hover:text-[#D0FF00] hover:bg-[#D0FF00]/10 transition-all duration-150">Visi Misi</a>
                        <a href="#" class="block px-4 py-2.5 text-sm text-white font-medium hover:text-[#D0FF00] hover:bg-[#D0FF00]/10 transition-all duration-150">Profil Pengurus</a>
                    </div>
                </div>

                <div class="relative" x-data>
                    <button
                        @click="arahOpen = !arahOpen; profilOpen = false"
                        class="flex items-center gap-1 text-white/70 hover:text-white font-medium text-sm px-4 py-1.5 rounded-full hover:bg-white/8 transition-all duration-200"
                    >
                        Arah Baru
                        <svg class="w-3 h-3 transition-transform duration-200" :class="arahOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div
                        x-show="arahOpen"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute top-full left-0 mt-2 w-52 bg-[#D0FF00]/15 backdrop-blur-2xl border border-[#D0FF00]/30 rounded-2xl py-2 shadow-xl"
                        style="display:none;"
                    >
                        <a href="#" class="block px-4 py-2.5 text-sm text-white font-medium hover:text-[#D0FF00] hover:bg-[#D0FF00]/10 transition-all duration-150">Manifesto Kebangkitan</a>
                        <a href="#" class="block px-4 py-2.5 text-sm text-white font-medium hover:text-[#D0FF00] hover:bg-[#D0FF00]/10 transition-all duration-150">Pilar Perjuangan</a>
                        <a href="#" class="block px-4 py-2.5 text-sm text-white font-medium hover:text-[#D0FF00] hover:bg-[#D0FF00]/10 transition-all duration-150">Program Unggulan</a>
                    </div>
                </div>

                <a href="#" class="text-white/70 hover:text-white font-medium text-sm px-4 py-1.5 rounded-full hover:bg-white/8 transition-all duration-200">Fraksi</a>
                <a href="#" class="text-white/70 hover:text-white font-medium text-sm px-4 py-1.5 rounded-full hover:bg-white/8 transition-all duration-200">Berita</a>
            </div>

            <div class="hidden lg:flex items-center gap-1.5 pr-1">
                <a href="#" class="bg-[#D0FF00] hover:bg-[#c2f000] text-black text-sm font-bold px-5 py-1.5 rounded-full transition-all duration-200">
                    Download
                </a>
                <a href="#" class="bg-white hover:bg-white/90 text-black text-sm font-semibold px-5 py-1.5 rounded-full transition-all duration-200">
                    Layanan
                </a>
                <button class="w-8 h-8 flex items-center justify-center rounded-full text-white/50 hover:text-white hover:bg-white/10 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>
                <div class="flex items-center">
                    <div
                        x-show="searchOpen"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 w-0"
                        x-transition:enter-end="opacity-100 w-32"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 w-32"
                        x-transition:leave-end="opacity-0 w-0"
                        class="overflow-hidden"
                        style="display:none;"
                    >
                        <input
                            type="text"
                            placeholder="Cari..."
                            class="bg-[#D0FF00]/15 border border-[#D0FF00]/40 text-white placeholder:text-white/40 text-xs rounded-full px-3 py-1.5 outline-none focus:border-[#D0FF00] w-32"
                            x-ref="searchInput"
                            @keydown.escape="searchOpen = false"
                        >
                    </div>
                    <button
                        @click="searchOpen = !searchOpen; $nextTick(() => searchOpen && $refs.searchInput && $refs.searchInput.focus())"
                        class="w-8 h-8 flex items-center justify-center rounded-full text-white/50 hover:text-white hover:bg-white/10 transition-all duration-200"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex lg:hidden items-center gap-1">
                <button
                    @click="searchOpen = !searchOpen"
                    class="w-8 h-8 flex items-center justify-center rounded-full text-white/60 hover:text-white hover:bg-white/10 transition"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                    </svg>
                </button>
                <button
                    @click="mobileOpen = !mobileOpen"
                    class="w-9 h-9 flex flex-col items-center justify-center gap-1.5 rounded-full hover:bg-white/10 transition"
                >
                    <span class="w-5 h-0.5 bg-white rounded transition-all duration-300" :class="mobileOpen ? 'rotate-45 translate-y-2' : ''"></span>
                    <span class="w-5 h-0.5 bg-white rounded transition-all duration-300" :class="mobileOpen ? 'opacity-0' : ''"></span>
                    <span class="w-5 h-0.5 bg-white rounded transition-all duration-300" :class="mobileOpen ? '-rotate-45 -translate-y-2' : ''"></span>
                </button>
            </div>
        </div>

        <div
            x-show="searchOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="lg:hidden mt-2 px-1"
            style="display:none;"
        >
            <input
                type="text"
                placeholder="Cari sesuatu..."
                class="w-full bg-[#D0FF00]/10 border border-[#D0FF00]/30 text-white placeholder:text-white/40 text-sm rounded-full px-4 py-2 outline-none focus:border-[#D0FF00]"
            >
        </div>

        <div
            x-show="mobileOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="mt-2 bg-black/75 backdrop-blur-xl rounded-2xl border border-white/10 p-4"
            style="display:none;"
        >
            <div class="flex flex-col gap-1">
                <a href="#" class="text-[#D0FF00] font-semibold text-sm px-4 py-2.5 rounded-xl bg-white/10">Home</a>

                <div>
                    <button
                        @click="mobileProfil = !mobileProfil"
                        class="w-full flex items-center justify-between text-white/75 text-sm px-4 py-2.5 rounded-xl hover:bg-white/10 transition font-medium"
                    >
                        Profil
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="mobileProfil ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="mobileProfil" class="ml-4 mt-1 flex flex-col gap-0.5" style="display:none;">
                        <a href="#" class="text-white/60 text-sm px-4 py-2 rounded-xl hover:bg-white/8 hover:text-white transition">Sejarah</a>
                        <a href="#" class="text-white/60 text-sm px-4 py-2 rounded-xl hover:bg-white/8 hover:text-white transition">Visi Misi</a>
                        <a href="#" class="text-white/60 text-sm px-4 py-2 rounded-xl hover:bg-white/8 hover:text-white transition">Profil Pengurus</a>
                    </div>
                </div>

                <div>
                    <button
                        @click="mobileArah = !mobileArah"
                        class="w-full flex items-center justify-between text-white/75 text-sm px-4 py-2.5 rounded-xl hover:bg-white/10 transition font-medium"
                    >
                        Arah Baru
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="mobileArah ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="mobileArah" class="ml-4 mt-1 flex flex-col gap-0.5" style="display:none;">
                        <a href="#" class="text-white/60 text-sm px-4 py-2 rounded-xl hover:bg-white/8 hover:text-white transition">Manifesto Kebangkitan</a>
                        <a href="#" class="text-white/60 text-sm px-4 py-2 rounded-xl hover:bg-white/8 hover:text-white transition">Pilar Perjuangan</a>
                        <a href="#" class="text-white/60 text-sm px-4 py-2 rounded-xl hover:bg-white/8 hover:text-white transition">Program Unggulan</a>
                    </div>
                </div>

                <a href="#" class="text-white/75 text-sm px-4 py-2.5 rounded-xl hover:bg-white/10 transition font-medium">Fraksi</a>
                <a href="#" class="text-white/75 text-sm px-4 py-2.5 rounded-xl hover:bg-white/10 transition font-medium">Berita</a>

                <div class="flex gap-2 mt-3 pt-3 border-t border-white/10">
                    <a href="#" class="flex-1 text-center bg-[#D0FF00] text-black text-sm font-bold px-4 py-2 rounded-full">Download</a>
                    <a href="#" class="flex-1 text-center bg-white text-black text-sm font-semibold px-4 py-2 rounded-full">Layanan</a>
                </div>
            </div>
        </div>

    </div>
</nav>
