<!DOCTYPE html>
<html lang="en" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kedai Bunda</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-full flex flex-col bg-white font-sans antialiased">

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
                <a href="/admin/dashboard" class="text-white font-semibold border-b-2 border-white pb-1">Dashboard</a>
                <a href="/admin/tentang" class="hover:text-[#D8E59B] transition-colors">Tentang</a>
                <a href="/admin/menu" class="hover:text-[#D8E59B] transition-colors">Menu</a>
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

    <div id="mobile-menu" class="hidden fixed inset-0 z-40">
        <div id="mobile-backdrop" class="absolute inset-0 bg-black/40"></div>
        <div class="absolute right-4 top-18 w-56 bg-white rounded-lg shadow-xl py-4 px-3 border border-gray-100 flex flex-col space-y-3 animate-in fade-in zoom-in-95 duration-150">
            <div class="flex flex-col space-y-2.5 text-sm font-medium text-gray-700">
                <a href="/admin/dashboard" class="text-[#21522b] font-bold px-2 py-1.5 rounded-md bg-gray-50">Dashboard</a>
                <a href="/admin/tentang" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Tentang</a>
                <a href="/admin/menu" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Menu</a>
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

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 md:px-6 pt-[100px] md:pt-[112px] pb-10">
        
        <div class="mb-6 md:mb-12">
            <h1 class="text-2xl md:text-3xl font-serif font-normal text-[#21522b]">Dashboard</h1>
            <p class="text-xs md:text-sm text-gray-600 mt-1 font-medium">
                Selamat Datang, Admin! Kelola Tentang, Menu, Cabang, dan Testimoni di sini!!!
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-2 gap-4 md:gap-8 max-w-4xl mx-auto">
            
            <div class="bg-white border border-gray-200 rounded-xl p-4 md:p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="flex flex-col sm:flex-row items-start space-y-2 sm:space-y-0 sm:space-x-4 mb-4 md:mb-8">
                    <div class="h-10 w-10 md:h-16 md:w-16 bg-gray-300 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i data-lucide="info" class="h-5 w-5 md:h-8 md:w-8 text-[#21522b]"></i>
                    </div>
                    <div>
                        <h3 class="text-sm md:text-lg font-bold text-[#21522b] leading-tight">Tentang</h3>
                        <p class="text-[10px] md:text-sm text-gray-500 mt-0.5 leading-tight">Kelola konten halaman tentang</p>
                    </div>
                </div>
                <a href="/admin/tentang" class="w-full text-center py-1.5 md:py-2.5 border border-gray-300 hover:border-[#21522b] rounded-md text-xs md:text-sm font-semibold text-[#21522b] sm:text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Kelola
                </a>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-4 md:p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="flex flex-col sm:flex-row items-start space-y-2 sm:space-y-0 sm:space-x-4 mb-4 md:mb-8">
                    <div class="h-10 w-10 md:h-16 md:w-16 bg-gray-300 rounded-lg flex items-center justify-center shrink-0">
                        <i data-lucide="utensils-crossed" class="h-5 w-5 md:h-8 md:w-8 text-[#21522b]"></i>
                    </div>
                    <div>
                        <h3 class="text-sm md:text-lg font-bold text-[#21522b] leading-tight">Menu</h3>
                        <p class="text-[10px] md:text-sm text-gray-500 mt-0.5 leading-tight">Kelola kategori & daftar menu</p>
                    </div>
                </div>
                <a href="/admin/menu" class="w-full text-center py-1.5 md:py-2.5 border border-gray-300 hover:border-[#21522b] rounded-md text-xs md:text-sm font-semibold text-[#21522b] sm:text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Kelola
                </a>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-4 md:p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="flex flex-col sm:flex-row items-start space-y-2 sm:space-y-0 sm:space-x-4 mb-4 md:mb-8">
                    <div class="h-10 w-10 md:h-16 md:w-16 bg-gray-300 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i data-lucide="message-square" class="h-5 w-5 md:h-8 md:w-8 text-[#21522b]"></i>
                    </div>
                    <div>
                        <h3 class="text-sm md:text-lg font-bold text-[#21522b] leading-tight">Testimoni</h3>
                        <p class="text-[10px] md:text-sm text-gray-500 mt-0.5 leading-tight">Kelola testimoni pelanggan</p>
                    </div>
                </div>
                <a href="/admin/testimoni" class="w-full text-center py-1.5 md:py-2.5 border border-gray-300 hover:border-[#21522b] rounded-md text-xs md:text-sm font-semibold text-[#21522b] sm:text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Kelola
                </a>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-4 md:p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="flex flex-col sm:flex-row items-start space-y-2 sm:space-y-0 sm:space-x-4 mb-4 md:mb-8">
                    <div class="h-10 w-10 md:h-16 md:w-16 bg-gray-300 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i data-lucide="map-pin" class="h-5 w-5 md:h-8 md:w-8 text-[#21522b]"></i>
                    </div>
                    <div>
                        <h3 class="text-sm md:text-lg font-bold text-[#21522b] leading-tight">Cabang</h3>
                        <p class="text-[10px] md:text-sm text-gray-500 mt-0.5 leading-tight">Kelola informasi cabang</p>
                    </div>
                </div>
                <a href="/admin/cabang" class="w-full text-center py-1.5 md:py-2.5 border border-gray-300 hover:border-[#21522b] rounded-md text-xs md:text-sm font-semibold text-[#21522b] sm:text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Kelola
                </a>
            </div>

        </div>
    </main>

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