<!DOCTYPE html>
<html lang="en" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Cabang - Kedai Bunda</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="min-h-full flex flex-col bg-white font-sans antialiased">

    <!-- ========================================== -->
    <!-- NAVIGATION BAR -->
    <!-- ========================================== -->
    <nav class="bg-[#21522b] text-white px-4 md:px-6 py-4 shadow-md fixed top-0 left-0 right-0 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            
            <div class="flex items-center space-x-2 md:space-x-3">
                <img src="{{ asset('build/assets/img/grow.jpg') }}" alt="Logo Kedai Bunda" class="h-10 w-10 object-contain rounded-full sm:rounded-sm">
                <div class="font-serif sm:font-sans">
                    <h1 class="text-xl md:text-2xl font-bold text-[#D8E59B] sm:inline md:block leading-none">Kedai</h1>
                    <h1 class="text-xl md:text-2xl font-bold text-white sm:inline md:block leading-none sm:ml-1 md:ml-0">Bunda</h1>
                </div>
            </div>

            <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-gray-100">
                <a href="/admin/dashboard" class="hover:text-[#D8E59B] transition-colors">Dashboard</a>
                <a href="/admin/tentang" class="hover:text-[#D8E59B] transition-colors">Tentang</a>
                <a href="/admin/menu" class="hover:text-[#D8E59B] transition-colors">Menu</a>
                <a href="/admin/testimoni" class="hover:text-[#D8E59B] transition-colors">Testimoni</a>
                <a href="/admin/cabang" class="text-white font-semibold border-b-2 border-white pb-1">Cabang</a>
            </div>

            <div class="flex items-center space-x-4 md:space-x-6">
                <a href="#" class="hidden md:flex items-center space-x-2 bg-[#2d6e3a] hover:bg-[#368546] border border-emerald-500/30 px-4 py-2 rounded text-xs font-medium transition-all">
                    <span>Kembali ke Website</span>
                    <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                </a>

                <div class="flex items-center space-x-2 md:space-x-3">
                    <div class="h-8 w-8 md:h-10 md:w-10 bg-gray-300 rounded-full border-2 border-emerald-600"></div>
                    <div class="text-left">
                        <p class="text-xs md:text-sm font-bold leading-none">Admin</p>
                        <p class="text-[10px] md:text-xs text-gray-300 mt-0.5 md:mt-1 leading-none">Administrator</p>
                    </div>
                </div>

                <button id="hamburger-btn" class="block md:hidden text-white focus:outline-none cursor-pointer">
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>
            </div>

        </div>
    </nav>

    <div id="mobile-menu" class="hidden fixed inset-0 z-40">
        <div id="mobile-backdrop" class="absolute inset-0 bg-black/40"></div>
        <div class="absolute right-4 top-18 w-56 bg-white rounded-lg shadow-xl py-4 px-3 border border-gray-100 flex flex-col space-y-3 animate-in fade-in zoom-in-95 duration-150">
            <div class="flex flex-col space-y-2.5 text-sm font-medium text-gray-700">
                <a href="/admin/dashboard" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Dashboard</a>
                <a href="/admin/tentang" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Tentang</a>
                <a href="/admin/menu" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Menu</a>
                <a href="/admin/cabang" class="text-[#21522b] font-bold px-2 py-1.5 rounded-md bg-gray-50">Cabang</a>
                <a href="/admin/testimoni" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Testimoni</a>
            </div>
            
            <hr class="border-gray-200 my-1">

            <a href="#" class="flex items-center justify-between text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-md transition-colors">
                <span>Kembali ke Website</span>
                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
            </a>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MAIN CONTENT AREA -->
    <!-- ========================================== -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 md:px-6 pt-[100px] md:pt-[112px] pb-10">
        
        <div class="mb-6 px-1">
            <h1 class="text-3xl font-serif font-normal text-[#21522b]">Daftar Cabang</h1>
            <p class="text-sm text-gray-600 mt-1">Kelola semua cabang Kedai Bunda</p>
        </div>

        <!-- Filter Input Section -->
        <div class="grid grid-cols-2 md:flex md:flex-wrap items-center gap-3 mb-6 px-1">
            <div class="relative col-span-2 md:w-full md:max-w-xs">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="search" class="h-4 w-4 text-gray-400"></i>
                </div>
                <input type="text" placeholder="Cari nama cabang..." 
                    class="block w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#21522b] focus:border-[#21522b] text-xs font-medium">
            </div>

            <div class="relative w-full md:w-auto">
                <select class="appearance-none w-full bg-white border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-xs font-medium text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#21522b] cursor-pointer">
                    <option>Semua Cabang</option>
                    <option>Pulau Laut</option>
                    <option>Ratu Zaleha</option>
                </select>
                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                    <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-gray-500"></i>
                </div>
            </div>

            <div class="relative w-full md:w-auto">
                <select class="appearance-none w-full bg-white border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-xs font-medium text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#21522b] cursor-pointer">
                    <option>Semua Status</option>
                    <option>Aktif</option>
                    <option>Non-Aktif</option>
                </select>
                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                    <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-gray-500"></i>
                </div>
            </div>
        </div>

        <!-- CONTAINER TABLE DESKTOP / CARD LIST MOBILE -->
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
            
            <!-- Header Ringkas Khusus Mobile view -->
            <div class="flex md:hidden justify-between items-center bg-gray-50 px-4 py-2.5 border-b border-gray-200 text-xs font-bold text-gray-500 tracking-wider">
                <span>Cabang</span>
                <div class="flex items-center space-x-4 pr-1">
                    <span>Status</span>
                    <span>Aksi</span>
                </div>
            </div>

            <!-- TAMPILAN TABLE DESKTOP (Sama persis & tidak diubah sedikitpun) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-700 font-semibold">
                            <th class="py-4 px-6 w-28 text-center">Foto</th>
                            <th class="py-4 px-6 w-48">Nama Cabang</th>
                            <th class="py-4 px-6 max-w-sm">Alamat</th>
                            <th class="py-4 px-6 w-44">Jam Operasional</th>
                            <th class="py-4 px-6 w-52">Kontak</th>
                            <th class="py-4 px-4 text-center w-24">Status</th>
                            <th class="py-4 px-6 text-center w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-gray-900 font-medium">
                        
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-6 px-6 text-center">
                                <div class="h-16 w-16 bg-gray-100 rounded-md mx-auto flex items-center justify-center flex-shrink-0 shadow-inner overflow-hidden border border-gray-200">
                                    <img src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Foto Cabang Pulau Laut" class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="py-6 px-6 font-semibold text-gray-950">Cabang Pulau Laut</td>
                            <td class="py-6 px-6 text-gray-600 font-normal leading-relaxed">Jl. Pulau Laut No.5, RT.10, Antasan Besar, Kec. Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan</td>
                            <td class="py-6 px-6 text-gray-950 font-semibold tracking-wide">07.00 - 22.00 WITA</td>
                            <td class="py-6 px-6 space-y-2 text-gray-700 font-normal">
                                <div class="flex items-center space-x-2">
                                    <i data-lucide="phone" class="h-4 w-4 text-gray-950 flex-shrink-0"></i>
                                    <span>0812-3456-7890</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <i class="ri-instagram-line text-gray-950" style="font-size: 16px;"></i>
                                    <span>@kedaibunda.pulaulaut</span>
                                </div>
                            </td>
                            <td class="py-6 px-4 text-center">
                                <span class="px-3 py-1 rounded bg-green-50 text-green-700 border border-green-200/50 text-[10px] font-bold tracking-wide">Aktif</span>
                            </td>
                            <td class="py-6 px-6 text-center">
                                <a href="/admin/cabang/edit" title="Edit Cabang" class="inline-flex items-center justify-center p-1.5 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer shadow-sm">
                                    <i data-lucide="square-pen" class="h-4 w-4"></i>
                                </a>
                            </td>
                        </tr>

                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-6 px-6 text-center">
                                <div class="h-16 w-16 bg-gray-100 rounded-md mx-auto flex items-center justify-center flex-shrink-0 shadow-inner overflow-hidden border border-gray-200">
                                    <img src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Foto Cabang Ratu Zaleha" class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="py-6 px-6 font-semibold text-gray-950">Cabang Ratu Zaleha</td>
                            <td class="py-6 px-6 text-gray-600 font-normal leading-relaxed">Jl. Ratu Zaleha No.97, Karang Mekar, Kec. Banjarmasin Timur., Kota Banjarmasin, Kalimantan Selatan</td>
                            <td class="py-6 px-6 text-gray-950 font-semibold tracking-wide">07.00 - 23.00 WITA</td>
                            <td class="py-6 px-6 space-y-2 text-gray-700 font-normal">
                                <div class="flex items-center space-x-2">
                                    <i data-lucide="phone" class="h-4 w-4 text-gray-950 flex-shrink-0"></i>
                                    <span>0812-3456-7890</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <i class="ri-instagram-line text-gray-950" style="font-size: 16px;"></i>
                                    <span>@kedaibunda.ratuzaleha</span>
                                </div>
                            </td>
                            <td class="py-6 px-4 text-center">
                                <span class="px-3 py-1 rounded bg-green-50 text-green-700 border border-green-200/50 text-[10px] font-bold tracking-wide">Aktif</span>
                            </td>
                            <td class="py-6 px-6 text-center">
                                <a href="/admin/cabang/edit" title="Edit Cabang" class="inline-flex items-center justify-center p-1.5 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer shadow-sm">
                                    <i data-lucide="square-pen" class="h-4 w-4"></i>
                                </a>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- TAMPILAN CARD LIST HP (Status Sebelah Aksi) -->
            <div class="block md:hidden divide-y divide-gray-200">
                <!-- Cabang 1 -->
                <div class="p-4 flex items-start justify-between bg-white">
                    <div class="flex items-start space-x-3 max-w-[70%]">
                        <div class="h-14 w-14 bg-gray-100 rounded-md flex-shrink-0 overflow-hidden border border-gray-200">
                            <img src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Foto" class="w-full h-full object-cover">
                        </div>
                        <div class="text-xs">
                            <h4 class="font-bold text-gray-950 text-sm">Cabang Pulau Laut</h4>
                            <p class="text-[11px] text-gray-500 font-normal leading-relaxed mt-1 pb-2 border-b border-gray-300">
                                Jl. Pulau Laut No.5, RT.10, Antasan Besar, Kec. Banjarmasin Tengah...
                            </p>
                            
                            <!-- Jam Operasional dengan Ikon Jam Hijau (Sesuai Mockup) -->
                            <div class="flex items-center space-x-1.5 mt-2 text-emerald-700 font-medium">
                                <i data-lucide="clock" class="h-3.5 w-3.5"></i>
                                <span>07.00 - 22.00 WITA</span>
                            </div>

                            <div class="flex flex-col space-y-1 mt-1 text-[11px] text-gray-600">
                                <span class="flex items-center space-x-1.5">
                                    <i data-lucide="phone" class="h-3.5 w-3.5 text-gray-500"></i>
                                    <span>0812-3456-7890</span>
                                </span>
                                <span class="flex items-center space-x-1.5">
                                    <i class="ri-instagram-line text-gray-500" style="font-size: 14px;"></i>
                                    <span>@kedaibunda...</span>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bagian Kanan: Status Sebelah Kiri, Aksi Sebelah Kanan (Sesuai image_a614b8.png) -->
                    <div class="flex items-center space-x-3 pt-1 flex-shrink-0">
                        <span class="px-2.5 py-0.5 rounded bg-green-50 text-green-700 border border-green-200 text-[10px] font-bold">Aktif</span>
                        <a href="/admin/cabang/edit" class="inline-flex items-center justify-center p-1.5 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 bg-white shadow-xs">
                            <i data-lucide="square-pen" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                <!-- Cabang 2 -->
                <div class="p-4 flex items-start justify-between bg-white">
                    <div class="flex items-start space-x-3 max-w-[70%]">
                        <div class="h-14 w-14 bg-gray-100 rounded-md flex-shrink-0 overflow-hidden border border-gray-200">
                            <img src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Foto" class="w-full h-full object-cover">
                        </div>
                        <div class="text-xs">
                            <h4 class="font-bold text-gray-950 text-sm">Cabang Ratu Zaleha</h4>
                            <p class="text-[11px] text-gray-500 font-normal leading-relaxed mt-1 pb-2 border-b border-gray-300">
                                Jl. Ratu Zaleha No.97, Karang Mekar, Kec. Banjarmasin Timur...
                            </p>
                            
                            <!-- Jam Operasional dengan Ikon Jam Hijau (Sesuai Mockup) -->
                            <div class="flex items-center space-x-1.5 mt-2 text-emerald-700 font-medium">
                                <i data-lucide="clock" class="h-3.5 w-3.5"></i>
                                <span>07.00 - 23.00 WITA</span>
                            </div>

                            <div class="flex flex-col space-y-1 mt-1 text-[11px] text-gray-600">
                                <span class="flex items-center space-x-1.5">
                                    <i data-lucide="phone" class="h-3.5 w-3.5 text-gray-500"></i>
                                    <span>0812-3456-7890</span>
                                </span>
                                <span class="flex items-center space-x-1.5">
                                    <i class="ri-instagram-line text-gray-500" style="font-size: 14px;"></i>
                                    <span>@kedaibunda...</span>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bagian Kanan: Status Sebelah Kiri, Aksi Sebelah Kanan (Sesuai image_a614b8.png) -->
                    <div class="flex items-center space-x-3 pt-1 flex-shrink-0">
                        <span class="px-2.5 py-0.5 rounded bg-green-50 text-green-700 border border-green-200 text-[10px] font-bold">Aktif</span>
                        <a href="/admin/cabang/edit" class="inline-flex items-center justify-center p-1.5 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 bg-white shadow-xs">
                            <i data-lucide="square-pen" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </main>

    <!-- ========================================== -->
    <!-- FOOTER AREA -->
    <!-- ========================================== -->
    <footer class="bg-[#1b4323] text-white pt-12 pb-6 border-t border-emerald-800">
        
        <div class="hidden md:grid max-w-5xl mx-auto px-6 grid-cols-1 md:grid-cols-3 gap-10 border-b border-emerald-800/50 pb-10">
            
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="h-12 w-12 bg-gray-100 text-gray-800 rounded flex items-center justify-center text-xs font-bold">
                        <img src="{{ asset('build/assets/img/grow.jpg') }}" alt="Logo Kedai Bunda" class="h-full w-full object-contain">
                    </div>
                    <div>
                        <h2 class="text-2xl font-serif leading-none text-[#D8E59B]">Kedai</h2>
                        <h2 class="text-2xl font-serif italic font-semibold">Bunda</h2>
                    </div>
                </div>
                <div class="w-24 h-[1px] bg-[#D8E59B] relative">
                    <span class="absolute -top-1.5 right-0 text-[#D8E59B] text-xs">🍃</span>
                </div>
                <p class="text-xs text-gray-300 leading-relaxed max-w-sm">
                    Kedai Bunda menyajikan masakan rumahan dengan cita rasa terbaik untuk keluarga tercinta.
                </p>
            </div>

            <div class="md:pl-10">
                <h3 class="text-xl font-serif text-[#D8E59B] mb-6 pb-2 border-b border-amber-400/20 inline-block w-28">Navigasi</h3>
                <ul class="space-y-4 text-xs font-light text-gray-200">
                    <li class="flex items-center space-x-3"><i data-lucide="home" class="h-4 w-4 text-gray-300"></i> <a href="#" class="hover:text-[#D8E59B] hover:underline">Beranda</a></li>
                    <li class="flex items-center space-x-3"><i data-lucide="info" class="h-4 w-4 text-gray-300"></i> <a href="#" class="hover:text-[#D8E59B] hover:underline">Tentang</a></li>
                    <li class="flex items-center space-x-3"><i data-lucide="utensils" class="h-4 w-4 text-gray-300"></i> <a href="#" class="hover:text-[#D8E59B] hover:underline">Menu</a></li>
                    <li class="flex items-center space-x-3"><i data-lucide="messages-square" class="h-4 w-4 text-gray-300"></i> <a href="#" class="hover:text-[#D8E59B] hover:underline">Testimoni</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xl font-serif text-[#D8E59B] mb-6 pb-2 border-b border-amber-400/20 inline-block w-32">Pulau Laut</h3>
                <div class="space-y-3 text-xs text-gray-200 font-light mb-6">
                    <div class="flex items-start space-x-3">
                        <i data-lucide="map-pin" class="h-4 w-4 text-[#D8E59B] mt-0.5 flex-shrink-0"></i>
                        <p>Jl. Pulau Laut No.5, RT.10, Antasan Besar, Kec. Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i data-lucide="clock" class="h-4 w-4 text-[#D8E59B]"></i>
                        <p>07.00 - 22.00 WITA</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i data-lucide="phone" class="h-4 w-4 text-[#D8E59B]"></i>
                        <p>0812-3456-7890</p>
                    </div>
                </div>

                <h3 class="text-xl font-serif text-[#D8E59B] mb-6 pb-2 border-b border-amber-400/20 inline-block w-32">Ratu Zaleha</h3>
                <div class="space-y-3 text-xs text-gray-200 font-light">
                    <div class="flex items-start space-x-3">
                        <i data-lucide="map-pin" class="h-4 w-4 text-[#D8E59B] mt-0.5 flex-shrink-0"></i>
                        <p>Jl. Ratu Zaleha No.97, Karang Mekar, Kec. Banjarmasin Timur., Kota Banjarmasin, Kalimantan Selatan</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i data-lucide="clock" class="h-4 w-4 text-[#D8E59B]"></i>
                        <p>07.00 - 23.00 WITA</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i data-lucide="phone" class="h-4 w-4 text-[#D8E59B]"></i>
                        <p>0813-4877-7884</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="flex md:hidden flex-col items-center justify-center px-4 text-center space-y-4">
            <div class="h-16 w-16 bg-gray-400/50 rounded-sm flex items-center justify-center text-xs text-white">
            <img src="{{ asset('build/assets/img/grow.jpg') }}" alt="Logo Kedai Bunda" class="h-16 w-16 object-contain rounded-sm">
            </div>
            <div class="text-center">
                <h2 class="text-xl font-serif text-white inline">Kedai </h2>
                <h2 class="text-xl font-serif italic font-bold text-white inline">Bunda</h2>
                <div class="flex items-center justify-center space-x-1 mt-1">
                    <div class="w-16 h-[1px] bg-[#D8E59B]"></div>
                    <span class="text-[#D8E59B] text-xs">🍃</span>
                    <div class="w-16 h-[1px] bg-[#D8E59B]"></div>
                </div>
            </div>
            <p class="text-[11px] text-gray-300 max-w-xs leading-relaxed">
                Kedai Bunda menyajikan masakan rumahan dengan cita rasa terbaik untuk keluarga tercinta.
            </p>
        </div>

        <div class="max-w-5xl mx-auto px-6 mt-6">
            <div class="w-full h-[1px] bg-emerald-800/50 md:hidden mb-4"></div>
            <div class="text-center text-xs text-gray-400 md:text-white md:font-light font-normal">
                2026 Kedai Bunda. All Rights Reserved
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();

        const hamburgerBtn = document.getElementById('hamburger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileBackdrop = document.getElementById('mobile-backdrop');

        function toggleMenu() {
            mobileMenu.classList.toggle('hidden');
        }

        hamburgerBtn.addEventListener('click', toggleMenu);
        mobileBackdrop.addEventListener('click', toggleMenu);
    </script>
</body>
</html>