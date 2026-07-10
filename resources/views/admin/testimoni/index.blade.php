<!DOCTYPE html>
<html lang="en" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Testimoni - Kedai Bunda</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="min-h-full flex flex-col bg-white font-sans antialiased text-gray-800">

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
                <a href="/admin/testimoni" class="text-white font-semibold border-b-2 border-white pb-1">Testimoni</a>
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

    <div id="mobile-menu" class="hidden fixed inset-0 z-40">
        <div id="mobile-backdrop" class="absolute inset-0 bg-black/40"></div>
        <div class="absolute right-4 top-18 w-56 bg-white rounded-lg shadow-xl py-4 px-3 border border-gray-100 flex flex-col space-y-3 animate-in fade-in zoom-in-95 duration-150">
            <div class="flex flex-col space-y-2.5 text-sm font-medium text-gray-700">
                <a href="/admin/dashboard" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Dashboard</a>
                <a href="/admin/tentang" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Tentang</a>
                <a href="/admin/menu" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Menu</a>
                <a href="/admin/cabang" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Cabang</a>
                <a href="/admin/testimoni" class="text-[#21522b] font-bold px-2 py-1.5 rounded-md bg-gray-50">Testimoni</a>
            </div>
            
            <hr class="border-gray-200 my-1">

            <a href="#" class="flex items-center justify-between text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-md transition-colors">
                <span>Kembali ke Website</span>
                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
            </a>
        </div>
    </div>

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 md:px-6 pt-[96px] md:pt-[112px] pb-10">
        
        <div class="mb-6 md:mb-8 px-1">
            <h1 class="text-2xl md:text-3xl font-serif font-normal text-[#21522b]">Testimoni</h1>
            <p class="text-[11px] md:text-sm text-gray-500 mt-1">
                Kelola semua data testimoni pelanggan
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5 mb-6 md:mb-8">
            <div class="bg-white border border-gray-200 rounded-xl p-3 md:p-5 shadow-xs flex items-center space-x-3 md:space-x-4">
                <div class="h-8 w-8 md:h-12 md:w-12 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i data-lucide="message-square" class="h-4 w-4 md:h-6 md:w-6 text-gray-500"></i>
                </div>
                <div>
                    <p class="text-[10px] md:text-xs font-bold text-emerald-800 md:text-gray-500 md:font-medium leading-none">Total Testimoni</p>
                    <p class="text-sm md:text-2xl font-bold text-gray-900 mt-0.5 md:mt-1">48</p>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-3 md:p-5 shadow-xs flex items-center space-x-3 md:space-x-4">
                <div class="h-8 w-8 md:h-12 md:w-12 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i data-lucide="check-circle-2" class="h-4 w-4 md:h-6 md:w-6 text-gray-500"></i>
                </div>
                <div>
                    <p class="text-[10px] md:text-xs font-bold text-emerald-800 md:text-gray-500 md:font-medium leading-none">Disetujui</p>
                    <p class="text-sm md:text-2xl font-bold text-gray-900 mt-0.5 md:mt-1">48</p>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-3 md:p-5 shadow-xs flex items-center space-x-3 md:space-x-4">
                <div class="h-8 w-8 md:h-12 md:w-12 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i data-lucide="clock" class="h-4 w-4 md:h-6 md:w-6 text-gray-500"></i>
                </div>
                <div>
                    <p class="text-[10px] md:text-xs font-bold text-emerald-800 md:text-gray-500 md:font-medium leading-none">Menunggu</p>
                    <p class="text-sm md:text-2xl font-bold text-gray-900 mt-0.5 md:mt-1">48</p>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-3 md:p-5 shadow-xs flex items-center space-x-3 md:space-x-4">
                <div class="h-8 w-8 md:h-12 md:w-12 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i data-lucide="x-circle" class="h-4 w-4 md:h-6 md:w-6 text-gray-500"></i>
                </div>
                <div>
                    <p class="text-[10px] md:text-xs font-bold text-emerald-800 md:text-gray-500 md:font-medium leading-none">Ditolak</p>
                    <p class="text-sm md:text-2xl font-bold text-gray-900 mt-0.5 md:mt-1">2</p>
                </div>
            </div>
        </div>

        <div class="mb-4 md:mb-6 max-w-full md:max-w-xs">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="search" class="h-4 w-4 text-gray-400"></i>
                </div>
                <input type="text" placeholder="Cari testimoni, nama..." 
                    class="block w-full pl-9 pr-4 py-2 border border-gray-300 rounded-md bg-white text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#21522b] text-xs">
            </div>
        </div>

<!-- MODE DESKTOP -->
<div class="hidden md:block bg-white border-2 border-gray-300 rounded-xl overflow-hidden shadow-sm mb-6">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <!-- Menebalkan garis bawah header (border-b-2) -->
                <tr class="bg-gray-50 border-b-2 border-gray-300 text-gray-700 font-semibold">
                    <th class="py-4 px-4 text-center w-12">No</th>
                    <th class="py-4 px-6 w-56">Pelanggan</th>
                    <th class="py-4 px-6 w-36">Rating</th>
                    <th class="py-4 px-6">Testimoni</th>
                    <th class="py-4 px-6 w-32">Tanggal</th>
                    <th class="py-4 px-4 text-center w-28">Status</th>
                    <th class="py-4 px-4 text-center w-24">Aksi</th>
                </tr>
            </thead>
            <!-- Menebalkan semua garis horizontal antar baris data (divide-y-2) -->
            <tbody class="divide-y-2 divide-gray-200 text-gray-900 font-medium">
                <!-- Item 1 (Menunggu) -->
                <tr class="hover:bg-gray-50/70 transition-colors">
                    <td class="py-4 px-4 text-center text-gray-500">1</td>
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-3">
                            <div class="h-8 w-8 bg-gray-300 rounded-full flex-shrink-0"></div>
                            <div>
                                <p class="font-semibold text-gray-950">Siti Setiawan</p>
                                <p class="text-[10px] text-gray-500 font-normal">siti.setiawan@gmail.com</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-0.5 text-amber-400">
                            <i data-lucide="star" class="h-4 w-4 fill-amber-400 stroke-amber-400"></i>
                            <i data-lucide="star" class="h-4 w-4 fill-amber-400 stroke-amber-400"></i>
                            <i data-lucide="star" class="h-4 w-4 fill-amber-400 stroke-amber-400"></i>
                            <i data-lucide="star" class="h-4 w-4 fill-amber-400 stroke-amber-400"></i>
                            <i data-lucide="star" class="h-4 w-4 fill-amber-400 stroke-amber-400"></i>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-gray-600 font-normal leading-relaxed">
                        Makanannya enak banget, bumbunya pas, pelayanannya ramah, Recommended!
                    </td>
                    <td class="py-4 px-6 text-gray-600 font-normal">17 Mei 2025</td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2.5 py-1 rounded bg-yellow-100 text-yellow-700 text-[10px] font-bold tracking-wide">Menunggu</span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <button onclick="openModal('Siti Setiawan', 'siti.setiawan@gmail.com', 5, 'Makanannya enak banget, bumbunya pas, pelayanannya ramah, Recommended!', '17 Mei 2025', 'Menunggu')" class="inline-flex items-center space-x-1 border border-gray-300 hover:bg-gray-50 text-gray-700 px-2.5 py-1 rounded text-xs font-semibold shadow-xs cursor-pointer transition-colors">
                            <i data-lucide="edit-2" class="h-3 w-3 text-[#21522b]"></i>
                        </button>
                    </td>
                </tr>
                <!-- Loop Item 2 - 6 (Disetujui) -->
                <script>
                    for (let i = 2; i <= 6; i++) {
                        document.write(`
                        <tr class="hover:bg-gray-50/70 transition-colors">
                            <td class="py-4 px-4 text-center text-gray-500">${i}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="h-8 w-8 bg-gray-300 rounded-full flex-shrink-0"></div>
                                    <div>
                                        <p class="font-semibold text-gray-950">Siti Setiawan</p>
                                        <p class="text-[10px] text-gray-500 font-normal">siti.setiawan@gmail.com</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-0.5 text-amber-400">
                                    <i data-lucide="star" class="h-4 w-4 fill-amber-400 stroke-amber-400"></i>
                                    <i data-lucide="star" class="h-4 w-4 fill-amber-400 stroke-amber-400"></i>
                                    <i data-lucide="star" class="h-4 w-4 fill-amber-400 stroke-amber-400"></i>
                                    <i data-lucide="star" class="h-4 w-4 fill-amber-400 stroke-amber-400"></i>
                                    <i data-lucide="star" class="h-4 w-4 fill-amber-400 stroke-amber-400"></i>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-gray-600 font-normal leading-relaxed">
                                Makanannya enak banget, bumbunya pas, pelayanannya ramah, Recommended!
                            </td>
                            <td class="py-4 px-6 text-gray-600 font-normal">17 Mei 2025</td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2.5 py-1 rounded bg-green-100 text-green-700 text-[10px] font-bold tracking-wide">Disetujui</span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <button onclick="openModal('Siti Setiawan', 'siti.setiawan@gmail.com', 5, 'Makanannya enak banget, bumbunya pas, pelayanannya ramah, Recommended!', '17 Mei 2025', 'Disetujui')" class="inline-flex items-center space-x-1 border border-gray-300 hover:bg-gray-50 text-gray-700 px-2.5 py-1 rounded text-xs font-semibold shadow-xs cursor-pointer transition-colors">
                                    <i data-lucide="edit-2" class="h-3 w-3 text-[#21522b]"></i>
                                </button>
                            </td>
                        </tr>`);
                    }
                </script>
            </tbody>
        </table>
    </div>
</div>

<!-- MODE HP (MOBILE) -->
<!-- Mengubah pembatas list mobile menjadi garis tebal (divide-y-2) -->
<div class="block md:hidden bg-white border-2 border-gray-300 rounded-xl p-3 shadow-xs space-y-4 mb-6">
    <div class="grid grid-cols-12 text-[11px] font-bold text-gray-800 border-b-2 border-gray-200 pb-2">
        <div class="col-span-4">Pelanggan</div>
        <div class="col-span-4 pl-2">Testimoni</div>
        <div class="col-span-2 text-center">Status</div>
        <div class="col-span-2 text-center">Aksi</div>
    </div>

    <!-- List Item 1 (Menunggu) -->
    <div class="grid grid-cols-12 items-start text-xs border-b-2 border-gray-200 pb-4">
        <div class="col-span-4 space-y-1 pr-1">
            <div class="flex items-center space-x-2">
                <div class="h-6 w-6 bg-gray-300 rounded-full flex-shrink-0"></div>
                <div class="truncate">
                    <p class="font-bold text-gray-900 text-[11px] leading-tight">Siti Setiawan</p>
                    <p class="text-[9px] text-gray-400 font-normal truncate">siti.setiawan@gmail.com</p>
                    <div class="flex items-center text-amber-400 mt-0.5">
                        <i data-lucide="star" class="h-2.5 w-2.5 fill-amber-400 stroke-amber-400"></i>
                        <i data-lucide="star" class="h-2.5 w-2.5 fill-amber-400 stroke-amber-400"></i>
                        <i data-lucide="star" class="h-2.5 w-2.5 fill-amber-400 stroke-amber-400"></i>
                        <i data-lucide="star" class="h-2.5 w-2.5 fill-amber-400 stroke-amber-400"></i>
                        <i data-lucide="star" class="h-2.5 w-2.5 fill-amber-400 stroke-amber-400"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-4 text-[10px] text-gray-600 font-normal leading-tight pl-2">
            <p class="line-clamp-3">Makanannya enak banget, bumbunya pas, pelayanannya ramah, Recommended!</p>
            <p class="text-[8px] text-gray-400 mt-1">17 Mei 2025</p>
        </div>
        <div class="col-span-2 flex justify-center pt-1">
            <span class="px-1 py-0.5 rounded bg-yellow-50 text-yellow-700 text-[7px] font-bold border border-yellow-200">Menunggu</span>
        </div>
        <div class="col-span-2 flex items-center justify-center">
            <button onclick="openModal('Siti Setiawan', 'siti.setiawan@gmail.com', 5, 'Makanannya enak banget, bumbunya pas, pelayanannya ramah, Recommended!', '17 Mei 2025', 'Menunggu')" class="inline-flex items-center space-x-0.5 border border-gray-300 hover:bg-gray-50 text-gray-700 px-1.5 py-0.5 rounded text-[10px] font-semibold shadow-xs cursor-pointer transition-colors">
                <i data-lucide="edit-2" class="h-2.5 w-2.5 text-[#21522b]"></i>
            </button>
        </div>
    </div>

    <!-- Perulangan Loop Mobile -->
    <script>
        for (let j = 0; j < 5; j++) {
            document.write(`
            <div class="grid grid-cols-12 items-start text-xs border-b-2 border-gray-200 last:border-none pb-4 last:pb-0">
                <div class="col-span-4 space-y-1 pr-1">
                    <div class="flex items-center space-x-2">
                        <div class="h-6 w-6 bg-gray-300 rounded-full flex-shrink-0"></div>
                        <div class="truncate">
                            <p class="font-bold text-gray-900 text-[11px] leading-tight">Siti Setiawan</p>
                            <p class="text-[9px] text-gray-400 font-normal truncate">siti.setiawan@gmail.com</p>
                            <div class="flex items-center text-amber-400 mt-0.5">
                                <i data-lucide="star" class="h-2.5 w-2.5 fill-amber-400 stroke-amber-400"></i>
                                <i data-lucide="star" class="h-2.5 w-2.5 fill-amber-400 stroke-amber-400"></i>
                                <i data-lucide="star" class="h-2.5 w-2.5 fill-amber-400 stroke-amber-400"></i>
                                <i data-lucide="star" class="h-2.5 w-2.5 fill-amber-400 stroke-amber-400"></i>
                                <i data-lucide="star" class="h-2.5 w-2.5 fill-amber-400 stroke-amber-400"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-4 text-[10px] text-gray-600 font-normal leading-tight pl-2">
                    <p class="line-clamp-3">Makanannya enak banget, bumbunya pas, pelayanannya ramah, Recommended!</p>
                    <p class="text-[8px] text-gray-400 mt-1">17 Mei 2025</p>
                </div>
                <div class="col-span-2 flex justify-center pt-1">
                    <span class="px-1 py-0.5 rounded bg-green-50 text-green-600 text-[7px] font-bold border border-green-200">Disetujui</span>
                </div>
                <div class="col-span-2 flex items-center justify-center">
                    <button onclick="openModal('Siti Setiawan', 'siti.setiawan@gmail.com', 5, 'Makanannya enak banget, bumbunya pas, pelayanannya ramah, Recommended!', '17 Mei 2025', 'Disetujui')" class="inline-flex items-center space-x-0.5 border border-gray-300 hover:bg-gray-50 text-gray-700 px-1.5 py-0.5 rounded text-[10px] font-semibold shadow-xs cursor-pointer transition-colors">
                        <i data-lucide="edit-2" class="h-2.5 w-2.5 text-[#21522b]"></i>
                    </button>
                </div>
            </div>
            `);
        }
    </script>
</div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 font-medium text-xs text-gray-800">
            <div class="text-[11px] md:text-xs">
                Menampilkan 1 - 10 dari 48 testimoni
            </div>
            <div class="flex items-center space-x-1.5">
                <button class="h-8 w-8 border border-gray-300 rounded-lg flex items-center justify-center text-gray-600 hover:bg-gray-50 cursor-pointer"><i data-lucide="chevron-left" class="h-4 w-4"></i></button>
                <button class="h-8 w-8 border border-gray-300 rounded-lg flex items-center justify-center bg-gray-50 text-gray-900 font-bold">1</button>
                <button class="h-8 w-8 border border-gray-300 rounded-lg flex items-center justify-center hover:bg-gray-50 cursor-pointer">2</button>
                <button class="h-8 w-8 border border-gray-300 rounded-lg flex items-center justify-center hover:bg-gray-50 cursor-pointer">3</button>
                <span class="px-1 text-gray-400">...</span>
                <button class="h-8 w-8 border border-gray-300 rounded-lg flex items-center justify-center hover:bg-gray-50 cursor-pointer">5</button>
                <button class="h-8 w-8 border border-gray-300 rounded-lg flex items-center justify-center text-gray-600 hover:bg-gray-50 cursor-pointer"><i data-lucide="chevron-right" class="h-4 w-4"></i></button>
            </div>
        </div>

    </main>

    <!-- POP-UP MODAL DETAIL TESTIMONI -->
    <div id="detail-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-xs" onclick="closeModal()"></div>
        <div class="bg-white rounded-xl shadow-xl border border-gray-100 max-w-lg w-full overflow-hidden transform transition-all relative z-10 animate-in fade-in zoom-in-95 duration-200">
            
            <div class="bg-[#21522b] text-white px-5 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <i data-lucide="message-square" class="h-5 w-5 text-[#D8E59B]"></i>
                    <h3 class="font-serif text-lg font-medium tracking-wide">Detail Testimoni</h3>
                </div>
                <button onclick="closeModal()" class="text-white/80 hover:text-white cursor-pointer"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>

            <div class="p-5 space-y-4 text-xs md:text-sm">
                <div class="flex items-center space-x-4 bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <div class="h-12 w-12 bg-gray-300 rounded-full flex-shrink-0"></div>
                    <div class="min-w-0 flex-grow">
                        <p id="modal-nama" class="font-bold text-gray-950 font-serif text-sm md:text-base leading-tight truncate">-</p>
                        <p id="modal-email" class="text-xs text-gray-500 font-normal truncate mt-0.5">-</p>
                    </div>
                    <div id="modal-status-badge" class="flex-shrink-0"></div>
                </div>

                <div class="grid grid-cols-2 gap-4 text-xs border-b border-gray-100 pb-3">
                    <div>
                        <span class="block text-gray-400 font-semibold uppercase tracking-wider text-[10px]">Tanggal Dikirim</span>
                        <p id="modal-tanggal" class="text-gray-800 font-bold mt-1">-</p>
                    </div>
                    <div>
                        <span class="block text-gray-400 font-semibold uppercase tracking-wider text-[10px]">Rating Pelanggan</span>
                        <div id="modal-rating" class="flex items-center space-x-0.5 text-amber-400 mt-1"></div>
                    </div>
                </div>

                <div>
                    <span class="block text-gray-400 font-semibold uppercase tracking-wider text-[10px] mb-1.5">Isi Ulasan / Testimoni</span>
                    <div class="bg-emerald-50/20 border border-emerald-600/10 p-3 rounded-lg text-gray-700 font-normal leading-relaxed italic relative">
                        <span class="text-emerald-800/20 text-4xl font-serif absolute left-1 top-0 leading-none">“</span>
                        <p id="modal-testimoni" class="pl-4 relative z-10">-</p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 px-5 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <button onclick="closeModal()" class="w-full sm:w-auto px-4 py-2 border border-gray-300 hover:bg-gray-100 bg-white rounded-md text-xs font-semibold text-gray-700 transition-colors cursor-pointer text-center">
                    Tutup
                </button>
                <div class="flex items-center gap-2">
                    <button class="flex-1 sm:flex-none inline-flex items-center justify-center space-x-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-2 rounded-md text-xs font-bold shadow-xs cursor-pointer transition-colors">
                        <i data-lucide="check" class="h-3.5 w-3.5 stroke-[3]"></i><span>Setujui</span>
                    </button>
                    <button class="flex-1 sm:flex-none inline-flex items-center justify-center space-x-1.5 bg-amber-500 hover:bg-amber-600 text-white px-3 py-2 rounded-md text-xs font-bold shadow-xs cursor-pointer transition-colors">
                        <i data-lucide="ban" class="h-3.5 w-3.5"></i><span>Tolak</span>
                    </button>
                    <button class="flex-1 sm:flex-none inline-flex items-center justify-center space-x-1.5 bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-md text-xs font-bold shadow-xs cursor-pointer transition-colors">
                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i><span>Hapus</span>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- FOOTER DESKTOP -->
    <footer class="hidden md:block bg-[#1b4323] text-white pt-12 pb-6 border-t border-emerald-800">
        <div class="max-w-5xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10 border-b border-emerald-800/50 pb-10">
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('build/assets/img/grow.jpg') }}" alt="Logo Kedai" class="h-12 w-12 object-contain bg-gray-100 rounded">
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
                </div>
            </div>
        </div>
        <div class="text-center text-xs text-gray-400 mt-6 font-light">
            2026 Kedai Bunda. All Rights Reserved
        </div>
    </footer>

    <!-- FOOTER MOBILE -->
    <footer class="block md:hidden bg-[#1b4323] text-white pt-10 pb-8 text-center px-4 mt-auto">
        <div class="flex flex-col items-center justify-center space-y-3">
            <div class="h-16 w-16 bg-gray-400/30 text-gray-300 rounded flex items-center justify-center text-xs font-semibold tracking-wider border border-white/10">
                <img src="{{ asset('build/assets/img/grow.jpg') }}" alt="Logo Kedai Bunda" class="h-16 w-16 object-contain rounded-sm">
            </div>
            <div>
                <h2 class="text-xl font-serif tracking-wide text-white inline-block">Kedai <span class="italic font-semibold text-white">Bunda</span></h2>
            </div>
            <div class="w-32 h-[1px] bg-white/20 relative flex items-center justify-center">
                <span class="bg-[#1b4323] px-2 text-xs text-emerald-300">🍃</span>
            </div>
            <p class="text-[11px] text-gray-200 max-w-xs leading-relaxed font-light">
                Kedai Bunda menyajikan masakan rumahan dengan cita rasa terbaik untuk keluarga tercinta.
            </p>
            <div class="w-full border-t border-white/10 pt-4 mt-4 text-[11px] text-gray-300 tracking-wide font-normal">
                2026 Kedai Bunda. All Rights Reserved
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();

        // Navigasi Mobile Menu Toggle
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileBackdrop = document.getElementById('mobile-backdrop');

        function toggleMenu() {
            mobileMenu.classList.toggle('hidden');
        }

        hamburgerBtn.addEventListener('click', toggleMenu);
        mobileBackdrop.addEventListener('click', toggleMenu);

        // Pengontrol Sistem Pop-up Detail Modal
        const detailModal = document.getElementById('detail-modal');

        function openModal(nama, email, rating, testimoni, tanggal, status) {
            document.getElementById('modal-nama').innerText = nama;
            document.getElementById('modal-email').innerText = email;
            document.getElementById('modal-tanggal').innerText = tanggal;
            document.getElementById('modal-testimoni').innerText = testimoni;

            // Atur Badge Status secara dinamis
            const badgeContainer = document.getElementById('modal-status-badge');
            if (status === 'Menunggu') {
                badgeContainer.innerHTML = `<span class="px-2 py-1 rounded bg-yellow-100 text-yellow-700 text-[10px] font-bold tracking-wide">Menunggu</span>`;
            } else {
                badgeContainer.innerHTML = `<span class="px-2 py-1 rounded bg-green-100 text-green-700 text-[10px] font-bold tracking-wide">Disetujui</span>`;
            }

            // Atur Bintang Rating secara dinamis
            const ratingContainer = document.getElementById('modal-rating');
            ratingContainer.innerHTML = '';
            for (let i = 0; i < 5; i++) {
                if (i < rating) {
                    ratingContainer.innerHTML += `<i data-lucide="star" class="h-4 w-4 fill-amber-400 stroke-amber-400"></i>`;
                } else {
                    ratingContainer.innerHTML += `<i data-lucide="star" class="h-4 w-4 text-gray-300"></i>`;
                }
            }

            // Tampilkan modal dan render ulang icon lucide di dalamnya
            detailModal.classList.remove('hidden');
            lucide.createIcons();
        }

        function closeModal() {
            detailModal.classList.add('hidden');
        }
    </script>
</body>
</html>