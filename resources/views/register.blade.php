<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - PetCare</title>
    <meta name="description" content="Daftar akun PetCare untuk booking grooming dan penitipan hewan kesayangan Anda">
    @vite(['resources/css/app.css','resources/js/register.js'])

    <script>
      if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
      } else {
        document.documentElement.classList.remove('dark');
      }
    </script>
  </head>
  <body class="bg-gray-50 dark:bg-gray-900 min-h-screen transition-colors duration-300">

    <div class="min-h-screen flex">
      <!-- Left Side - Branding & Info -->
      <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-purple-600 via-pink-600 to-blue-600 dark:from-purple-800 dark:via-pink-800 dark:to-blue-800 relative overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0">
          <div class="absolute top-20 left-20 w-72 h-72 bg-white/10 rounded-full blur-3xl animate-blob"></div>
          <div class="absolute bottom-20 right-20 w-72 h-72 bg-white/10 rounded-full blur-3xl animate-blob animation-delay-2000"></div>
          <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-white/10 rounded-full blur-3xl animate-blob animation-delay-4000"></div>
        </div>

        <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full">
          <!-- Logo -->
          <div>
            <a href="/" class="inline-flex items-center space-x-3 group">
              <div class="bg-white/20 backdrop-blur-lg p-3 rounded-2xl group-hover:bg-white/30 transition-all">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <span class="text-3xl font-bold">PetCare</span>
            </a>
          </div>

          <!-- Main Content -->
          <div class="space-y-6">
            <h1 class="text-5xl font-extrabold leading-tight">
              Bergabung dengan<br>PetCare! 🎉
            </h1>
            <p class="text-xl text-white/90 max-w-md">
              Daftar sekarang dan nikmati kemudahan booking layanan grooming & penitipan hewan
            </p>

            <!-- Benefits -->
            <div class="space-y-4 mt-8">
              <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-12 h-12 bg-white/20 backdrop-blur-lg rounded-xl flex items-center justify-center">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <div>
                  <p class="font-semibold">Diskon 25% Grooming</p>
                  <p class="text-sm text-white/80">Khusus member baru yang mendaftar hari ini</p>
                </div>
              </div>

              <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-12 h-12 bg-white/20 backdrop-blur-lg rounded-xl flex items-center justify-center">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <div>
                  <p class="font-semibold">Booking 24/7</p>
                  <p class="text-sm text-white/80">Reservasi kapan saja, dimana saja</p>
                </div>
              </div>

              <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-12 h-12 bg-white/20 backdrop-blur-lg rounded-xl flex items-center justify-center">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <div>
                  <p class="font-semibold">Gratis Konsultasi</p>
                  <p class="text-sm text-white/80">Tanya jawab dengan dokter hewan profesional</p>
                </div>
              </div>

              <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-12 h-12 bg-white/20 backdrop-blur-lg rounded-xl flex items-center justify-center">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                  </svg>
                </div>
                <div>
                  <p class="font-semibold">Update Real-time</p>
                  <p class="text-sm text-white/80">Notifikasi status layanan hewan Anda</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Trust Badges -->
          <div class="grid grid-cols-3 gap-6">
            <div>
              <p class="text-3xl font-bold">5000+</p>
              <p class="text-sm text-white/80">Member</p>
            </div>
            <div>
              <p class="text-3xl font-bold">4.9/5</p>
              <p class="text-sm text-white/80">Rating</p>
            </div>
            <div>
              <p class="text-3xl font-bold">100%</p>
              <p class="text-sm text-white/80">Aman</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Side - Register Form -->
      <div class="w-full lg:w-1/2 flex items-center justify-center p-4 sm:p-8 bg-white dark:bg-gray-800 relative overflow-y-auto">
        <!-- Mobile Logo -->
        <div class="lg:hidden absolute top-4 left-4 z-10">
          <a href="/" class="inline-flex items-center space-x-2">
            <div class="bg-gradient-to-br from-purple-500 to-blue-600 p-2 rounded-xl">
              <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <span class="text-base sm:text-xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">PetCare</span>
          </a>
        </div>

        <!-- Dark Mode Toggle -->
        <button id="themeToggle" class="absolute top-4 right-4 p-2 sm:p-3 rounded-xl bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors z-10">
          <svg id="sunIcon" class="w-5 h-5 text-gray-800 dark:text-gray-200 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
          </svg>
          <svg id="moonIcon" class="w-5 h-5 text-gray-800 dark:text-gray-200 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
          </svg>
        </button>

        <div class="w-full max-w-md mt-20 sm:mt-16 lg:mt-0 py-4 sm:py-8 px-2">
          <!-- Header -->
          <div class="mb-4 sm:mb-6">
            <a href="/" class="inline-flex items-center text-xs sm:text-sm text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors mb-4 sm:mb-6">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
              </svg>
              Kembali ke Beranda
            </a>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white mb-2">Buat Akun Baru</h2>
            <p class="text-sm sm:text-base text-gray-600 dark:text-gray-400">Isi form dibawah untuk mendaftar</p>
          </div>

          <!-- Register Form -->
          <form id="registerForm" class="space-y-4">
            <div>
              <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Nama Lengkap</label>
              <input
                type="text"
                name="name"
                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-800 transition-all outline-none"
                placeholder="Masukkan nama lengkap"
                required
              />
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Email</label>
              <input
                type="email"
                name="email"
                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-800 transition-all outline-none"
                placeholder="nama@email.com"
                required
              />
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Password</label>
              <div class="relative">
                <input
                  type="password"
                  id="registerPassword"
                  name="password"
                  class="w-full px-4 py-3 pr-12 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-800 transition-all outline-none"
                  placeholder="Min. 8 karakter"
                  required
                />
                <button
                  type="button"
                  id="toggleRegisterPassword"
                  class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 transition-colors"
                >
                  <svg id="eyeIconRegister" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                  <svg id="eyeSlashIconRegister" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                  </svg>
                </button>
              </div>
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Minimal 8 karakter dengan kombinasi huruf & angka</p>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Role</label>
              <select
                name="role"
                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:border-purple-500 focus:ring-2 focus:ring-purple-200 dark:focus:ring-purple-800 transition-all outline-none appearance-none cursor-pointer"
              >
                <option value="user">👤 User (Pemilik Hewan)</option>
                <option value="admin">👑 Admin (Staff/Karyawan)</option>
              </select>
            </div>

            <div class="flex items-start">
              <input
                type="checkbox"
                id="terms"
                class="w-4 h-4 mt-1 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                required
              >
              <label for="terms" class="ml-2 text-sm text-gray-600 dark:text-gray-400">
                Saya setuju dengan
                <button type="button" id="openTermsModal" class="text-purple-600 dark:text-purple-400 font-semibold hover:underline">Syarat & Ketentuan</button>
                dan
                <button type="button" id="openPrivacyModal" class="text-purple-600 dark:text-purple-400 font-semibold hover:underline">Kebijakan Privasi</button>
              </label>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-bold py-3 rounded-xl transition-all shadow-lg hover:shadow-xl transform hover:scale-[1.02]">
              Daftar Sekarang
            </button>
          </form>

          <p id="msg" class="mt-4 text-sm text-center"></p>

          <!-- Divider -->
          <div class="relative my-5">
            <div class="absolute inset-0 flex items-center">
              <div class="w-full border-t border-gray-200 dark:border-gray-700"></div>
            </div>
            <div class="relative flex justify-center text-sm">
              <span class="px-4 bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400">Atau daftar dengan</span>
            </div>
          </div>

          <!-- Social Register -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <button onclick="window.location.href='/auth/google'" class="flex items-center justify-center px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
              <svg class="w-5 h-5" viewBox="0 0 24 24">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
              </svg>
            </button>

            <button onclick="window.location.href='/auth/facebook'" class="flex items-center justify-center px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
              <svg class="w-5 h-5 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
              </svg>
            </button>

            <button onclick="window.location.href='/auth/github'" class="flex items-center justify-center px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
              <svg class="w-5 h-5 text-gray-800 dark:text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
              </svg>
            </button>
          </div>

          <!-- Login Link -->
          <div class="text-center mt-5">
            <p class="text-gray-600 dark:text-gray-400">
              Sudah punya akun?
              <a href="/login" class="font-bold text-purple-600 dark:text-purple-400 hover:text-purple-700 transition-colors">Login Sekarang</a>
            </p>
          </div>

          <!-- Security Badge -->
          <div class="mt-5 flex items-center justify-center space-x-2 text-xs text-gray-500 dark:text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            <span>Data Anda aman & terenkripsi</span>
          </div>
        </div>
      </div>
    </div>

<!-- Terms & Conditions Modal -->
    <div id="termsModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-2xl w-full max-h-[80vh] overflow-hidden relative">
        <div class="sticky top-0 bg-gradient-to-r from-purple-600 to-blue-600 p-6 flex items-center justify-between">
          <h3 class="text-2xl font-bold text-white flex items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Syarat & Ketentuan
          </h3>
          <button id="closeTermsModal" class="text-white hover:bg-white/20 rounded-lg p-2 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
        <div class="p-6 overflow-y-auto max-h-[calc(80vh-120px)]">
          <div class="prose dark:prose-invert max-w-none">
            <p class="text-gray-600 dark:text-gray-300 mb-4">Terakhir diperbarui: 26 Desember 2025</p>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">1. Penerimaan Ketentuan</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-4">Dengan menggunakan layanan PetCare, Anda menyetujui untuk terikat oleh syarat dan ketentuan ini. Jika Anda tidak setuju, harap tidak menggunakan layanan kami.</p>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">2. Layanan yang Disediakan</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-2">PetCare menyediakan layanan:</p>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 mb-4 space-y-1">
              <li>Grooming hewan peliharaan (anjing dan kucing)</li>
              <li>Penitipan hewan dengan fasilitas ber-AC</li>
              <li>Konsultasi dokter hewan</li>
              <li>Vaksinasi dan perawatan kesehatan hewan</li>
            </ul>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">3. Akun Pengguna</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-2">Anda bertanggung jawab untuk:</p>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 mb-4 space-y-1">
              <li>Menjaga kerahasiaan informasi akun Anda</li>
              <li>Memberikan informasi yang akurat dan terkini</li>
              <li>Segera memberitahu kami jika ada penggunaan tidak sah</li>
            </ul>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">4. Pembayaran dan Pembatalan</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-2">Kebijakan pembayaran:</p>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 mb-4 space-y-1">
              <li>Pembayaran dilakukan sebelum layanan dimulai</li>
              <li>Pembatalan 24 jam sebelum jadwal: refund 100%</li>
              <li>Pembatalan kurang dari 24 jam: refund 50%</li>
              <li>No-show tanpa pemberitahuan: tidak ada refund</li>
            </ul>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">5. Tanggung Jawab</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-4">PetCare akan melakukan yang terbaik untuk merawat hewan Anda. Namun, kami tidak bertanggung jawab atas kondisi kesehatan yang sudah ada sebelumnya atau cedera yang disebabkan oleh perilaku hewan itu sendiri.</p>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">6. Perubahan Ketentuan</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-4">Kami berhak mengubah syarat dan ketentuan ini kapan saja. Perubahan akan diinformasikan melalui email atau notifikasi di aplikasi.</p>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">7. Kontak</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-2">Untuk pertanyaan tentang syarat dan ketentuan ini, hubungi:</p>
            <p class="text-gray-700 dark:text-gray-300">Email: support@petcare.com<br>Telp: 0812-3456-7890</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Privacy Policy Modal -->
    <div id="privacyModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-2xl w-full max-h-[80vh] overflow-hidden relative">
        <div class="sticky top-0 bg-gradient-to-r from-blue-600 to-purple-600 p-6 flex items-center justify-between">
          <h3 class="text-2xl font-bold text-white flex items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            Kebijakan Privasi
          </h3>
          <button id="closePrivacyModal" class="text-white hover:bg-white/20 rounded-lg p-2 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
        <div class="p-6 overflow-y-auto max-h-[calc(80vh-120px)]">
          <div class="prose dark:prose-invert max-w-none">
            <p class="text-gray-600 dark:text-gray-300 mb-4">Terakhir diperbarui: 26 Desember 2025</p>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">1. Informasi yang Kami Kumpulkan</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-2">Kami mengumpulkan informasi berikut:</p>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 mb-4 space-y-1">
              <li>Data pribadi: nama, email, nomor telepon</li>
              <li>Data hewan peliharaan: nama, jenis, ras, kondisi kesehatan</li>
              <li>Data transaksi: riwayat booking dan pembayaran</li>
              <li>Data teknis: alamat IP, browser, perangkat</li>
            </ul>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">2. Penggunaan Informasi</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-2">Informasi Anda digunakan untuk:</p>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 mb-4 space-y-1">
              <li>Menyediakan dan meningkatkan layanan kami</li>
              <li>Mengelola booking dan jadwal perawatan</li>
              <li>Mengirim notifikasi dan update layanan</li>
              <li>Memproses pembayaran dan mengirim invoice</li>
              <li>Memberikan dukungan pelanggan</li>
            </ul>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">3. Keamanan Data</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-4">Kami menggunakan enkripsi SSL/TLS untuk melindungi data Anda. Data tersimpan di server yang aman dengan akses terbatas. Kami tidak akan pernah membagikan atau menjual data pribadi Anda kepada pihak ketiga tanpa izin.</p>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">4. Cookie dan Teknologi Pelacakan</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-4">Kami menggunakan cookie untuk meningkatkan pengalaman pengguna, mengingat preferensi Anda, dan menganalisis penggunaan situs. Anda dapat menonaktifkan cookie melalui pengaturan browser Anda.</p>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">5. Hak Anda</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-2">Anda memiliki hak untuk:</p>
            <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 mb-4 space-y-1">
              <li>Mengakses dan mengunduh data pribadi Anda</li>
              <li>Memperbarui atau mengoreksi informasi yang tidak akurat</li>
              <li>Menghapus akun dan data Anda</li>
              <li>Menolak penggunaan data untuk tujuan marketing</li>
            </ul>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">6. Penyimpanan Data</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-4">Kami menyimpan data Anda selama akun Anda aktif dan untuk jangka waktu yang diperlukan untuk memenuhi kewajiban hukum. Setelah penghapusan akun, data akan dihapus secara permanen dalam 30 hari.</p>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">7. Perubahan Kebijakan</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-4">Kami dapat memperbarui kebijakan privasi ini sewaktu-waktu. Perubahan signifikan akan diinformasikan melalui email atau notifikasi di aplikasi.</p>

            <h4 class="text-lg font-bold text-gray-900 dark:text-white mt-4 mb-2">8. Kontak</h4>
            <p class="text-gray-700 dark:text-gray-300 mb-2">Untuk pertanyaan tentang kebijakan privasi, hubungi:</p>
            <p class="text-gray-700 dark:text-gray-300">Email: privacy@petcare.com<br>Telp: 0812-3456-7890</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Scripts -->
    <script>
      // Theme Toggle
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

      // Password Toggle
      const toggleRegisterPassword = document.getElementById('toggleRegisterPassword');
      const registerPassword = document.getElementById('registerPassword');
      const eyeIconRegister = document.getElementById('eyeIconRegister');
      const eyeSlashIconRegister = document.getElementById('eyeSlashIconRegister');

      toggleRegisterPassword.addEventListener('click', () => {
        if (registerPassword.type === 'password') {
          registerPassword.type = 'text';
          eyeIconRegister.classList.add('hidden');
          eyeSlashIconRegister.classList.remove('hidden');
        } else {
          registerPassword.type = 'password';
          eyeIconRegister.classList.remove('hidden');
          eyeSlashIconRegister.classList.add('hidden');
        }
      });

      // Terms Modal
      const termsModal = document.getElementById('termsModal');
      const openTermsModal = document.getElementById('openTermsModal');
      const closeTermsModal = document.getElementById('closeTermsModal');

      openTermsModal.addEventListener('click', () => {
        termsModal.classList.remove('hidden');
      });

      closeTermsModal.addEventListener('click', () => {
        termsModal.classList.add('hidden');
      });

      termsModal.addEventListener('click', (e) => {
        if (e.target === termsModal) {
          termsModal.classList.add('hidden');
        }
      });

      // Privacy Modal
      const privacyModal = document.getElementById('privacyModal');
      const openPrivacyModal = document.getElementById('openPrivacyModal');
      const closePrivacyModal = document.getElementById('closePrivacyModal');

      openPrivacyModal.addEventListener('click', () => {
        privacyModal.classList.remove('hidden');
      });

      closePrivacyModal.addEventListener('click', () => {
        privacyModal.classList.add('hidden');
      });

      privacyModal.addEventListener('click', (e) => {
        if (e.target === privacyModal) {
          privacyModal.classList.add('hidden');
        }
      });
    </script>

    <style>
      @keyframes blob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        25% { transform: translate(20px, -50px) scale(1.1); }
        50% { transform: translate(-20px, 20px) scale(0.9); }
        75% { transform: translate(50px, 50px) scale(1.05); }
      }
      .animate-blob { animation: blob 7s infinite; }
      .animation-delay-2000 { animation-delay: 2s; }
      .animation-delay-4000 { animation-delay: 4s; }
    </style>
  </body>
</html>
