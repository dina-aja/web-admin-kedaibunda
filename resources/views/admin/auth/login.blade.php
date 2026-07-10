<!DOCTYPE html>
<html lang="en" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Kedai Bunda</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="h-full flex items-center justify-center bg-white font-sans antialiased">

    <div class="w-full max-w-130 p-12 bg-white rounded-xl shadow-[0_4px_25px_rgba(0,0,0,0.08)] border border-gray-100 mx-4">
        
        <div class="text-center mb-10">
            <h2 class="text-[36px] font-normal text-gray-900 font-serif tracking-wide">
                Login Admin
            </h2>
            <p class="text-sm text-gray-900 font-medium mt-2">
                Selamat Datang!
            </p>
            <p class="text-sm text-gray-900 font-medium">
                Silahkan masuk untuk melanjutkan!
            </p>
        </div>

        <form action="#" method="POST" class="space-y-6">
            <input type="hidden" name="_token" value="dummy_token">

            <div>
                <label for="username" class="block text-base font-semibold text-gray-950 mb-2 tracking-wide">
                    Username
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i data-lucide="user" class="h-5 w-5 text-gray-400"></i>
                    </div>
                    <input id="username" name="username" type="text" required 
                        class="block w-full pl-12 pr-4 py-3.5 border border-gray-300 rounded-lg bg-white text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 text-sm" 
                        placeholder="Masukkan Username Anda">
                </div>
            </div>

            <div>
                <label for="password" class="block text-base font-semibold text-gray-950 mb-2 tracking-wide">
                    Password
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i data-lucide="lock" class="h-5 w-5 text-gray-400"></i>
                    </div>
                    <input id="password" name="password" type="password" required 
                        class="block w-full pl-12 pr-12 py-3.5 border border-gray-300 rounded-lg bg-white text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 text-sm" 
                        placeholder="Masukkan email Anda">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center cursor-pointer">
                        <i data-lucide="eye-off" class="h-5 w-5 text-gray-400 hover:text-gray-600"></i>
                    </div>
                </div>
            </div>

<div class="pt-2">
    <a href="/admin/dashboard" 
        class="w-full flex justify-center py-3.5 px-4 border border-transparent text-base font-semibold rounded-lg text-white bg-[#2b6c34] hover:bg-[#225529] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-700 transition-colors duration-200 shadow-sm cursor-pointer text-center">
        Masuk
    </a>
</div>
        </form>

        <div class="text-center mt-6">
            <p class="text-xs font-semibold text-gray-950">
                Bukan admin? <a href="#" class="text-[#2b6c34] hover:underline">Kembali ke Website</a>
            </p>
        </div>

    </div>

        <!-- Inisialisasi Lucide Icons & Logika Toggle Password -->
    <script>
        // 1. Jalankan ikon lucide
        lucide.createIcons();

        // 2. Logika untuk memunculkan/menyembunyikan password
        const passwordInput = document.getElementById('password');
        // Kita ambil elemen pembungkus ikon mata
        const togglePasswordButton = passwordInput.nextElementSibling; 

        togglePasswordButton.addEventListener('click', function () {
            // Cek tipe input saat ini
            if (passwordInput.type === 'password') {
                // Ubah jadi teks biasa supaya kelihatan
                passwordInput.type = 'text';
                // Ubah ikon menjadi mata terbuka (eye)
                togglePasswordButton.innerHTML = '<i data-lucide="eye" class="h-5 w-5 text-gray-600 hover:text-gray-800"></i>';
            } else {
                // Kembalikan jadi password agar tersembunyi
                passwordInput.type = 'password';
                // Ubah ikon kembali menjadi mata dicoret (eye-off)
                togglePasswordButton.innerHTML = '<i data-lucide="eye-off" class="h-5 w-5 text-gray-400 hover:text-gray-600"></i>';
            }
            // Render ulang ikon lucide yang baru diganti
            lucide.createIcons();
        });
    </script>
</body>
</html>