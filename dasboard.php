<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Sampah - Solusi Pengelolaan Sampah Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .hero-bg {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.2) 100%);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card {
            border-left: 4px solid #10B981;
        }
        
        .btn-primary {
            background-color: #10B981;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3); 
        }
    </style>
</head>
<body class="text-gray-800">
    <!-- Header/Navigation -->
    <header class="sticky top-0 z-50 bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center">
                <span class="text-2xl font-bold text-green-600">KelolaSampah</span>
            </div>
            <nav class="hidden md:block">
                <ul class="flex space-x-8">
                    <li><a href="#home" class="hover:text-green-600 transition">Beranda</a></li>
                    <li><a href="#masalah" class="hover:text-green-600 transition">Masalah</a></li>
                    <li><a href="#solusi" class="hover:text-green-600 transition">Solusi</a></li>
                    <li><a href="#tentang" class="hover:text-green-600 transition">Tentang Kami</a></li>
                </ul>
            </nav>
            <button class="md:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </header>j

    <!-- Hero Section -->
    <section id="home" class="hero-bg py-16 md:py-24">
        <div class="container mx-auto px-4 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-10 md:mb-0">
                <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-4">Kelola Sampah dengan <span class="text-green-600">Teknologi Modern</span></h1>
                <p class="text-lg text-gray-600 mb-8">Solusi terintegrasi untuk pengelolaan sampah yang lebih efisien, ramah lingkungan, dan memberikan nilai ekonomi</p>
                <div class="flex flex-wrap gap-4">
                    <a href="index.php" class="btn-primary text-white px-6 py-3 rounded-lg font-medium">Pelajari Solusi Kami</a>
                    <a href="login.php" class="border-2 border-green-600 text-green-600 px-6 py-3 rounded-lg font-medium hover:bg-green-50 transition">LOGIN</a>
                </div>
            </div>
            <div class="md:w-1/2">
                <img src="IMG/HIJAU(1).jpg" alt="Ilustrasi digital sistem pengelolaan sampah modern dengan truk sampah otomatis, tempat sampah pintar, dan pabrik daur ulang" class="rounded-lg shadow-xl w-full">
            </div>
        </div>
    </section>Hubungi

    <!-- Stats Section -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="stat-card bg-white p-6 rounded-lg shadow-sm pl-8">
                    <h3 class="text-3xl font-bold text-green-600 mb-2">67 Juta</h3>
                    <p class="text-gray-600">Ton sampah dihasilkan Indonesia setiap tahun</p>
                </div>
                <div class="stat-card bg-white p-6 rounded-lg shadow-sm pl-8">
                    <h3 class="text-3xl font-bold text-green-600 mb-2">+80%</h3>
                    <p class="text-gray-600">Sampah belum dikelola dengan optimal</p>
                </div>
                <div class="stat-card bg-white p-6 rounded-lg shadow-sm pl-8">
                    <h3 class="text-3xl font-bold text-green-600 mb-2">50x</h3>
                    <p class="text-gray-600">Potensi nilai ekonomi dari pengelolaan sampah</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Masalah Section -->
    <section id="masalah" class="py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Masalah Pengelolaan Sampah di Indonesia</h2>
                <div class="w-20 h-1 bg-green-600 mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <img src="IMG/HIJAU (2).jpg" alt="Tumpukan sampah yang tidak terkelola di tempat pembuangan dengan beberapa orang mencoba memilah secara manual" class="rounded-lg shadow-md">
                </div>
                <div>
                    <h3 class="text-2xl font-semibold mb-4 text-green-600">Krisis Sampah yang Semakin Meningkat</h3>
                    <p class="text-gray-600 mb-4">Setiap hari, Indonesia menghasilkan ribuan ton sampah yang tidak terkelola dengan baik. Tempat pembuangan akhir (TPA) semakin penuh, dan banyak sampah berakhir di sungai dan laut.</p>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <span class="text-green-600 mr-2">✓</span>
                            <span>Hanya sekitar 60% sampah yang terkumpul secara formal</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 mr-2">✓</span>
                            <span>Sistem pengumpulan yang tidak efisien dan tidak terintegrasi</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 mr-2">✓</span>
                            <span>Minimnya kesadaran masyarakat tentang pemilahan sampah</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 mr-2">✓</span>
                            <span>Tingkat daur ulang masih sangat rendah</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Solusi Section -->
    <section id="solusi" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Solusi Kami untuk Pengelolaan Sampah</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">Kami menghadirkan solusi teknologi terintegrasi untuk setiap tahap pengelolaan sampah</p>
                <div class="w-20 h-1 bg-green-600 mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card bg-white p-6 rounded-lg shadow-sm transition duration-300">
                    <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Pemilahan Cerdas</h3>
                    <p class="text-gray-600">Tempat sampah pintar dengan sensor AI untuk pemilahan otomatis dan data real-time tentang jenis dan volume sampah.</p>
                </div>
                
                <div class="feature-card bg-white p-6 rounded-lg shadow-sm transition duration-300">
                    <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Pengumpulan Efisien</h3>
                    <p class="text-gray-600">Sistem routing optimal untuk pengumpulan sampah dengan vehicle tracking untuk meminimalkan biaya operasional.</p>
                </div>
                
                <div class="feature-card bg-white p-6 rounded-lg shadow-sm transition duration-300">
                    <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Daur Ulang Modern</h3>
                    <p class="text-gray-600">Fasilitas daur ulang dengan teknologi mutakhir untuk mengubah sampah menjadi produk bernilai tinggi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Bagaimana Kerjanya -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Bagaimana Sistem Kami Bekerja</h2>
                <div class="w-20 h-1 bg-green-600 mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <img src="IMG/HIJAU (3).jpg" alt="Diagram alur sistem pengelolaan sampah mulai dari pemilahan, pengumpulan, pengolahan hingga produk daur ulang dengan ikon-ikon modern" class="rounded-lg shadow-lg">
                    <div class="absolute -bottom-6 -left-6 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg">
                        <span class="font-medium">Sistem Terintegrasi</span>
                    </div>
                </div>
                <div>
                    <div class="mb-8">
                        <div class="flex items-start mb-4">
                            <div class="bg-green-100 text-green-600 rounded-full w-10 h-10 flex items-center justify-center mr-4 flex-shrink-0 font-bold">1</div>
                            <div>
                                <h3 class="text-xl font-semibold mb-2">Pemilahan di Sumber</h3>
                                <p class="text-gray-600">Masyarakat memilah sampah menggunakan tempat sampah pintar kami yang dapat mengidentifikasi jenis sampah secara otomatis.</p>
                            </div>
                        </div>
                    </div>
                    <div class="mb-8">
                        <div class="flex items-start mb-4">
                            <div class="bg-green-100 text-green-600 rounded-full w-10 h-10 flex items-center justify-center mr-4 flex-shrink-0 font-bold">2</div>
                            <div>
                                <h3 class="text-xl font-semibold mb-2">Pengumpulan Cerdas</h3>
                                <p class="text-gray-600">Sistem kami memonitor kapasitas tempat sampah dan merencanakan rute pengumpulan paling efisien untuk mengurangi emisi karbon.</p>
                            </div>
                        </div>
                    </div>
                    <div class="mb-8">
                        <div class="flex items-start mb-4">
                            <div class="bg-green-100 text-green-600 rounded-full w-10 h-10 flex items-center justify-center mr-4 flex-shrink-0 font-bold">3</div>
                            <div>
                                <h3 class="text-xl font-semibold mb-2">Pengolahan Berbasis Data</h3>
                                <p class="text-gray-600">Data sampah dianalisis untuk optimasi pengolahan dan mendapatkan insight untuk pengembangan lebih lanjut.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-green-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Siap Bergabung dalam Revolusi Pengelolaan Sampah?</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Mulai transformasi pengelolaan sampah Anda hari ini dengan solusi teknologi terkini dari kelolasampah</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="daftar.php" class="bg-white text-green-600 px-8 py-3 rounded-lg font-medium hover:bg-gray-100 transition">DAFTAR SEKARANG
                </a>
                <a href="#" class="border-2 border-white text-white px-8 py-3 rounded-lg font-medium hover:bg-green-700 transition">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">KelolaSampah</h3>
                    <p class="text-gray-400">Solusi teknologi terdepan untuk pengelolaan sampah yang efisien dan berkelanjutan.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Perusahaan</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Tim</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Karir</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Layanan</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Pengelolaan Sampah</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Konsultasi</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Pelatihan</a></li