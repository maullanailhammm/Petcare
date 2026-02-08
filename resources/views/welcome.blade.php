<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>PetCare - Grooming Anjing & Kucing Profesional | Penitipan Hewan Terpercaya</title>
        <meta name="description" content="Layanan grooming anjing & kucing profesional, penitipan hewan aman & nyaman. Promo grooming spesial bulan ini! Booking sekarang.">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Styles & Scripts -->
        @vite(['resources/css/app.css','resources/js/app.js','resources/js/welcome.js'])

        <script>
            // Dark mode initialization
            if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
    </head>
    <body class="antialiased bg-white dark:bg-gray-900 transition-colors duration-300">
        <!-- Navigation -->
        <nav class="bg-white dark:bg-gray-800 shadow-lg fixed w-full top-0 z-50 backdrop-blur-lg bg-opacity-90 dark:bg-opacity-90 transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <div class="bg-gradient-to-br from-blue-500 to-purple-600 p-1.5 sm:p-2 rounded-xl">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-400 dark:to-purple-400 bg-clip-text text-transparent">PetCare</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button id="themeToggle" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                            <svg id="sunIcon" class="w-5 h-5 sm:w-6 sm:h-6 text-gray-800 dark:text-gray-200 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <svg id="moonIcon" class="w-5 h-5 sm:w-6 sm:h-6 text-gray-800 dark:text-gray-200 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                            </svg>
                        </button>

                        <!-- Guest Menu -->
                        <div id="guestMenu" class="flex items-center space-x-2">
                            <a href="/login" class="hidden sm:inline-block text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition">Masuk</a>
                            <a href="/register" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-3 py-1.5 sm:px-6 sm:py-2 rounded-full transition font-semibold shadow-lg hover:shadow-xl text-sm sm:text-base">Daftar</a>
                        </div>

                        <!-- User Menu -->
                        <div id="userMenu" class="hidden items-center space-x-2">
                            <span class="text-xs sm:text-sm text-gray-700 dark:text-gray-200">
                                <span class="hidden sm:inline">Hi, </span>
                                <strong id="userName" class="text-blue-600 dark:text-blue-400">User</strong>
                            </span>
                            <a href="/user/dashboard#booking" class="hidden sm:inline-flex items-center text-gray-700 dark:text-gray-200 hover:text-green-600 dark:hover:text-green-400 font-medium transition whitespace-nowrap">
                                <i class="fas fa-calendar-check mr-1"></i>
                                <span>Booking</span>
                            </a>
                            <a href="/user/dashboard" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-3 py-1.5 sm:px-6 sm:py-2 rounded-full transition font-semibold shadow-lg hover:shadow-xl text-sm sm:text-base whitespace-nowrap">
                                <i class="fas fa-tachometer-alt sm:mr-1"></i>
                                <span class="hidden sm:inline">Dashboard</span>
                            </a>
                            <button id="logoutBtn" class="bg-gray-800 dark:bg-gray-700 hover:bg-black dark:hover:bg-gray-600 text-white px-3 py-1.5 sm:px-4 sm:py-2 rounded-full transition font-semibold shadow-lg text-sm sm:text-base">
                                <i class="fas fa-sign-out-alt"></i>
                                <span class="hidden sm:inline ml-1">Logout</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="h-20"></div> <!-- Spacer for fixed nav -->

        <!-- Hero Section -->
        <section class="relative py-20 lg:py-28 bg-gradient-to-br from-blue-50 via-white to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-purple-900/20 overflow-hidden transition-colors duration-300">
            <!-- Decorative Background -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-300 dark:bg-purple-900/30 rounded-full mix-blend-multiply dark:mix-blend-soft-light filter blur-xl opacity-70 animate-blob"></div>
                <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-300 dark:bg-blue-900/30 rounded-full mix-blend-multiply dark:mix-blend-soft-light filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
                <div class="absolute top-40 left-40 w-80 h-80 bg-pink-300 dark:bg-pink-900/30 rounded-full mix-blend-multiply dark:mix-blend-soft-light filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <!-- Text Content -->
                    <div class="text-center lg:text-left">
                        <div class="inline-block mb-4">
                            <span class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                                ⚡ Promo Grooming Desember - Diskon 25%!
                            </span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-extrabold text-gray-900 dark:text-white mb-6 leading-tight">
                            Grooming Anjing & Kucing
                            <span class="bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-400 dark:to-purple-400 bg-clip-text text-transparent">Profesional</span>
                        </h1>
                        <p class="text-base sm:text-lg md:text-xl text-gray-600 dark:text-gray-300 mb-8 max-w-2xl mx-auto lg:mx-0">
                            Layanan grooming premium, penitipan hewan aman & nyaman dengan tim ahli berpengalaman. Hewan kesayangan Anda di tangan yang tepat! 🐾
                        </p>
                        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center lg:justify-start">
                            <a href="/register" class="group bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-full text-base sm:text-lg font-bold hover:from-blue-700 hover:to-purple-700 transition-all shadow-xl hover:shadow-2xl hover:scale-105 transform">
                                📅 Booking Sekarang
                                <span class="inline-block ml-2 group-hover:translate-x-1 transition-transform">→</span>
                            </a>
                            <a href="#promo" class="bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 px-6 sm:px-8 py-3 sm:py-4 rounded-full text-base sm:text-lg font-bold hover:bg-gray-50 dark:hover:bg-gray-700 transition-all border-2 border-blue-600 dark:border-blue-400 shadow-lg hover:shadow-xl">
                                🎁 Lihat Promo
                            </a>
                        </div>

                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-3 sm:gap-6 mt-8 sm:mt-12">
                            <div class="text-center">
                                <div class="text-2xl sm:text-3xl font-bold text-blue-600 dark:text-blue-400">5000+</div>
                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-1">Hewan Terawat</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl sm:text-3xl font-bold text-purple-600 dark:text-purple-400">4.9/5</div>
                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-1">Rating Pelanggan</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl sm:text-3xl font-bold text-pink-600 dark:text-pink-400">15+</div>
                                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-1">Tahun Pengalaman</div>
                            </div>
                        </div>
                    </div>

                    <!-- Hero Image -->
                    <div class="relative">
                        <div class="relative w-full">
                            <div class="bg-gradient-to-br from-blue-500 to-purple-600 dark:from-blue-600 dark:to-purple-700 rounded-3xl p-8 shadow-2xl transform hover:scale-105 transition-transform duration-300">
                                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 text-center">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="bg-gradient-to-br from-blue-100 to-blue-200 dark:from-blue-900/50 dark:to-blue-800/50 rounded-xl p-6 hover:scale-105 transition-transform">
                                            <div class="text-4xl mb-2">🐕</div>
                                            <div class="text-sm font-bold text-gray-800 dark:text-white">Grooming</div>
                                            <div class="text-xs text-gray-600 dark:text-gray-300">Anjing</div>
                                        </div>
                                        <div class="bg-gradient-to-br from-purple-100 to-purple-200 dark:from-purple-900/50 dark:to-purple-800/50 rounded-xl p-6 hover:scale-105 transition-transform">
                                            <div class="text-4xl mb-2">🐈</div>
                                            <div class="text-sm font-bold text-gray-800 dark:text-white">Grooming</div>
                                            <div class="text-xs text-gray-600 dark:text-gray-300">Kucing</div>
                                        </div>
                                        <div class="bg-gradient-to-br from-pink-100 to-pink-200 dark:from-pink-900/50 dark:to-pink-800/50 rounded-xl p-6 hover:scale-105 transition-transform">
                                            <div class="text-4xl mb-2">🏠</div>
                                            <div class="text-sm font-bold text-gray-800 dark:text-white">Penitipan</div>
                                            <div class="text-xs text-gray-600 dark:text-gray-300">Aman</div>
                                        </div>
                                        <div class="bg-gradient-to-br from-green-100 to-green-200 dark:from-green-900/50 dark:to-green-800/50 rounded-xl p-6 hover:scale-105 transition-transform">
                                            <div class="text-4xl mb-2">💉</div>
                                            <div class="text-sm font-bold text-gray-800 dark:text-white">Veterinary</div>
                                            <div class="text-xs text-gray-600 dark:text-gray-300">Expert</div>
                                        </div>
                                    </div>
                                    <p class="mt-6 text-xl font-bold text-gray-900 dark:text-white">Layanan Lengkap & Profesional</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Promo Section -->
        <section id="promo" class="py-20 bg-white dark:bg-gray-800 transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-4">🎉 Promo Spesial Bulan Ini</h2>
                    <p class="text-xl text-gray-600 dark:text-gray-300">Dapatkan penawaran terbaik untuk hewan kesayangan Anda!</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Promo 1 -->
                    <div class="relative group">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-purple-600 rounded-3xl blur-xl opacity-50 group-hover:opacity-75 transition-opacity"></div>
                        <div class="relative bg-white dark:bg-gray-700 rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all transform hover:-translate-y-2">
                            <div class="absolute -top-4 -right-4 bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                -25%
                            </div>
                            <div class="text-5xl mb-4">✂️</div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Grooming Premium</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">Grooming lengkap + mandi + potong kuku + bersihkan telinga</p>
                            <div class="flex items-end gap-2 mb-4">
                                <span class="text-gray-400 dark:text-gray-500 line-through text-lg">Rp 200.000</span>
                                <span class="text-3xl font-bold text-blue-600 dark:text-blue-400">Rp 150.000</span>
                            </div>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Gratis konsultasi
                                </li>
                                <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Produk premium
                                </li>
                                <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Groomer berpengalaman
                                </li>
                            </ul>
                            <a href="/register" class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white text-center py-3 rounded-full font-bold hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg">
                                Booking Sekarang
                            </a>
                        </div>
                    </div>

                    <!-- Promo 2 -->
                    <div class="relative group">
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-600 rounded-3xl blur-xl opacity-50 group-hover:opacity-75 transition-opacity"></div>
                        <div class="relative bg-white dark:bg-gray-700 rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all transform hover:-translate-y-2">
                            <div class="absolute -top-4 -right-4 bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                -30%
                            </div>
                            <div class="text-5xl mb-4">🏠</div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Penitipan Harian</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">Penitipan aman & nyaman dengan kandang ber-AC + makanan</p>
                            <div class="flex items-end gap-2 mb-4">
                                <span class="text-gray-400 dark:text-gray-500 line-through text-lg">Rp 100.000</span>
                                <span class="text-3xl font-bold text-purple-600 dark:text-purple-400">Rp 70.000</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">/hari</span>
                            </div>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Kandang ber-AC
                                </li>
                                <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    2x makanan sehari
                                </li>
                                <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Update foto harian
                                </li>
                            </ul>
                            <a href="/register" class="block w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white text-center py-3 rounded-full font-bold hover:from-purple-700 hover:to-pink-700 transition-all shadow-lg">
                                Booking Sekarang
                            </a>
                        </div>
                    </div>

                    <!-- Promo 3 -->
                    <div class="relative group">
                        <div class="absolute inset-0 bg-gradient-to-r from-green-600 to-blue-600 rounded-3xl blur-xl opacity-50 group-hover:opacity-75 transition-opacity"></div>
                        <div class="relative bg-white dark:bg-gray-700 rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all transform hover:-translate-y-2">
                            <div class="absolute -top-4 -right-4 bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                PAKET
                            </div>
                            <div class="text-5xl mb-4">🎁</div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Paket Bundling</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">Grooming + Vaksin + Konsultasi Dokter Hewan</p>
                            <div class="flex items-end gap-2 mb-4">
                                <span class="text-gray-400 dark:text-gray-500 line-through text-lg">Rp 500.000</span>
                                <span class="text-3xl font-bold text-green-600 dark:text-green-400">Rp 350.000</span>
                            </div>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Grooming lengkap
                                </li>
                                <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Vaksin rabies/parvovirus
                                </li>
                                <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Cek kesehatan gratis
                                </li>
                            </ul>
                            <a href="/register" class="block w-full bg-gradient-to-r from-green-600 to-blue-600 text-white text-center py-3 rounded-full font-bold hover:from-green-700 hover:to-blue-700 transition-all shadow-lg">
                                Booking Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800 transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-4">🌟 Kenapa Pilih PetCare?</h2>
                    <p class="text-xl text-gray-600 dark:text-gray-300">Kepercayaan ribuan pemilik hewan peliharaan</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="bg-white dark:bg-gray-700 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-2">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-4 mx-auto">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 text-center">Aman & Terpercaya</h3>
                        <p class="text-gray-600 dark:text-gray-300 text-center text-sm">Fasilitas bersih dengan standar kesehatan tinggi</p>
                    </div>

                    <div class="bg-white dark:bg-gray-700 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-2">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-4 mx-auto">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 text-center">Tim Profesional</h3>
                        <p class="text-gray-600 dark:text-gray-300 text-center text-sm">Groomer & dokter hewan bersertifikat</p>
                    </div>

                    <div class="bg-white dark:bg-gray-700 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-2">
                        <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl flex items-center justify-center mb-4 mx-auto">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 text-center">Booking Mudah</h3>
                        <p class="text-gray-600 dark:text-gray-300 text-center text-sm">Sistem online 24/7, pilih waktu sesukamu</p>
                    </div>

                    <div class="bg-white dark:bg-gray-700 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-2">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-4 mx-auto">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 text-center">Harga Terjangkau</h3>
                        <p class="text-gray-600 dark:text-gray-300 text-center text-sm">Kualitas premium dengan harga bersahabat</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-20 bg-white dark:bg-gray-800 transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-4">💬 Apa Kata Mereka?</h2>
                    <p class="text-xl text-gray-600 dark:text-gray-300">Testimoni pelanggan setia kami</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Testimoni 1 -->
                    <div class="bg-gradient-to-br from-blue-50 to-purple-50 dark:from-gray-700 dark:to-gray-600 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all">
                        <div class="flex items-center mb-4">
                            <div class="flex text-yellow-400">
                                <span class="text-2xl">⭐⭐⭐⭐⭐</span>
                            </div>
                        </div>
                        <p class="text-gray-700 dark:text-gray-200 mb-6 italic">"Grooming nya bagus banget! Anjing saya jadi bersih dan wangi. Gromernya juga sabar dan telaten. Pasti balik lagi!"</p>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                S
                            </div>
                            <div class="ml-4">
                                <p class="font-bold text-gray-900 dark:text-white">Sarah Wijaya</p>
                                <p class="text-sm text-gray-600 dark:text-gray-300">Pemilik Golden Retriever</p>
                            </div>
                        </div>
                    </div>

                    <!-- Testimoni 2 -->
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-gray-700 dark:to-gray-600 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all">
                        <div class="flex items-center mb-4">
                            <div class="flex text-yellow-400">
                                <span class="text-2xl">⭐⭐⭐⭐⭐</span>
                            </div>
                        </div>
                        <p class="text-gray-700 dark:text-gray-200 mb-6 italic">"Penitipan nya nyaman dan aman. Tiap hari dikasih update foto kucing saya. Fasilitasnya bersih, AC nya dingin. Recommended!"</p>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                B
                            </div>
                            <div class="ml-4">
                                <p class="font-bold text-gray-900 dark:text-white">Budi Santoso</p>
                                <p class="text-sm text-gray-600 dark:text-gray-300">Pemilik Kucing Persia</p>
                            </div>
                        </div>
                    </div>

                    <!-- Testimoni 3 -->
                    <div class="bg-gradient-to-br from-green-50 to-blue-50 dark:from-gray-700 dark:to-gray-600 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all">
                        <div class="flex items-center mb-4">
                            <div class="flex text-yellow-400">
                                <span class="text-2xl">⭐⭐⭐⭐⭐</span>
                            </div>
                        </div>
                        <p class="text-gray-700 dark:text-gray-200 mb-6 italic">"Paket bundling nya worth it banget! Grooming + vaksin + konsultasi jadi satu. Dokter hewannya ramah dan profesional. Thanks PetCare!"</p>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-blue-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                D
                            </div>
                            <div class="ml-4">
                                <p class="font-bold text-gray-900 dark:text-white">Dewi Lestari</p>
                                <p class="text-sm text-gray-600 dark:text-gray-300">Pemilik Shih Tzu</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="relative py-20 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-800 dark:via-purple-800 dark:to-pink-800 overflow-hidden transition-colors duration-300">
            <!-- Animated Background -->
            <div class="absolute inset-0">
                <div class="absolute top-0 left-0 w-full h-full">
                    <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute bottom-1/4 right-1/4 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-pulse animation-delay-2000"></div>
                </div>
            </div>

            <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="inline-block mb-6">
                    <span class="bg-white/20 backdrop-blur-lg text-white px-6 py-3 rounded-full text-sm font-bold shadow-lg">
                        🎉 PROMO TERBATAS - HANYA BULAN INI!
                    </span>
                </div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-6">
                    Siap Memberikan yang Terbaik<br class="hidden sm:block">untuk Hewan Kesayangan Anda?
                </h2>
                <p class="text-base sm:text-lg md:text-xl text-white/90 mb-8 sm:mb-10 max-w-2xl mx-auto">
                    Daftar sekarang dan dapatkan diskon 25% untuk grooming pertama Anda! Promo terbatas hanya untuk 100 pendaftar pertama.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
                    <a href="/register" class="group inline-flex items-center justify-center bg-white text-blue-600 px-6 sm:px-10 py-3 sm:py-4 rounded-full text-base sm:text-lg font-bold hover:bg-gray-100 transition-all shadow-2xl hover:shadow-3xl hover:scale-105 transform">
                        🚀 Daftar Gratis Sekarang
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                    <a href="/login" class="inline-flex items-center justify-center bg-transparent text-white px-6 sm:px-10 py-3 sm:py-4 rounded-full text-base sm:text-lg font-bold hover:bg-white/10 transition-all border-2 border-white shadow-2xl backdrop-blur-sm">
                        <span class="hidden sm:inline">Sudah Punya Akun? </span>Masuk
                    </a>
                </div>

                <!-- Trust Indicators -->
                <div class="mt-8 sm:mt-12 flex flex-wrap justify-center items-center gap-4 sm:gap-8 text-white/80 text-sm sm:text-base">
                    <div class="flex items-center space-x-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-semibold">Daftar Gratis</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-semibold">Tanpa Biaya Tersembunyi</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-semibold">Booking 24/7</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 dark:bg-black text-white py-16 transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                    <!-- Brand -->
                    <div>
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="bg-gradient-to-br from-blue-500 to-purple-600 p-2 rounded-xl">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">PetCare</span>
                        </div>
                        <p class="text-gray-400 mb-6">Grooming & penitipan hewan profesional dengan cinta dan dedikasi untuk hewan kesayangan Anda.</p>
                        <div class="flex space-x-4">
                            <a href="#" class="w-10 h-10 bg-gray-800 dark:bg-gray-900 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-800 dark:bg-gray-900 rounded-full flex items-center justify-center hover:bg-pink-600 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/><path d="M12 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-800 dark:bg-gray-900 rounded-full flex items-center justify-center hover:bg-green-600 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Layanan -->
                    <div>
                        <h3 class="text-lg font-bold mb-4 text-white">Layanan</h3>
                        <ul class="space-y-3 text-gray-400">
                            <li><a href="#promo" class="hover:text-blue-400 transition-colors flex items-center">
                                <span class="mr-2">✂️</span> Grooming Premium
                            </a></li>
                            <li><a href="#promo" class="hover:text-blue-400 transition-colors flex items-center">
                                <span class="mr-2">🏠</span> Penitipan Hewan
                            </a></li>
                            <li><a href="#promo" class="hover:text-blue-400 transition-colors flex items-center">
                                <span class="mr-2">💉</span> Vaksinasi
                            </a></li>
                            <li><a href="#promo" class="hover:text-blue-400 transition-colors flex items-center">
                                <span class="mr-2">🎁</span> Paket Bundling
                            </a></li>
                        </ul>
                    </div>

                    <!-- Perusahaan -->
                    <div>
                        <h3 class="text-lg font-bold mb-4 text-white">Perusahaan</h3>
                        <ul class="space-y-3 text-gray-400">
                            <li><a href="#" class="hover:text-blue-400 transition-colors">Tentang Kami</a></li>
                            <li><a href="#" class="hover:text-blue-400 transition-colors">Tim Kami</a></li>
                            <li><a href="#" class="hover:text-blue-400 transition-colors">Karir</a></li>
                            <li><a href="#" class="hover:text-blue-400 transition-colors">Hubungi Kami</a></li>
                        </ul>
                    </div>

                    <!-- Kontak -->
                    <div>
                        <h3 class="text-lg font-bold mb-4 text-white">Hubungi Kami</h3>
                        <ul class="space-y-3 text-gray-400">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 mr-2 mt-1 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span>Jl. Pet Care No. 123<br>Jakarta Selatan, 12345</span>
                            </li>
                            <li class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <span>+62 812-3456-7890</span>
                            </li>
                            <li class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span>info@petcare.id</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Footer -->
                <div class="border-t border-gray-800 pt-8">
                    <div class="flex flex-col md:flex-row justify-between items-center">
                        <p class="text-gray-400 text-sm mb-4 md:mb-0">
                            &copy; {{ date('Y') }} PetCare Indonesia. All rights reserved.
                        </p>
                        <div class="flex space-x-6 text-sm text-gray-400">
                            <a href="#" class="hover:text-blue-400 transition-colors">Kebijakan Privasi</a>
                            <a href="#" class="hover:text-blue-400 transition-colors">Syarat & Ketentuan</a>
                            <a href="#" class="hover:text-blue-400 transition-colors">Kebijakan Cookie</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Dark Mode Toggle Script -->
        <script>
            const themeToggle = document.getElementById('themeToggle');
            const html = document.documentElement;

            themeToggle.addEventListener('click', () => {
                if (html.classList.contains('dark')) {
                    html.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    html.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
            });

            // Check authentication state
            document.addEventListener('DOMContentLoaded', () => {
                const user = JSON.parse(localStorage.getItem('user') || 'null');
                const guestMenu = document.getElementById('guestMenu');
                const userMenu = document.getElementById('userMenu');
                const userName = document.getElementById('userName');
                const logoutBtn = document.getElementById('logoutBtn');

                if (user && user.name) {
                    // User is logged in
                    guestMenu.classList.add('hidden');
                    userMenu.classList.remove('hidden');
                    userMenu.classList.add('flex');
                    userName.textContent = user.name;
                } else {
                    // User is not logged in
                    guestMenu.classList.remove('hidden');
                    userMenu.classList.add('hidden');
                }

                // Logout handler
                if (logoutBtn) {
                    logoutBtn.addEventListener('click', () => {
                        localStorage.removeItem('user');
                        localStorage.removeItem('token');
                        window.location.reload();
                    });
                }
            });
        </script>

        <!-- Animation Styles -->
        <style>
            @keyframes blob {
                0%, 100% {
                    transform: translate(0, 0) scale(1);
                }
                25% {
                    transform: translate(20px, -50px) scale(1.1);
                }
                50% {
                    transform: translate(-20px, 20px) scale(0.9);
                }
                75% {
                    transform: translate(50px, 50px) scale(1.05);
                }
            }

            .animate-blob {
                animation: blob 7s infinite;
            }

            .animation-delay-2000 {
                animation-delay: 2s;
            }

            .animation-delay-4000 {
                animation-delay: 4s;
            }
        </style>
    </body>
</html>
