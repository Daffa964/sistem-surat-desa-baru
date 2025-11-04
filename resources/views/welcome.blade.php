<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Surat Desa | Desa Kemakmuran</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="antialiased bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <img class="h-10 w-10" src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0iIzI1NjVhZSI+PHBhdGggZD0iTTEyIDJDNi40NzIgMiAyIDYuNDcyIDIgMTJzNC40NzIgMTAgMTAgMTAgMTAtNC40NzIgMTAtMTBTMTcuNTI4IDIgMTIgMnptMCAxOGMtNC40MTggMC04LTMuNTgyLTgtOHMzLjU4Mi04IDgtOCA4IDMuNTgyIDggOC0zLjU4MiA4LTggOHptLTIuNS0xM2gtM3YyaDN2LTJ6bTQtMmgzdjJoLTN2LTJ6Ii8+PC9zdmc+" alt="Logo">
                        <span class="ml-3 text-xl font-bold text-gray-900">Desa Kemakmuran</span>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-6">
                        <a href="#home" class="text-gray-900 hover:text-blue-600 px-3 py-2 text-sm font-medium">Beranda</a>
                        <a href="#about" class="text-gray-500 hover:text-blue-600 px-3 py-2 text-sm font-medium">Tentang</a>
                        <a href="#services" class="text-gray-500 hover:text-blue-600 px-3 py-2 text-sm font-medium">Layanan</a>
                        <a href="#contact" class="text-gray-500 hover:text-blue-600 px-3 py-2 text-sm font-medium">Kontak</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="relative bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
                        Sistem Pelayanan Surat <span class="text-yellow-300">Digital</span> Desa
                    </h1>
                    <p class="mt-6 text-xl text-blue-100 max-w-2xl">
                        Wujudkan pelayanan administrasi surat menyurat yang cepat, efisien, dan transparan untuk seluruh warga Desa Kemakmuran.
                    </p>
                    <div class="mt-10 flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('login') }}" class="px-8 py-4 bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold rounded-lg shadow-lg transition duration-300 text-center">
                            <i class="fas fa-sign-in-alt mr-2"></i>Masuk ke Sistem
                        </a>
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-white hover:bg-gray-100 text-blue-600 font-bold rounded-lg shadow-lg transition duration-300 text-center">
                            <i class="fas fa-user-plus mr-2"></i>Buat Akun
                        </a>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                        <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiB2aWV3Qm94PSIwIDAgMjQgMjQiIGZpbGw9IiNmZmZmZmYiPjxwYXRoIGQ9Ik0yMS45OSA5YzAtLjcyLS4zNy0xLjM1LS45Ni0xLjc0TDEyIDEuMjZjLS40NS0uMjktMS4wMi0uMjktMS40NyAwTC45NiA3LjI2Qy4zNyA3LjY1LjA4LjI4LjA4Ljk5djguMDJjMCAuNzIuMzcgMS4zNS45NiAxLjc0bDkuMDQgNi4wMWMuNDUuMjkgMS4wMi4yOSAxLjQ3IDBsOS4wNC02LjAxYy41OS0uMzkuOTYtMS4wMi45Ni0xLjc0VjkuMDJ6bS0xMSA3LjQxYy0xLjY2IDAtMy0xLjM0LTMtM3MxLjM0LTMgMy0zIDMgMS4zNCAzIDMtMS4zNCAzLTMgM3ptMTEtNWwtOCA1LjMzVjkuM2w4LTUuM3Y5LjQzem0tMTYgNWwtOCA1LjMzVjkuM2w4LTUuM3Y5LjQzem0xMC41LTcuNWMyLjc2IDAgNS0yLjI0IDUtNSAwLTIuNzYtMi4yNC01LTUtNS0yLjc2IDAtNSAyLjI0LTUgNSAwIDIuNzYgMi4yNCA1IDUgNXptMC04Yy0xLjY2IDAtMyAxLjM0LTMgMyAwIDEuNjYgMS4zNCAzIDMgMyAxLjY2IDAgMy0xLjM0IDMtMyAwLTEuNjYtMS4zNC0zLTMtM3oiLz48L3N2Zz4=" alt="Digital Letter Services" class="w-full h-auto">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="p-6">
                    <div class="text-4xl font-bold text-blue-600">1500+</div>
                    <div class="mt-2 text-gray-600">Warga Terlayani</div>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-blue-600">12+</div>
                    <div class="mt-2 text-gray-600">Jenis Surat</div>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-blue-600">95%</div>
                    <div class="mt-2 text-gray-600">Kepuasan</div>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-blue-600">24/7</div>
                    <div class="mt-2 text-gray-600">Layanan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Tentang Desa Kemakmuran</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                    Desa Kemakmuran merupakan desa maju yang berkomitmen untuk memberikan pelayanan terbaik kepada seluruh warganya.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Pelayanan Terpadu untuk Kesejahteraan Warga</h3>
                    <p class="text-gray-600 mb-4">
                        Dengan semangat gotong royong dan keterbukaan teknologi, Desa Kemakmuran kini hadir dengan sistem pelayanan surat menyurat yang lebih modern, efisien, dan transparan.
                    </p>
                    <p class="text-gray-600 mb-4">
                        Melalui sistem digital ini, warga dapat mengajukan berbagai jenis surat administratif secara online tanpa harus antri berlama-lama di kantor desa.
                    </p>
                    <ul class="mt-6 space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span class="text-gray-600">Pengajuan surat online 24/7</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span class="text-gray-600">Proses verifikasi cepat</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span class="text-gray-600">Surat terverifikasi dengan QR Code</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span class="text-gray-600">Dukungan teknis terpercaya</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-gray-200 rounded-xl p-4 h-96 flex items-center justify-center">
                    <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMCIgaGVpZ2h0PSIzMCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSIjY2NjIj48cGF0aCBkPSJNMTIgMkM2LjQ4IDIgMiA2LjQ4IDIgMTJzNC40OCAxMCAxMCAxMCAxMC00LjQ4IDEwLTEwUzE3LjUyIDIgMTIgMnptMCAxOGMtNC40MSAwLTgtMy41OS04LThzMy41OS04IDgtOCA4IDMuNTkgOCA4LTMuNTkgOC04IDh6bS0xLTE2aDJ2MmgtMlY0em0wIDRoMnY2aC0ydjZ6Ii8+PC9zdmc+" alt="Desa Kemakmuran" class="w-full h-full object-cover rounded-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Layanan Surat yang Tersedia</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                    Pilih jenis surat yang Anda butuhkan tanpa harus datang langsung ke kantor desa
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Surat Keterangan Usaha</h3>
                    <p class="text-gray-600">Untuk keperluan perizinan dan administrasi usaha warga desa.</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-home text-green-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Surat Keterangan Domisili</h3>
                    <p class="text-gray-600">Bukti bahwa seseorang berdomisili di Desa Kemakmuran.</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-id-card text-yellow-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Surat Pengantar SKCK</h3>
                    <p class="text-gray-600">Pengantar untuk pembuatan Surat Keterangan Catatan Kepolisian.</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-heartbeat text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Surat Keterangan Tidak Mampu</h3>
                    <p class="text-gray-600">Bukti keterangan tidak mampu untuk keperluan bantuan sosial.</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-baby text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Surat Keterangan Lahir</h3>
                    <p class="text-gray-600">Bukti kelahiran anak untuk pembuatan akta dan administrasi lainnya.</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-venus-mars text-indigo-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Surat Keterangan Nikah</h3>
                    <p class="text-gray-600">Pengantar untuk keperluan administrasi pernikahan di KUA.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-16 bg-blue-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold">Cara Menggunakan Sistem</h2>
                <p class="mt-4 text-xl text-blue-100 max-w-3xl mx-auto">
                    Ikuti langkah-langkah mudah berikut untuk mengajukan surat secara digital
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold">1</span>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Daftar Akun</h3>
                    <p class="text-blue-100">Buat akun dengan data diri yang valid</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold">2</span>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Pilih Surat</h3>
                    <p class="text-blue-100">Pilih jenis surat yang ingin diajukan</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold">3</span>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Isi Data</h3>
                    <p class="text-blue-100">Lengkapi formulir dengan informasi yang akurat</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold">4</span>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Terima Surat</h3>
                    <p class="text-blue-100">Download surat yang sudah terverifikasi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Kontak Kantor Desa</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                    Jika Anda memerlukan bantuan lebih lanjut, silakan hubungi kami
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-map-marker-alt text-blue-600 text-3xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Alamat Kantor</h3>
                    <p class="text-gray-600">Jalan Merdeka No. 1 Desa Kemakmuran, Kecamatan Maju Jaya, Kabupaten Sejahtera</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-phone-alt text-blue-600 text-3xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Kontak</h3>
                    <p class="text-gray-600">Telepon: (021) 123456</p>
                    <p class="text-gray-600">Email: desakemakmuran@example.com</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-clock text-blue-600 text-3xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Jam Operasional</h3>
                    <p class="text-gray-600">Senin - Jumat: 08:00 - 16:00 WIB</p>
                    <p class="text-gray-600">Sabtu: 08:00 - 12:00 WIB</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Desa Kemakmuran</h3>
                    <p class="text-gray-300">
                        Sistem pelayanan surat digital untuk memudahkan warga dalam mengurus administrasi surat menyurat.
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Layanan</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-white">Surat Keterangan Usaha</a></li>
                        <li><a href="#" class="hover:text-white">Surat Keterangan Domisili</a></li>
                        <li><a href="#" class="hover:text-white">Surat Pengantar SKCK</a></li>
                        <li><a href="#" class="hover:text-white">Lainnya</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Tautan</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#home" class="hover:text-white">Beranda</a></li>
                        <li><a href="#about" class="hover:text-white">Tentang</a></li>
                        <li><a href="#services" class="hover:text-white">Layanan</a></li>
                        <li><a href="#contact" class="hover:text-white">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Ikuti Kami</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-gray-700 text-center text-gray-400">
                <p>&copy; 2025 Sistem Surat Desa Kemakmuran. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>
</body>
</html>