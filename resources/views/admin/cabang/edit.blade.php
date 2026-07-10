<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Cabang - Kedai Bunda</title>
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

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 md:px-6 pt-[96px] md:pt-[112px] pb-10">
        
        <div class="mb-6 md:mb-8 px-1">
            <h1 class="text-2xl md:text-3xl font-serif text-[#21522b] font-medium tracking-wide">Edit Cabang</h1>
            <p class="text-[10px] md:text-xs text-gray-400 mt-1 uppercase tracking-wider font-semibold">Formulir Pembaruan Data Lokasi Cabang</p>
        </div>

        <form action="#" method="POST">
            <input type="hidden" name="_token" value="dummy_token">
            <input type="hidden" name="_method" value="PUT">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 items-start">
                
                <div class="bg-white border border-gray-200 rounded-xl p-4 md:p-6 shadow-xs space-y-5">
                    <h2 class="text-xl md:text-lg font-bold text-[#21522b] md:text-gray-900 border-b border-gray-100 pb-3 font-serif">Informasi Cabang</h2>

                    <div>
                        <label for="nama_cabang" class="block text-sm font-semibold text-[#21522b] md:text-gray-700 mb-2 font-serif md:font-sans">Nama Cabang</label>
                        <input id="nama_cabang" name="nama_cabang" type="text" value="Cabang Pulau Laut"
                            class="w-full px-3 py-2 md:py-2.5 border border-gray-200 rounded-md text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-[#21522b] bg-white text-gray-800">
                    </div>

                    <div>
                        <label for="alamat_lengkap" class="block text-sm font-semibold text-[#21522b] md:text-gray-700 mb-2 font-serif md:font-sans">Alamat Lengkap</label>
                        <textarea id="alamat_lengkap" name="alamat_lengkap" rows="4" 
                            class="w-full px-3 py-2 border border-gray-200 rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-[#21522b] bg-white text-gray-800 resize-none leading-relaxed">Jl. Pulau Laut No.5, RT.10, Antasan Besar, Kec. Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan</textarea>
                    </div>

                    <div class="block lg:hidden">
                        <label class="block text-sm font-semibold text-[#21522b] mb-2 font-serif">Lokasi di Peta</label>
                        <div class="w-full aspect-[4/3] bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-center shadow-inner">
                            <span class="text-gray-300 text-xl font-serif tracking-widest select-none font-normal">Peta</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="no_whatsapp" class="block text-sm font-semibold text-[#21522b] md:text-gray-700 mb-2 font-serif md:font-sans">No. WhatsApp</label>
                            <input id="no_whatsapp" name="no_whatsapp" type="text" value="0812-3456-7890"
                                class="w-full px-3 py-2 border border-gray-200 rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-[#21522b] bg-white text-gray-800">
                        </div>
                        <div>
                            <label for="instagram" class="block text-sm font-semibold text-[#21522b] md:text-gray-700 mb-2 font-serif md:font-sans">Instagram</label>
                            <input id="instagram" name="instagram" type="text" value="@kedaibunda.pulaulaut"
                                class="w-full px-3 py-2 border border-gray-200 rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-[#21522b] bg-white text-gray-800">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="jam_buka" class="block text-sm font-semibold text-[#21522b] md:text-gray-700 mb-2 font-serif md:font-sans">Jam Buka</label>
                            <div class="relative">
                                <input id="jam_buka" name="jam_buka" type="text" value="07:00"
                                    class="w-full pl-3 pr-8 py-2 border border-gray-200 rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-[#21522b] bg-white text-gray-800">
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                                    <i data-lucide="clock" class="h-4 w-4 text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label for="jam_tutup" class="block text-sm font-semibold text-[#21522b] md:text-gray-700 mb-2 font-serif md:font-sans">Jam Tutup</label>
                            <div class="relative">
                                <input id="jam_tutup" name="jam_tutup" type="text" value="22:00"
                                    class="w-full pl-3 pr-8 py-2 border border-gray-200 rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-[#21522b] bg-white text-gray-800">
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                                    <i data-lucide="clock" class="h-4 w-4 text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="hari_operasional" class="block text-sm font-semibold text-[#21522b] md:text-gray-700 mb-2 font-serif md:font-sans">Hari Operasional</label>
                        <div class="relative">
                            <select id="hari_operasional" name="hari_operasional" 
                                class="w-full pl-3 pr-8 py-2 border border-gray-200 rounded-md bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#21522b] text-xs appearance-none cursor-pointer">
                                <option value="Setiap Hari">Setiap Hari</option>
                                <option value="Senin - Jumat">Senin - Jumat</option>
                                <option value="Sabtu - Minggu">Sabtu - Minggu</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                                <i data-lucide="chevron-down" class="h-4 w-4 text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#21522b] md:text-gray-700 mb-2 font-serif md:font-sans">Status</label>
                        <div class="grid grid-cols-2 gap-3">
                            
                            <label id="label-aktif" class="border-2 border-[#21522b] rounded-lg p-3 flex items-center justify-center space-x-2 text-xs font-bold text-green-800 bg-green-50/30 cursor-pointer select-none transition-all">
                                <input type="radio" name="status" value="1" checked class="hidden" onchange="switchStatusView(this.value)">
                                <i id="icon-aktif" data-lucide="check-circle-2" class="h-4 w-4 text-green-700 fill-green-100"></i>
                                <span>Aktif</span>
                            </label>
                            
                            <label id="label-nonaktif" class="border border-gray-200 rounded-lg p-3 flex items-center justify-center space-x-2 text-xs font-semibold text-gray-400 hover:bg-gray-50 transition-all cursor-pointer select-none">
                                <input type="radio" name="status" value="0" class="hidden" onchange="switchStatusView(this.value)">
                                <i id="icon-nonaktif" data-lucide="x-circle" class="h-4 w-4 text-gray-400"></i>
                                <span>Nonaktif</span>
                            </label>

                        </div>
                    </div>
                </div>

                <div class="hidden lg:block bg-white border border-gray-200 rounded-xl p-6 shadow-xs">
                    <h2 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4 font-sans">Lokasi di Peta</h2>
                    <div class="w-full aspect-[4/3] bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-center shadow-inner">
                        <span class="text-gray-300 text-3xl font-serif tracking-widest select-none font-normal">Peta</span>
                    </div>
                </div>

            </div>

            <div class="flex items-center space-x-3 pt-4">
                <a href="/admin/cabang" class="px-4 py-2 border border-gray-300 hover:bg-gray-100 bg-white rounded-md text-xs font-medium text-gray-700 shadow-xs">Batal</a>
                <button type="submit" class="px-4 py-2 bg-[#21522b] hover:bg-[#1b4323] text-white rounded-md text-xs font-medium shadow-sm flex items-center space-x-1.5 cursor-pointer">
                    <i data-lucide="save" class="h-3.5 w-3.5"></i><span>Simpan Perubahan</span>
                </button>
            </div>

        </form>
    </main>

    <footer class="bg-[#1b4323] text-white pt-6 pb-6 text-center text-xs text-gray-400 mt-16">
        © 2026 Kedai Bunda. All Rights Reserved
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

        // Switch Status Handler
        function switchStatusView(selectedValue) {
            const labelAktif = document.getElementById('label-aktif');
            const labelNonaktif = document.getElementById('label-nonaktif');
            
            const iconAktif = labelAktif.querySelector('svg');
            const iconNonaktif = labelNonaktif.querySelector('svg');

            if (selectedValue === "1") {
                labelAktif.className = "border-2 border-[#21522b] rounded-lg p-3 flex items-center justify-center space-x-2 text-xs font-bold text-green-800 bg-green-50/30 cursor-pointer select-none transition-all";
                if (iconAktif) {
                    iconAktif.setAttribute('class', 'lucide lucide-check-circle-2 h-4 w-4 text-green-700 fill-green-100');
                }
                
                labelNonaktif.className = "border border-gray-200 rounded-lg p-3 flex items-center justify-center space-x-2 text-xs font-semibold text-gray-400 hover:bg-gray-50 transition-all cursor-pointer select-none";
                if (iconNonaktif) {
                    iconNonaktif.setAttribute('class', 'lucide lucide-x-circle h-4 w-4 text-gray-400');
                }
            } else {
                labelAktif.className = "border border-gray-200 rounded-lg p-3 flex items-center justify-center space-x-2 text-xs font-semibold text-gray-400 hover:bg-gray-50 transition-all cursor-pointer select-none";
                if (iconAktif) {
                    iconAktif.setAttribute('class', 'lucide lucide-check-circle-2 h-4 w-4 text-gray-400');
                }
                
                labelNonaktif.className = "border-2 border-red-500 rounded-lg p-3 flex items-center justify-center space-x-2 text-xs font-bold text-red-800 bg-red-50/30 cursor-pointer select-none transition-all";
                if (iconNonaktif) {
                    iconNonaktif.setAttribute('class', 'lucide lucide-x-circle h-4 w-4 text-red-600 fill-red-100');
                }
            }
        }
    </script>
</body>
</html>