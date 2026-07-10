<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu Admin - Kedai Bunda</title>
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

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 md:px-6 pt-[96px] md:pt-[112px] pb-10">
        
        <div class="mb-6 md:mb-8 px-1">
            <h1 class="text-2xl md:text-3xl font-serif text-[#21522b] font-medium tracking-wide">Edit Menu</h1>
            <p class="text-[10px] md:text-xs text-gray-400 mt-1 uppercase tracking-wider font-semibold">Formulir Perubahan Data Produk</p>
        </div>

        <form action="/admin/menu/update" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white border border-gray-200 rounded-xl p-4 md:p-6 shadow-xs space-y-5">
                    <h2 class="text-xl md:text-lg font-bold text-[#21522b] border-b border-gray-100 pb-3 font-serif">Informasi Menu</h2>
                    
                    <div>
                        <label class="block text-sm font-semibold text-[#21522b] mb-2 font-serif">Nama Menu</label>
                        <input type="text" name="nama_menu" value="Nasi Goreng Bunda" placeholder="Contoh: Nasi Goreng Bunda" class="w-full px-3 py-2 md:py-2.5 border border-gray-200 rounded-md text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-[#21522b] bg-white text-gray-800">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#21522b] mb-2 font-serif">Deskripsi Menu</label>
                        <textarea name="deskripsi" rows="4" placeholder="Tulis deskripsi menu secara singkat...." class="w-full px-3 py-2 border border-gray-200 rounded-md text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-[#21522b] bg-white text-gray-800 resize-none">Nasi goreng spesial racikan Kedai Bunda dengan bumbu pilihan, disajikan dengan telur, acar, dan kerupuk.</textarea>
                    </div>

                    <div class="block lg:hidden border border-gray-100 rounded-lg p-1 bg-gray-50/50">
                        <div class="w-full bg-gray-200 rounded-xl flex items-center justify-center min-h-[220px] max-h-[220px] overflow-hidden border border-gray-300 shadow-inner relative">
                            <span class="absolute font-bold text-gray-400 text-2xl tracking-widest">FOTO</span>
                            <img id="preview-foto-mobile" src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Foto Menu" class="w-full h-[220px] object-cover opacity-40">
                        </div>
                        <div class="mt-3 text-left px-1">
                            <p class="text-xs font-semibold text-gray-700 truncate">nasi-goreng-bunda.jpg</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">Format: JPG, PNG<br>(Maks. 2MB)</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3 mt-4 px-1 pb-1">
                            <label class="flex items-center justify-center space-x-2 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 py-2 px-3 rounded-md text-xs font-semibold cursor-pointer transition-colors shadow-xs">
                                <i data-lucide="upload-cloud" class="h-4 w-4 text-emerald-600"></i>
                                <span>Ganti Foto</span>
                                <input type="file" name="foto_menu_mobile" class="sr-only">
                            </label>
                            <button type="button" class="flex items-center justify-center space-x-2 border border-red-200 bg-white hover:bg-red-50/50 text-red-600 py-2 px-3 rounded-md text-xs font-semibold cursor-pointer transition-colors shadow-xs">
                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                <span>Hapus Foto</span>
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-[#21522b] mb-2 font-serif">Kategori</label>
                            <div class="relative">
                                <select name="kategori" class="w-full pl-3 pr-8 py-2 border border-gray-200 rounded-md text-xs bg-white focus:outline-none focus:ring-2 focus:ring-[#21522b] appearance-none cursor-pointer text-gray-800">
                                    <option value="nasi-lalapan">Nasi Lalapan</option>
                                    <option value="nasi-goreng" selected>Nasi Goreng</option>
                                    <option value="minuman">Minuman</option>
                                </select>
                                <i data-lucide="chevron-down" class="absolute right-2.5 top-2.5 h-4 w-4 text-gray-400 pointer-events-none"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-[#21522b] mb-2 font-serif">Harga</label>
                            <div class="flex rounded-md shadow-xs">
                                <span class="inline-flex items-center px-2.5 rounded-l-md border border-r-0 border-gray-200 bg-gray-50 text-gray-500 text-xs font-semibold">Rp</span>
                                <input type="text" name="harga" value="28.000" placeholder="Contoh: 15000" class="w-full px-3 py-2 border border-gray-200 rounded-r-md text-xs focus:outline-none focus:ring-2 focus:ring-[#21522b] bg-white text-gray-800">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#21522b] mb-2 font-serif">Cabang</label>
                        <div class="relative">
                            <select name="cabang" class="w-full pl-3 pr-8 py-2 border border-gray-200 rounded-md text-xs bg-white focus:outline-none focus:ring-2 focus:ring-[#21522b] appearance-none cursor-pointer text-gray-800">
                                <option value="semua">🏢 Berlaku di Semua Cabang (Harga Sama)</option>
                                <option value="pulau-laut" selected>📍 Khusus Cabang Pulau Laut</option>
                                <option value="ratu-zaleha">📍 Khusus Cabang Ratu Zaleha</option>
                            </select>
                            <i data-lucide="chevron-down" class="absolute right-2.5 top-2.5 h-4 w-4 text-gray-400 pointer-events-none"></i>
                        </div>
                        
                        <div class="mt-2 bg-amber-50 border border-amber-100 rounded-md p-3 text-xs text-amber-800 space-y-1">
                            <p class="font-bold flex items-center gap-1"><i data-lucide="help-circle" class="h-3.5 w-3.5"></i> Petunjuk Pengisian Harga Cabang:</p>
                            <ul class="list-disc pl-4 space-y-0.5 font-normal text-amber-700">
                                <li>Jika harga menu <strong>SAMA</strong> di kedua cabang, pilih opsi <span class="font-semibold">"Berlaku di Semua Cabang"</span>.</li>
                                <li>Jika harga menu <strong>BERBEDA</strong>, pilih salah satu cabang terlebih dahulu (misal: Pulau Laut) lalu isi harganya. Setelah disimpan, buat data baru lagi terpisah khusus untuk cabang kedua (Ratu Zaleha).</li>
                            </ul>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#21522b] mb-2 font-serif">Status Favorit</label>
                        <div class="grid grid-cols-2 gap-3">
                            
                            <label class="relative flex border border-gray-200 rounded-lg cursor-pointer bg-white overflow-hidden transition-all duration-200 dynamic-radio">
                                <input type="radio" name="favorit" value="1" checked class="sr-only peer">
                                <div class="flex items-center gap-3 w-full p-3 border border-transparent rounded-lg bg-white peer-checked:bg-[#f4f7f2] peer-checked:border-[#21522b] transition-all">
                                    <div class="flex-shrink-0 flex items-center justify-center">
                                        <i data-lucide="star" class="h-7 w-7 text-gray-300 peer-checked:text-[#21522b] peer-checked:fill-[#21522b] transition-all"></i>
                                    </div>
                                    <div>
                                        <span class="block text-xs md:text-sm font-bold text-[#21522b] font-serif">Favorit</span>
                                        <span class="block text-[10px] text-gray-400 mt-0.5 font-normal leading-tight">Menu akan muncul di bagian Menu Favorit</span>
                                    </div>
                                </div>
                            </label>

                            <label class="relative flex border border-gray-200 rounded-lg cursor-pointer bg-white overflow-hidden transition-all duration-200 dynamic-radio">
                                <input type="radio" name="favorit" value="0" class="sr-only peer">
                                <div class="flex items-center gap-3 w-full p-3 border border-transparent rounded-lg bg-white peer-checked:bg-[#f4f7f2] peer-checked:border-[#21522b] transition-all">
                                    <div class="flex-shrink-0 flex items-center justify-center">
                                        <i data-lucide="ban" class="h-7 w-7 text-gray-300 peer-checked:text-[#21522b] transition-all"></i>
                                    </div>
                                    <div>
                                        <span class="block text-xs md:text-sm font-bold text-[#21522b] font-serif">Tidak Favorit</span>
                                        <span class="block text-[10px] text-gray-400 mt-0.5 font-normal leading-tight">Menu tidak akan muncul di bagian Menu Favorit</span>
                                    </div>
                                </div>
                            </label>

                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-[#21522b] mb-2 font-serif">Status</label>
                            <div class="relative">
                                <select name="status" class="w-full pl-3 pr-8 py-2 border border-gray-200 rounded-md text-xs bg-white focus:outline-none focus:ring-2 focus:ring-[#21522b] appearance-none cursor-pointer text-gray-800">
                                    <option value="aktif" selected>Aktif</option>
                                    <option value="nonaktif">Non-Aktif</option>
                                </select>
                                <i data-lucide="chevron-down" class="absolute right-2.5 top-2.5 h-4 w-4 text-gray-400 pointer-events-none"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-[#21522b] mb-2 font-serif">Tipe</label>
                            <div class="relative">
                                <select name="tipe" class="w-full pl-3 pr-8 py-2 border border-gray-200 rounded-md text-xs bg-white focus:outline-none focus:ring-2 focus:ring-[#21522b] appearance-none cursor-pointer text-gray-800">
                                    <option value="makanan" selected>Makanan</option>
                                    <option value="minuman">Minuman</option>
                                </select>
                                <i data-lucide="chevron-down" class="absolute right-2.5 top-2.5 h-4 w-4 text-gray-400 pointer-events-none"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-emerald-50/40 border border-emerald-100 rounded-lg p-3 flex items-start space-x-2">
                        <i data-lucide="check-circle-2" class="h-4 w-4 text-emerald-700 mt-0.5 flex-shrink-0"></i>
                        <div>
                            <h4 class="text-xs font-bold text-emerald-900 font-serif">Status Form Pembuatan</h4>
                            <p class="text-[10px] text-emerald-700 mt-0.5 leading-tight">Pastikan foto menu diunggah dengan format yang sesuai. Data baru akan langsung tersimpan ke database setelah menekan tombol simpan.</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center space-x-3 pt-2">
                    <a href="/admin/menu" class="px-4 py-2 border border-gray-300 hover:bg-gray-100 bg-white rounded-md text-xs font-medium text-gray-700 shadow-xs">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-[#21522b] hover:bg-[#1b4323] text-white rounded-md text-xs font-medium shadow-sm flex items-center space-x-1.5 cursor-pointer">
                        <i data-lucide="save" class="h-3.5 w-3.5"></i><span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>

            <div class="hidden lg:block space-y-6">
                <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-xs">
                    <h2 class="text-lg font-bold text-[#21522b] border-b border-gray-100 pb-3 mb-5 font-serif">Foto Menu</h2>
                    
                    <div class="w-full bg-gray-100 rounded-xl flex items-center justify-center min-h-[220px] max-h-[220px] overflow-hidden border border-gray-200 shadow-inner">
                        <img id="preview-foto" src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Foto Menu" class="w-full h-[220px] object-cover">
                    </div>
                    
                    <div class="mt-3 text-left">
                        <p class="text-xs font-semibold text-gray-700 truncate">nasi-goreng-bunda.jpg</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Format: JPG, PNG (Maks. 2MB)</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-4">
                        <label class="flex items-center justify-center space-x-2 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 py-2 px-3 rounded-md text-xs font-semibold cursor-pointer transition-colors shadow-xs">
                            <i data-lucide="upload-cloud" class="h-4 w-4 text-emerald-600"></i>
                            <span>Ganti Foto</span>
                            <input type="file" name="foto_menu" class="sr-only">
                        </label>
                        <button type="button" class="flex items-center justify-center space-x-2 border border-red-200 bg-white hover:bg-red-50/50 text-red-600 py-2 px-3 rounded-md text-xs font-semibold cursor-pointer transition-colors shadow-xs">
                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                            <span>Hapus Foto</span>
                        </button>
                    </div>
                </div>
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

        // Fungsi khusus pengontrol perubahan warna ikon secara dinamis
        function updateRadioIcons() {
            document.querySelectorAll('.dynamic-radio').forEach(label => {
                const input = label.querySelector('input[type="radio"]');
                const icon = label.querySelector('[data-lucide]');
                
                if (input.checked) {
                    icon.classList.remove('text-gray-300');
                    icon.classList.add('text-[#21522b]');
                    if (icon.getAttribute('data-lucide') === 'star') {
                        icon.classList.add('fill-[#21522b]');
                    }
                } else {
                    icon.classList.remove('text-[#21522b]', 'fill-[#21522b]');
                    icon.classList.add('text-gray-300');
                }
            });
            lucide.createIcons();
        }

        document.querySelectorAll('.dynamic-radio input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', updateRadioIcons);
        });
        updateRadioIcons();
    </script>
</body>
</html>