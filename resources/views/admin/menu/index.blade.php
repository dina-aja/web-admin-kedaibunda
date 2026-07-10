<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu Admin - Kedai Bunda</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="min-h-full flex flex-col bg-[#fcfdfa] font-sans antialiased text-gray-800">
    <!-- NAVBAR -->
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
                <a href="/admin/menu" class="text-white font-semibold border-b-2 border-white pb-1">Menu</a>
                <a href="/admin/testimoni" class="hover:text-[#D8E59B] transition-colors">Testimoni</a>
                <a href="/admin/cabang" class="hover:text-[#D8E59B] transition-colors">Cabang</a>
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

    <!-- SIDEBAR DRAWER MOBILE -->
    <div id="mobile-menu" class="hidden fixed inset-0 z-40">
        <div id="mobile-backdrop" class="absolute inset-0 bg-black/40"></div>
        <div class="absolute right-4 top-18 w-56 bg-white rounded-lg shadow-xl py-4 px-3 border border-gray-100 flex flex-col space-y-3 animate-in fade-in zoom-in-95 duration-150">
            <div class="flex flex-col space-y-2.5 text-sm font-medium text-gray-700">
                <a href="/admin/dashboard" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Dashboard</a>
                <a href="/admin/tentang" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Tentang</a>
                <a href="/admin/menu" class="text-[#21522b] font-bold px-2 py-1.5 rounded-md bg-gray-50">Menu</a>
                <a href="/admin/cabang" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Cabang</a>
                <a href="/admin/testimoni" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Testimoni</a>
            </div>
            
            <hr class="border-gray-200 my-1">

            <a href="#" class="flex items-center justify-between text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-md transition-colors">
                <span>Kembali ke Website</span>
                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
            </a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 pt-[100px] md:pt-[112px] pb-10">
        <div class="mb-5 px-2 md:px-0">
            <h1 class="text-3xl font-serif text-[#21522b] font-medium tracking-wide">Daftar Menu</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola semua menu makanan dan minuman</p>
        </div>

        <!-- FILTER & ACTION SECTION -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-6 px-2 md:px-0">
            <!-- Tambah Menu Button di HP pindah ke atas sesuai gambar -->
            <div class="w-full lg:w-auto order-first lg:order-last">
                <a href="/admin/menu/tambah" class="inline-flex items-center space-x-2 bg-[#21522b] hover:bg-[#1b4323] text-white px-4 py-2 md:px-5 md:py-3 rounded text-xs font-semibold shadow-sm transition-colors cursor-pointer whitespace-nowrap">
                    <span class="text-sm leading-none font-light">+</span>
                    <span>Tambah Menu</span>
                </a>
            </div>

            <!-- Search and Select Filters (2 Kolom di HP) -->
            <div class="grid grid-cols-2 md:flex md:flex-wrap items-center gap-2 flex-grow w-full">
                <div class="relative col-span-2 md:w-56">
                    <input type="text" placeholder="Cari menu..." class="w-full pl-8 pr-3 py-1.5 border border-gray-300 rounded text-xs focus:outline-none focus:ring-1 focus:ring-[#21522b] bg-white text-gray-700">
                    <i data-lucide="search" class="absolute left-2.5 top-2.5 h-3.5 w-3.5 text-gray-400"></i>
                </div>
                <div class="relative w-full md:w-auto">
                    <select class="w-full md:w-36 pl-2.5 pr-7 py-1.5 border border-gray-300 rounded text-xs bg-white focus:outline-none focus:ring-1 focus:ring-[#21522b] text-gray-700 appearance-none cursor-pointer">
                        <option>Semua Kategori</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-2 top-2.5 h-3.5 w-3.5 text-gray-400 pointer-events-none"></i>
                </div>
                <div class="relative w-full md:w-auto">
                    <select class="w-full md:w-36 pl-2.5 pr-7 py-1.5 border border-gray-300 rounded text-xs bg-white focus:outline-none focus:ring-1 focus:ring-[#21522b] text-gray-700 appearance-none cursor-pointer">
                        <option>Semua Cabang</option>
                        <option>Pulau Laut</option>
                        <option>Ratu Zaleha</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-2 top-2.5 h-3.5 w-3.5 text-gray-400 pointer-events-none"></i>
                </div>
                <div class="relative w-full md:w-auto">
                    <select class="w-full md:w-36 pl-2.5 pr-7 py-1.5 border border-gray-300 rounded text-xs bg-white focus:outline-none focus:ring-1 focus:ring-[#21522b] text-gray-700 appearance-none cursor-pointer">
                        <option>Semua Status</option>
                        <option>Aktif</option>
                        <option>Non-Aktif</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-2 top-2.5 h-3.5 w-3.5 text-gray-400 pointer-events-none"></i>
                </div>
                <div class="relative w-full md:w-auto">
                    <select class="w-full md:w-36 pl-2.5 pr-7 py-1.5 border border-gray-300 rounded text-xs bg-white focus:outline-none focus:ring-1 focus:ring-[#21522b] text-gray-700 appearance-none cursor-pointer">
                        <option>Semua Favorit</option>
                        <option>Favorit</option>
                        <option>Bukan Favorit</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-2 top-2.5 h-3.5 w-3.5 text-gray-400 pointer-events-none"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded shadow-xs overflow-hidden">
            <div class="flex md:hidden justify-between items-center bg-gray-100/80 px-4 py-2 border-b-2 border-gray-200 text-xs font-bold text-gray-600 uppercase tracking-wider">
                <span>Menu</span>
                <span>Aksi</span>
            </div>

            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-gray-200 bg-gray-50/70 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                            <th class="px-6 py-3 w-24 text-center">Foto</th>
                            <th class="px-6 py-3">Nama Menu</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Harga</th>
                            <th class="px-6 py-3">Cabang</th>
                            <th class="px-6 py-3 text-center w-24">Favorit</th>
                            <th class="px-6 py-3 text-center w-28">Status</th>
                            <th class="px-6 py-3 text-center w-24">Tipe</th>
                            <th class="px-6 py-3 text-center w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-gray-100 text-xs font-medium text-gray-700">
                        <tr class="hover:bg-gray-50/40 transition-colors">
                            <td class="px-6 py-3 text-center">
                                <div class="h-10 w-10 mx-auto bg-gray-100 rounded flex items-center justify-center border border-gray-200 overflow-hidden shadow-inner">
                                    <img src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Nasi Lalapan Ayam Kremes" class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="px-6 py-3"><span class="font-bold text-gray-900 block">Nasi Lalapan Ayam Kremes</span><span class="text-[10px] text-gray-400 font-normal block mt-0.5">Ayam goreng kremes dengan lalapan segar</span></td>
                            <td class="px-6 py-3 text-gray-500 font-normal">Nasi Lalapan</td>
                            <td class="px-6 py-3 text-gray-900 font-semibold whitespace-nowrap">Rp 28.000</td>
                            <td class="px-6 py-3">
                                <div class="flex flex-wrap gap-1">
                                    <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-sm text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/50"><i data-lucide="map-pin" class="h-2.5 w-2.5"></i><span>Pulau Laut</span></span>
                                    <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-sm text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/50"><i data-lucide="map-pin" class="h-2.5 w-2.5"></i><span>Ratu Zaleha</span></span>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-center"><i data-lucide="star" class="h-4 w-4 mx-auto text-amber-400 fill-amber-400"></i></td>
                            <td class="px-6 py-3 text-center"><span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-green-50 text-green-700 border border-green-200">Aktif</span></td>
                            <td class="px-6 py-3 text-center"><span class="inline-flex px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-100">Makanan</span></td>
                            <td class="px-6 py-3 text-center">
                                <div class="flex items-center justify-center space-x-3">
                                    <a href="/admin/menu/edit" class="text-blue-600 hover:text-blue-800 transition-colors cursor-pointer inline-block" title="Edit"><i data-lucide="edit" class="h-4 w-4"></i></a>
                                    <button class="text-red-600 hover:text-red-800 transition-colors cursor-pointer" title="Hapus"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50/40 transition-colors">
                            <td class="px-6 py-3 text-center"><div class="h-10 w-10 mx-auto bg-gray-100 rounded flex items-center justify-center border border-gray-200 overflow-hidden shadow-inner"><img src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Soto Ayam Kampung" class="w-full h-full object-cover"></div></td>
                            <td class="px-6 py-3"><span class="font-bold text-gray-900 block">Soto Ayam Kampung</span><span class="text-[10px] text-gray-400 font-normal block mt-0.5">Soto kuah bening segar gurih</span></td>
                            <td class="px-6 py-3 text-gray-500 font-normal">Soto</td>
                            <td class="px-6 py-3 text-gray-900 font-semibold">Rp 20.000</td>
                            <td class="px-6 py-3"><div class="flex flex-wrap gap-1"><span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-sm text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/50"><i data-lucide="map-pin" class="h-2.5 w-2.5"></i><span>Pulau Laut</span></span></div></td>
                            <td class="px-6 py-3 text-center"><i data-lucide="star" class="h-4 w-4 mx-auto text-gray-300"></i></td>
                            <td class="px-6 py-3 text-center"><span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-green-50 text-green-700 border border-green-200">Aktif</span></td>
                            <td class="px-6 py-3 text-center"><span class="inline-flex px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-100">Makanan</span></td>
                            <td class="px-6 py-3 text-center">
                                <div class="flex items-center justify-center space-x-3">
                                    <a href="/admin/menu/edit" class="text-blue-600 hover:text-blue-800 transition-colors cursor-pointer inline-block" title="Edit"><i data-lucide="edit" class="h-4 w-4"></i></a>
                                    <button class="text-red-600 hover:text-red-800 transition-colors cursor-pointer" title="Hapus"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="block md:hidden divide-y-2 divide-gray-200">
                <div class="p-4 flex items-start justify-between bg-white">
                    <div class="flex items-start space-x-3">
                        <div class="h-12 w-12 bg-gray-200 rounded flex-shrink-0 overflow-hidden border border-gray-200">
                            <img src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Menu" class="w-full h-full object-cover">
                        </div>
                        <div class="text-xs">
                            <h4 class="font-bold text-gray-900 text-sm">Nasi Lalapan Ayam Kremes</h4>
                            <p class="text-[11px] text-gray-400 mt-0.5">Nasi Lalapan</p>
                            <p class="text-gray-900 font-semibold mt-1">Rp 28.000 <span class="text-gray-400 font-normal mx-1">|</span> <span class="text-gray-500 font-normal">Cabang Pulau Laut</span></p>
                            <div class="flex items-center space-x-2 mt-2">
                                <i data-lucide="star" class="h-3.5 w-3.5 text-amber-400 fill-amber-400"></i>
                                <span class="px-2 py-0.5 bg-green-50 text-green-700 border border-green-200 rounded-full text-[10px] font-medium">Aktif</span>
                                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded text-[10px] font-medium">Makanan</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 pt-1">
                        <a href="/admin/menu/edit" class="text-blue-600 hover:text-blue-800"><i data-lucide="edit" class="h-4 w-4"></i></a>
                        <button class="text-red-600 hover:text-red-800"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                    </div>
                </div>

                <div class="p-4 flex items-start justify-between bg-white">
                    <div class="flex items-start space-x-3">
                        <div class="h-12 w-12 bg-gray-200 rounded flex-shrink-0 overflow-hidden border border-gray-200">
                            <img src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Menu" class="w-full h-full object-cover">
                        </div>
                        <div class="text-xs">
                            <h4 class="font-bold text-gray-900 text-sm">Soto Ayam Kampung</h4>
                            <p class="text-[11px] text-gray-400 mt-0.5">Soto</p>
                            <p class="text-gray-900 font-semibold mt-1">Rp 20.000 <span class="text-gray-400 font-normal mx-1">|</span> <span class="text-gray-500 font-normal">Cabang Pulau Laut</span></p>
                            <div class="flex items-center space-x-2 mt-2">
                                <i data-lucide="star" class="h-3.5 w-3.5 text-gray-300"></i>
                                <span class="px-2 py-0.5 bg-green-50 text-green-700 border border-green-200 rounded-full text-[10px] font-medium">Aktif</span>
                                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded text-[10px] font-medium">Makanan</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 pt-1">
                        <a href="/admin/menu/edit" class="text-blue-600 hover:text-blue-800"><i data-lucide="edit" class="h-4 w-4"></i></a>
                        <button class="text-red-600 hover:text-red-800"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                    </div>
                </div>
            </div>
        </div>
            
            <!-- PAGINATION BLOCK -->
            <div class="bg-white border-t border-gray-100 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-gray-500">
                <span class="text-center sm:text-left">Menampilkan 1 - 10 dari 156 Menu</span>
                <div class="flex items-center justify-center space-x-1">
                    <button class="p-1.5 border border-gray-200 bg-white rounded-md hover:bg-gray-50 cursor-pointer"><i data-lucide="chevron-left" class="h-4 w-4 text-gray-400"></i></button>
                    <button class="px-3 py-1.5 border border-[#21522b] bg-emerald-50 text-[#21522b] font-bold rounded-md">1</button>
                    <button class="px-3 py-1.5 border border-gray-200 bg-white hover:bg-gray-50 rounded-md cursor-pointer">2</button>
                    <button class="px-3 py-1.5 border border-gray-200 bg-white hover:bg-gray-50 rounded-md cursor-pointer">3</button>
                    <span class="px-2 text-gray-400">...</span>
                    <button class="px-3 py-1.5 border border-gray-200 bg-white hover:bg-gray-50 rounded-md cursor-pointer">16</button>
                    <button class="p-1.5 border border-gray-200 bg-white rounded-md hover:bg-gray-50 cursor-pointer"><i data-lucide="chevron-right" class="h-4 w-4 text-gray-400"></i></button>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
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

    <!-- TOGGLE SIDEBAR SCRIPT -->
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