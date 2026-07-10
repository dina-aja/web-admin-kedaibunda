<!DOCTYPE html>
<html lang="en" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tentang - Kedai Bunda</title>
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
                <a href="/admin/dashboard" class="hover:text-[#D8E59B] transition-colors">Dashboard</a>
                <a href="/admin/tentang" class="text-white font-semibold border-b-2 border-white pb-1">Tentang</a>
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
                <a href="/admin/dashboard" class="hover:bg-gray-50 px-2 py-1.5 rounded-md transition-colors">Dashboard</a>
                <a href="/admin/tentang" class="text-[#21522b] font-bold px-2 py-1.5 rounded-md bg-gray-50">Tentang</a>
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
        
        <div class="mb-6 md:mb-8">
            <h1 class="text-2xl md:text-3xl font-serif font-normal text-[#21522b]">Kelola Tentang</h1>
            <p class="text-xs md:text-sm text-gray-500 font-mono mt-0.5 tracking-wider uppercase">INFORMASI HALAMAN</p>
        </div>

        <form action="#" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="dummy_token">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 items-start">
                
                <div class="bg-white border border-gray-200 rounded-xl p-4 md:p-8 shadow-sm flex flex-col space-y-6">
                    <h2 class="text-xl md:text-2xl font-serif text-[#21522b] font-medium mb-2">Informasi Utama</h2>

                    <div class="flex flex-col space-y-6">
                        
                        <div class="order-1">
                            <label for="judul_tentang" class="block text-sm md:text-base font-medium text-[#21522b] mb-2">Judul Tentang</label>
                            <input id="judul_tentang" name="judul_tentang" type="text" 
                                value="Masakan Rumahan Dengan Rasa Tak Terlupakan"
                                class="block w-full px-4 py-2.5 md:py-3 border border-gray-300 rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#21522b] focus:border-[#21522b] text-sm">
                        </div>

                        <div class="order-2">
                            <label for="deskripsi_tentang" class="block text-sm md:text-base font-medium text-[#21522b] mb-2">Deskripsi Tentang</label>
                            <textarea id="deskripsi_tentang" name="deskripsi_tentang" rows="5" 
                                class="block w-full px-4 py-2.5 md:py-3 border border-gray-300 rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#21522b] focus:border-[#21522b] text-sm leading-relaxed">Kedai Bunda hadir untuk menyajikan hidangan rumahan yang lezat, bergizi, dan terbuat dari bahan-bahan pilihan, Kami percaya bahwa makanan enak berawal dari bahan segar dan dimasak dengan cinta.</textarea>
                        </div>

                        <div class="order-3 lg:hidden space-y-4">
                            <label class="block text-sm font-medium text-[#21522b]">Foto Halaman</label>
                            <div class="w-full aspect-[4/3] bg-gray-100 rounded-lg flex items-center justify-center shadow-inner overflow-hidden border border-gray-200">
                                <img src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Preview Foto Tentang" class="w-full h-full object-cover mobile-preview">
                            </div>
                            <div class="text-left text-xs">
                                <p class="font-semibold text-gray-700 mobile-file-name">ayam lalapan.png</p>
                                <p class="text-[10px] text-gray-500 mt-0.5">Format: JPG, PNG (Maks. 2MB)</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <label class="w-full text-center py-2 border border-[#21522b] rounded-md text-xs font-semibold text-[#21522b] bg-white flex items-center justify-center space-x-2 cursor-pointer">
                                    <i data-lucide="upload-cloud" class="h-4 w-4"></i>
                                    <span>Ganti Foto</span>
                                    <input type="file" name="foto_tentang_mobile" accept="image/*" class="hidden mobile-file-input">
                                </label>
                                <button type="button" class="w-full text-center py-2 border border-red-500 rounded-md text-xs font-semibold text-red-500 bg-white flex items-center justify-center space-x-2 mobile-btn-hapus">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    <span>Hapus</span>
                                </button>
                            </div>
                        </div>

                        <div class="order-4 space-y-4">
                            <label class="block text-sm md:text-base font-medium text-[#21522b]">Keunggulan Kami</label>
                            
                            <div class="flex items-center space-x-2 md:space-x-3">
                                <div class="h-10 w-10 md:h-11 md:w-11 bg-[#d4e6d7] text-[#21522b] rounded flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="leaf" class="h-5 w-5"></i>
                                </div>
                                <input name="keunggulan_title[]" type="text" value="Bahan Segar" class="w-1/3 px-2 md:px-3 py-2 border border-gray-300 rounded-md text-xs md:text-sm text-gray-900">
                                <input name="keunggulan_desc[]" type="text" value="Dari pilihan terbaik setiap hari" class="w-2/3 px-2 md:px-3 py-2 border border-gray-300 rounded-md text-xs md:text-sm text-gray-900">
                            </div>

                            <div class="flex items-center space-x-2 md:space-x-3">
                                <div class="h-10 w-10 md:h-11 md:w-11 bg-[#d4e6d7] text-[#21522b] rounded flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="shield-check" class="h-5 w-5"></i>
                                </div>
                                <input name="keunggulan_title[]" type="text" value="Higienis" class="w-1/3 px-2 md:px-3 py-2 border border-gray-300 rounded-md text-xs md:text-sm text-gray-900">
                                <input name="keunggulan_desc[]" type="text" value="Dimasak dengan standar kebersihan" class="w-2/3 px-2 md:px-3 py-2 border border-gray-300 rounded-md text-xs md:text-sm text-gray-900">
                            </div>

                            <div class="flex items-center space-x-2 md:space-x-3">
                                <div class="h-10 w-10 md:h-11 md:w-11 bg-[#d4e6d7] text-[#21522b] rounded flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="heart" class="h-5 w-5"></i>
                                </div>
                                <input name="keunggulan_title[]" type="text" value="Rasa Rumahan" class="w-1/3 px-2 md:px-3 py-2 border border-gray-300 rounded-md text-xs md:text-sm text-gray-900">
                                <input name="keunggulan_desc[]" type="text" value="Seperti masakan ibu di rumah" class="w-2/3 px-2 md:px-3 py-2 border border-gray-300 rounded-md text-xs md:text-sm text-gray-900">
                            </div>

                            <div class="flex items-center space-x-2 md:space-x-3">
                                <div class="h-10 w-10 md:h-11 md:w-11 bg-[#d4e6d7] text-[#21522b] rounded flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="tag" class="h-5 w-5 rotate-90"></i>
                                </div>
                                <input name="keunggulan_title[]" type="text" value="Harga Terjangkau" class="w-1/3 px-2 md:px-3 py-2 border border-gray-300 rounded-md text-xs md:text-sm text-gray-900">
                                <input name="keunggulan_desc[]" type="text" value="Nikmat tanpa menguras kantong" class="w-2/3 px-2 md:px-3 py-2 border border-gray-300 rounded-md text-xs md:text-sm text-gray-900">
                            </div>
                        </div>

                    </div>
                </div>

                <div class="hidden lg:block bg-white border border-gray-200 rounded-xl p-4 md:p-8 shadow-sm">
                    <h2 class="text-xl md:text-2xl font-serif text-[#21522b] font-medium mb-4">Foto</h2>
                    
                    <div class="w-full aspect-[4/3] bg-gray-100 rounded-lg flex items-center justify-center shadow-inner mb-4 overflow-hidden border border-gray-200">
                        <img id="image-preview" src="{{ asset('build/assets/img/ayam lalapan.png') }}" alt="Preview Foto Tentang" class="w-full h-full object-cover">
                        <span id="placeholder-text" class="hidden text-gray-400 text-5xl font-serif tracking-widest opacity-80 select-none">FOTO</span>
                    </div>

                    <div class="mb-6 text-left">
                        <p id="file-name" class="text-xs font-semibold text-gray-700">ayam lalapan.png</p>
                        <p class="text-[10px] text-gray-500 mt-0.5">Format: JPG, PNG (Maks. 2MB)</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <label class="w-full text-center py-2 md:py-2.5 border border-[#21522b] rounded-md text-xs md:text-sm font-semibold text-[#21522b] bg-white hover:bg-gray-50 transition-colors flex items-center justify-center space-x-2 cursor-pointer">
                            <i data-lucide="upload-cloud" class="h-4 w-4"></i>
                            <span>Ganti Foto</span>
                            <input type="file" id="foto_tentang" name="foto_tentang" accept="image/*" class="hidden">
                        </label>
                        <button type="button" id="btn-hapus-foto" class="w-full text-center py-2 md:py-2.5 border border-red-500 rounded-md text-xs md:text-sm font-semibold text-red-500 bg-white hover:bg-red-50 transition-colors flex items-center justify-center space-x-2 cursor-pointer">
                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                            <span>Hapus Foto</span>
                        </button>
                    </div>
                </div>

            </div>

            <div class="mt-6 md:mt-8 flex items-center space-x-4">
                <a href="/admin/dashboard" class="w-1/2 sm:w-auto px-8 py-2 md:py-2.5 text-center border border-gray-300 rounded-md text-xs md:text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="w-1/2 sm:w-auto px-6 py-2 md:py-2.5 bg-[#21522b] hover:bg-[#1b4323] text-white rounded-md text-xs md:text-sm font-medium shadow-sm flex items-center justify-center space-x-2 transition-colors cursor-pointer">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    <span>Simpan Perubahan</span>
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
    </script>
</body>
</html>