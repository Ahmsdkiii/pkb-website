@extends('layouts.app')

@section('title', 'PKB Garut - Partai Kebangkitan Bangsa')

@section('content')

    <section class="relative w-full overflow-hidden" style="height: 100svh; min-height: 600px;">

        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('assets/image/background1.jpeg') }}'); filter: grayscale(100%);"></div>

        <div class="relative z-10 flex flex-col h-full">

            <div class="flex-1 flex items-center">
                <div class="max-w-7xl mx-auto w-full px-6 lg:px-8 pt-20">
                    <div class="max-w-lg" data-aos="fade-up" data-aos-duration="800">
                        <h1
                            class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-white leading-[1.2] tracking-tight drop-shadow-lg">
                            Menyatukan <span class="text-[#D0FF00]">Gagasan,</span><br>
                            Memastikan Setiap Langkah<br>
                            Membawa <span class="text-[#D0FF00]">Kemaslahatan</span>
                        </h1>
                        <p class="mt-4 text-white/80 text-sm leading-relaxed max-w-xs sm:max-w-sm drop-shadow"
                            data-aos="fade-up" data-aos-delay="120">
                            Transformasi visi menjadi aksi nyata. Mengawali setiap amanah dengan integritas
                            demi mewujudkan Garut yang lebih maju, adil, dan bermartabat.
                        </p>
                    </div>
                </div>
            </div>


            <div class="w-full max-w-7xl mx-auto px-6 lg:px-8 pb-16 lg:pb-20">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 lg:gap-4">

                    @foreach ([
            [
                'title' => 'Sejarah',
                'body' => 'Berdirinya partai politik yang bersifat kejuangan, kebangsaan, terbuka dan demokratis yang diberi nama Partai Kebangkitan Bangsa (PKB).',
                'delay' => 0,
            ],
            [
                'title' => 'Visi Misi',
                'body' => 'Mewujudkan cita-cita kemerdekaan Republik Indonesia sebagaimana dituangkan dalam Pembukaan Undang-Undang Dasar 1945.',
                'delay' => 80,
            ],
            [
                'title' => 'Nilai & Ideologi',
                'body' => 'Menjadikan Aswaja sebagai Kompas Perjuangan. PKB lahir dari rahim perjuangan para ulama dengan nilai-nilai Ahlussunnah wal Jamaah (Aswaja).',
                'delay' => 160,
            ],
        ] as $card)
                        <a href="#" class="group block" data-aos="fade-up" data-aos-duration="800"
                            data-aos-delay="{{ $card['delay'] }}">

                            <div
                                class="relative h-52 p-6 rounded-2xl overflow-hidden
                        bg-white/10 backdrop-blur-xl
                        border border-white/15
                        shadow-[inset_0_1px_0_rgba(255,255,255,0.12),0_4px_24px_rgba(0,0,0,0.3)]
                        transition-transform duration-300 ease-out
                        group-hover:-translate-y-1">

                                <div
                                    class="absolute inset-x-0 top-0 h-px bg-linear-to-r from-transparent via-white/25 to-transparent">
                                </div>
                                <div
                                    class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#D0FF00]
                            flex items-center justify-center
                            transition-colors duration-200 group-hover:bg-[#bfef00]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-black -rotate-45"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14M12 5l7 7-7 7" />
                                    </svg>
                                </div>
                                <h3 class="text-[1.6rem] font-extrabold text-white tracking-tight leading-tight mb-3 pr-10">
                                    {{ $card['title'] }}
                                </h3>
                                <p class="text-white/65 text-sm leading-relaxed">
                                    {{ $card['body'] }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

        </div>
    </section>


    <section class="relative w-full overflow-hidden" style="min-height: 100svh;">

        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('assets/image/background2.jpg') }}'); filter: grayscale(100%);"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-24 lg:py-32 flex items-center"
            style="min-height: 100svh;">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center w-full">

                <div data-aos="fade-right" data-aos-duration="800">
                    <p class="text-[#D0FF00] text-xs font-bold tracking-widest uppercase mb-5 drop-shadow">
                        Saat ini PKB Garut Memiliki
                    </p>
                    <h2
                        class="text-4xl lg:text-5xl font-extrabold text-white leading-[1.15] tracking-tight mb-6 drop-shadow-lg">
                        <span class="text-[#D0FF00]">Kekuatan</span> Infrastruktur,<br>
                        Bergerak <span class="font-extrabold">Bersama</span><br>
                        Rakyat
                    </h2>
                    <p class="text-white/75 text-sm leading-relaxed max-w-sm drop-shadow">
                        Dengan sebaran di 42 Kecamatan dan 446 Desa serta Kelurahan, kami hadir sebagai
                        rumah aspirasi yang dikawal langsung oleh 10+ Anggota Legislatif serta ribuan kader
                        militan yang siap bergerak untuk kemajuan Garut.
                    </p>
                </div>

                <div class="flex flex-col gap-8" data-aos="fade-left" data-aos-duration="800" data-aos-delay="100">

                    <div class="grid grid-cols-3 gap-6">
                        @foreach ([['num' => '10', 'label' => 'Legislator PKB Garut', 'delay' => 0], ['num' => '1500', 'label' => 'Kader Loyalis', 'delay' => 80], ['num' => '250', 'label' => 'Kader Penggerak', 'delay' => 160]] as $stat)
                            <div data-aos="fade-up" data-aos-delay="{{ $stat['delay'] }}">
                                <p class="text-white font-extrabold text-3xl lg:text-4xl leading-none drop-shadow">
                                    {{ $stat['num'] }}<span class="text-[#D0FF00]">+</span>
                                </p>
                                <p class="text-white/50 text-xs font-semibold tracking-widest uppercase mt-2 leading-snug">
                                    {{ $stat['label'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="h-45 bg-white/10 backdrop-blur-2xl border border-white/20 rounded-[28px] p-6 hover:bg-white/15 hover:border-white/30 transition-all duration-300"
                        data-aos="fade-up" data-aos-delay="200">

                        <div class="flex flex-col sm:flex-row sm:items-center gap-5 h-full">

                            <div class="shrink-0">
                                <p class="text-white font-extrabold text-5xl leading-none">
                                    442+
                                </p>
                                <p class="text-white/60 text-sm font-medium mt-2">
                                    Desa/Kelurahan
                                </p>
                            </div>

                            <div class="w-px bg-white/20 hidden sm:block self-stretch"></div>

                            <div class="flex-1">
                                <span
                                    class="inline-block bg-[#D0FF00] text-black text-xs font-bold px-3 py-1 rounded-full mb-3">
                                    Jaringan Kepengurusan DPAC & DPRT
                                </span>

                                <p class="text-white/70 text-sm leading-relaxed">
                                    42 Kecamatan yang tersebar di 442 Desa/Kelurahan Se Kabupaten Garut
                                </p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <section class="relative w-full bg-[#F7F7F5] py-24 lg:py-32 overflow-hidden">

        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between mb-16 gap-6">
                <div data-aos="fade-up" data-aos-duration="800">
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 leading-[1.2] tracking-tight">
                        Meet <span class="font-extralight">our</span> Representative<br>
                        Anggota DPR RI & DPRD<br>
                        Fraksi PKB
                    </h2>
                </div>
                <div data-aos="fade-up" data-aos-delay="80">
                    <a href="#"
                        class="uppercase inline-flex items-center gap-2 bg-[#D0FF00] text-black text-xs font-bold px-4 py-2 rounded-full hover:bg-[#bfef00] transition-colors duration-200">
                        Read More
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                        </svg>
                    </a>
                </div>
            </div>

            @php
                $row1 = [
                    ['name' => 'HJ. Imas Aan Ubudiah', 'role' => 'Anggota DPRD RI', 'image' => 'imas-aan-ubudiah.png'],
                    ['name' => 'H. Oleh Soleh', 'role' => 'Anggota DPRD RI', 'image' => 'h-oleh-soleh.png'],
                    ['name' => 'H. Aceng Malki', 'role' => 'Anggota DPRD Provinsi', 'image' => 'h-aceng-malki.png'],
                    ['name' => 'H. Subhan Fahmi', 'role' => 'Wakil Ketua DPRD', 'image' => 'h-subhan-fahmi.png'],
                ];
                $row2 = [
                    ['name' => 'Aji Kurnia', 'role' => 'Anggota DPRD', 'image' => 'aji-kurnia.png'],
                    ['name' => 'Luqi Saadilah Farindani', 'role' => 'Anggota DPRD', 'image' => 'luqi-farindani.png'],
                    ['name' => 'H. Iden Sambas', 'role' => 'Anggota DPRD', 'image' => 'h-iden-sambas.png'],
                ];
                $row3 = [
                    ['name' => 'H.R. Mochamad Romli', 'role' => 'Anggota DPRD', 'image' => 'h-r-mochamad-romli.png'],
                    ['name' => 'Dindin Mauludin', 'role' => 'Anggota DPRD', 'image' => 'dindin-mauludin.png'],
                    ['name' => 'Ihat Solihat', 'role' => 'Anggota DPRD', 'image' => 'ihat-solihat.png'],
                    ['name' => 'Asep Sake', 'role' => 'Anggota DPRD', 'image' => 'asep-sake.png'],
                ];
            @endphp

            <div class="flex flex-col gap-10">

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                    @foreach ($row1 as $i => $person)
                        <div class="group flex flex-col items-center text-center" data-aos="fade-up"
                            data-aos-delay="{{ $i * 80 }}">
                            <div class="relative w-full aspect-3/4 mb-3 overflow-hidden rounded-xl sm:rounded-2xl">
                                <img src="{{ asset('assets/image/' . $person['image']) }}" alt="{{ $person['name'] }}"
                                    class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <p class="text-gray-900 font-bold text-xs sm:text-sm leading-tight mb-1 uppercase">
                                {{ $person['name'] }}</p>
                            <p class="text-[9px] sm:text-[10px] font-bold tracking-widest uppercase">
                                {{ $person['role'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-3 gap-4 sm:gap-6 lg:gap-8 max-w-3xl mx-auto w-full">
                    @foreach ($row2 as $i => $person)
                        <div class="group flex flex-col items-center text-center" data-aos="fade-up"
                            data-aos-delay="{{ $i * 80 }}">
                            <div class="relative w-full aspect-3/4 mb-3 overflow-hidden rounded-xl sm:rounded-2xl">
                                <img src="{{ asset('assets/image/' . $person['image']) }}" alt="{{ $person['name'] }}"
                                    class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <p class="text-gray-900 font-bold text-xs sm:text-sm leading-tight mb-1 uppercase">
                                {{ $person['name'] }}</p>
                            <p class="text-[9px] sm:text-[10px] font-bold tracking-widest uppercase">
                                {{ $person['role'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                    @foreach ($row3 as $i => $person)
                        <div class="group flex flex-col items-center text-center" data-aos="fade-up"
                            data-aos-delay="{{ $i * 80 }}">
                            <div class="relative w-full aspect-3/4 mb-3 overflow-hidden rounded-xl sm:rounded-2xl">
                                <img src="{{ asset('assets/image/' . $person['image']) }}" alt="{{ $person['name'] }}"
                                    class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <p class="text-gray-900 font-bold text-xs sm:text-sm leading-tight mb-1 uppercase">
                                {{ $person['name'] }}</p>
                            <p class="text-[9px] sm:text-[10px] font-bold tracking-widest uppercase">
                                {{ $person['role'] }}</p>
                        </div>
                    @endforeach
                </div>

            </div>

            <div class="mt-20 pt-10 border-gray-200 text-center" data-aos="fade-up">
                <p class="text-gray-900 text-2xl lg:text-4xl font-extrabold tracking-tight">
                    Transformasi<span class="font-extralight"> Struktur, Sinergi</span> Pemberdayaan</span><br>
                    <span class="font-extralight"> dan Konsolidasi</span> Gagasan
                </p>
            </div>

        </div>
    </section>


    <section class="relative w-full bg-white py-24 lg:py-32 overflow-hidden">

        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="text-center mb-14" data-aos="fade-up" data-aos-duration="800">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 tracking-tight">
                    BERITA TERKINI
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-10">
                @for ($i = 0; $i < 9; $i++)
                    <a href="#" class="group flex flex-col" data-aos="fade-up"
                        data-aos-delay="{{ ($i % 3) * 80 }}">

                        <div class="relative w-full aspect-16/10 overflow-hidden rounded-2xl mb-4 bg-gray-100">
                            <img src="{{ asset('assets/image/beritaa.png') }}" alt="Berita"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <span
                                class="absolute bottom-3 left-3 bg-[#D0FF00] text-black text-[10px] font-extrabold tracking-widest uppercase px-3 py-1 rounded-full">
                                Parlemen
                            </span>
                        </div>

                        <p
                            class="text-gray-900 font-bold text-sm leading-snug text-center group-hover:text-[#00703C] transition-colors duration-200">
                            Impor LPG Tembus 80%, Imas Aan Ubudiyah: Pemerintah Harus Pastikan Pasokan Aman
                        </p>

                    </a>
                @endfor
            </div>

            <div class="mt-14 flex justify-center" data-aos="fade-up">
                <a href="#"
                    class="inline-flex items-center gap-2 border border-gray-900 text-gray-900 text-xs font-bold px-6 py-3 rounded-full hover:bg-gray-900 hover:text-white transition-all duration-200">
                    Lihat Semua Berita
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                    </svg>
                </a>
            </div>

        </div>
    </section>

@endsection
