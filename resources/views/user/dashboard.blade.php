<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PetCare — User Portal</title>
    @vite(['resources/css/app.css','resources/js/user.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  </head>
  <body class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 min-h-screen dark:text-gray-100 transition-colors duration-300">
    <!-- Navbar -->
    <nav class="bg-white/90 dark:bg-gray-800/90 backdrop-blur border-b border-gray-200 dark:border-gray-700 sticky top-0 z-40 shadow-sm transition-colors duration-300">
      <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8">
        <div class="flex justify-between items-center h-14 sm:h-16">
          <a href="/" class="flex items-center hover:opacity-80 transition-opacity">
            <i class="fas fa-paw text-indigo-600 dark:text-indigo-400 text-xl sm:text-2xl mr-2 sm:mr-3"></i>
            <span class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">PetCare</span>
            <i class="fas fa-gear text-gray-400 dark:text-gray-500 text-xs sm:text-sm ml-2"></i>
          </a>
          <div class="hidden lg:flex items-center gap-6 text-sm">
            <a href="#home" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">Home</a>
            <a href="#about" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">About Us</a>
            <a href="#services" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">Services</a>
            <a href="#pricing" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">Pricing</a>
            <a href="#testimonials" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">Testimonials</a>
            <a href="#ourTeam" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">Our Team</a>
            <a href="#contact" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">Contact</a>
          </div>
          <div class="flex items-center gap-1.5 sm:gap-3">
            <button id="themeToggle" class="p-1.5 sm:p-2 rounded-lg bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 transition" title="Toggle Dark Mode">
              <i class="fas fa-moon dark:hidden text-gray-700 text-sm sm:text-base"></i>
              <i class="fas fa-sun hidden dark:inline text-yellow-400 text-sm sm:text-base"></i>
            </button>
            <div id="guestMenu" class="flex items-center gap-2">
              <a href="/login" class="bg-indigo-600 dark:bg-indigo-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-indigo-700 dark:hover:bg-indigo-600 transition text-xs sm:text-sm shadow-md">Login</a>
              <a href="/register" class="bg-gray-900 dark:bg-gray-700 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-black dark:hover:bg-gray-600 transition text-xs sm:text-sm shadow-md">Register</a>
            </div>
            <div id="userMenu" class="hidden items-center gap-1.5 sm:gap-3">
              <span class="text-xs sm:text-sm text-gray-700 dark:text-gray-300">
                <span class="hidden sm:inline">Hi, </span>
                <strong id="userNameNav" class="text-indigo-600 dark:text-indigo-400 text-xs sm:text-sm">User</strong>
              </span>
              <a href="/" class="bg-blue-600 dark:bg-blue-500 text-white px-2 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 transition text-xs sm:text-sm shadow-md whitespace-nowrap" title="Landing Page"><i class="fas fa-home sm:mr-1"></i><span class="hidden sm:inline"> Home</span></a>
              <a href="#booking" class="bg-green-600 dark:bg-green-500 text-white px-2 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-green-700 dark:hover:bg-green-600 transition text-xs sm:text-sm shadow-md whitespace-nowrap"><i class="fas fa-calendar-check sm:mr-1"></i><span class="hidden sm:inline"> My Bookings</span></a>
              <button id="userLogoutBtn" class="bg-gray-800 dark:bg-gray-600 text-white px-2 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-black dark:hover:bg-gray-700 transition text-xs sm:text-sm shadow-md"><i class="fas fa-sign-out-alt"></i><span class="hidden sm:inline ml-1">Logout</span></button>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Home -->
    <section id="home" class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
      <div class="grid md:grid-cols-2 gap-12 items-center">
        <div>
          <div class="inline-block mb-4">
            <span class="bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 px-4 py-2 rounded-full text-sm font-medium">
              <i class="fas fa-star mr-1"></i> Trusted Pet Care Services
            </span>
          </div>
          <h1 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4 leading-tight">
            Perawatan Profesional untuk Hewan Kesayangan Anda
          </h1>
          <p class="text-gray-600 dark:text-gray-300 text-lg mb-6 leading-relaxed">Dokter & groomer profesional dengan peralatan steril dan ramah hewan. Kami siap memberikan layanan terbaik untuk anjing, kucing, dan hewan peliharaan Anda.</p>
          <div class="flex flex-wrap gap-3 mb-6">
            <a href="#services" class="bg-indigo-600 dark:bg-indigo-500 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 dark:hover:bg-indigo-600 transition shadow-lg"><i class="fas fa-list mr-2"></i> Lihat Layanan</a>
            <a id="ctaBookNow" href="/login" class="bg-green-600 dark:bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-700 dark:hover:bg-green-600 transition shadow-lg"><i class="fas fa-calendar-plus mr-2"></i> Booking Sekarang</a>
          </div>
          <div class="flex flex-wrap gap-2">
            <span class="px-4 py-2 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 rounded-lg text-sm font-medium"><i class="fas fa-user-md mr-1"></i> Professional</span>
            <span class="px-4 py-2 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-lg text-sm font-medium"><i class="fas fa-shield-alt mr-1"></i> Safety First</span>
            <span class="px-4 py-2 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300 rounded-lg text-sm font-medium"><i class="fas fa-heart mr-1"></i> Animal Friendly</span>
          </div>
        </div>
        <div class="hidden md:block">
          <div class="relative">
            <img src="{{ asset('images/petcare.png') }}" alt="PetCare" class="rounded-2xl shadow-2xl border-4 border-white dark:border-gray-700 w-full max-w-[680px] hover:scale-105 transition duration-300">
          </div>
        </div>
      </div>
    </section>

    <!-- About -->
    <section id="about" class="bg-white dark:bg-gray-800 py-16 shadow-inner transition-colors duration-300">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">About Us</h2>
          <p class="text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">Kami berdedikasi memberikan perawatan terbaik dengan tim profesional dan peralatan steril. Nilai kami: Care, Professional, Safety.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
          <div class="p-8 border-2 border-gray-200 dark:border-gray-600 rounded-2xl bg-gradient-to-br from-pink-50 to-white dark:from-pink-900/10 dark:to-gray-700 text-center hover:shadow-xl transition-all duration-300">
            <div class="w-16 h-16 mx-auto mb-4 bg-pink-100 dark:bg-pink-900/30 rounded-full flex items-center justify-center">
              <i class="fas fa-heart text-pink-500 dark:text-pink-400 text-2xl"></i>
            </div>
            <h3 class="font-bold text-xl text-gray-900 dark:text-white mb-2">Care</h3>
            <p class="text-gray-600 dark:text-gray-300">Penuh perhatian dan kasih sayang</p>
          </div>
          <div class="p-8 border-2 border-gray-200 dark:border-gray-600 rounded-2xl bg-gradient-to-br from-indigo-50 to-white dark:from-indigo-900/10 dark:to-gray-700 text-center hover:shadow-xl transition-all duration-300">
            <div class="w-16 h-16 mx-auto mb-4 bg-indigo-100 dark:bg-indigo-900/30 rounded-full flex items-center justify-center">
              <i class="fas fa-user-tie text-indigo-500 dark:text-indigo-400 text-2xl"></i>
            </div>
            <h3 class="font-bold text-xl text-gray-900 dark:text-white mb-2">Professional</h3>
            <p class="text-gray-600 dark:text-gray-300">Tim ahli berpengalaman</p>
          </div>
          <div class="p-8 border-2 border-gray-200 dark:border-gray-600 rounded-2xl bg-gradient-to-br from-green-50 to-white dark:from-green-900/10 dark:to-gray-700 text-center hover:shadow-xl transition-all duration-300">
            <div class="w-16 h-16 mx-auto mb-4 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
              <i class="fas fa-shield-alt text-green-500 dark:text-green-400 text-2xl"></i>
            </div>
            <h3 class="font-bold text-xl text-gray-900 dark:text-white mb-2">Safety</h3>
            <p class="text-gray-600 dark:text-gray-300">Standar keamanan tinggi</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Services & Pricing -->
    <section id="services" class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between mb-8">
        <div>
          <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Our Services</h2>
          <p class="text-gray-600 dark:text-gray-400 mt-2">Pilih layanan terbaik untuk hewan kesayangan Anda</p>
        </div>
        <span id="userServicesStatus" class="text-sm text-gray-600 dark:text-gray-400"></span>
      </div>
      <div id="servicesGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"></div>
    </section>

    <section id="pricing" class="bg-white dark:bg-gray-800 py-16 shadow-inner transition-colors duration-300">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Pricing Plans</h2>
          <p class="text-gray-600 dark:text-gray-300">Harga terjangkau dengan kualitas terbaik</p>
        </div>
        <div id="pricingGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"></div>
      </div>
    </section>

    <!-- Booking (visible after login) -->
    <section id="booking" class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8 hidden">
      <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">My Booking Portal</h2>
        <p class="text-gray-600 dark:text-gray-300">Kelola dan buat appointment untuk hewan kesayangan Anda</p>
      </div>
      <div class="grid md:grid-cols-2 gap-8">
        <div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-gray-200 dark:border-gray-600 p-8 shadow-xl transition-colors duration-300">
          <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mr-4">
              <i class="fas fa-calendar-plus text-green-600 dark:text-green-400 text-xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Booking Layanan</h3>
          </div>
          <form id="userBookingForm" class="space-y-4">
            <div>
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 block"><i class="fas fa-paw mr-1"></i> Pilih Hewan</label>
              <select name="pet_uuid" id="bookingPetSelect" class="w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                <option value="">— Pilih hewan milik Anda —</option>
              </select>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 block"><i class="fas fa-concierge-bell mr-1"></i> Pilih Layanan</label>
              <select name="service" id="bookingServiceSelect" class="w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition" required></select>
            </div>
            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 block"><i class="fas fa-calendar mr-1"></i> Tanggal</label>
                <input type="date" id="bookingDate" name="scheduled_date" class="w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition" required>
              </div>
              <div>
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 block"><i class="fas fa-clock mr-1"></i> Jam</label>
                <input type="time" id="bookingTime" name="scheduled_time" class="w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition" required>
                <p id="timeWarning" class="hidden text-xs text-red-600 dark:text-red-400 mt-1"><i class="fas fa-exclamation-circle mr-1"></i>Jam yang dipilih sudah terlewati</p>
              </div>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 block"><i class="fas fa-note-sticky mr-1"></i> Catatan (opsional)</label>
              <textarea name="notes" class="w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition" rows="3" placeholder="Tambahkan catatan khusus..."></textarea>
            </div>
            <button class="w-full bg-gradient-to-r from-green-600 to-green-500 dark:from-green-500 dark:to-green-400 text-white px-6 py-3 rounded-lg hover:from-green-700 hover:to-green-600 transition shadow-lg font-semibold">
              <i class="fas fa-check-circle mr-2"></i> Submit Booking
            </button>
            <p class="text-xs text-gray-500 dark:text-gray-400 text-center"><i class="fas fa-lock mr-1"></i> Login diperlukan</p>
          </form>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-gray-200 dark:border-gray-600 p-8 shadow-xl transition-colors duration-300">
          <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center mr-4">
              <i class="fas fa-history text-purple-600 dark:text-purple-400 text-xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Riwayat Booking</h3>
          </div>
          <div id="userAppointments" class="space-y-3 max-h-[500px] overflow-y-auto"></div>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="bg-white dark:bg-gray-800 py-16 shadow-inner transition-colors duration-300">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
          <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Testimonials</h2>
          <p class="text-gray-600 dark:text-gray-300">Apa kata mereka tentang layanan kami</p>
        </div>
        <div class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 rounded-2xl p-8 border-2 border-indigo-200 dark:border-indigo-700">
          <p class="text-gray-600 dark:text-gray-300 text-center">
            <i class="fas fa-quote-left text-indigo-400 mr-2"></i>
            Login dan selesaikan transaksi untuk memberikan testimoni
            <i class="fas fa-quote-right text-indigo-400 ml-2"></i>
          </p>
        </div>
      </div>
    </section>

    <!-- Our Team Section by Role -->
    <section id="ourTeam" class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Our Team</h2>
        <p class="text-gray-600 dark:text-gray-400">Tim dokter hewan dan groomer profesional</p>
      </div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Veterinarian -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-gray-200 dark:border-gray-600 p-8 shadow-lg hover:shadow-2xl transition-all duration-300 text-center">
          <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/30 dark:to-indigo-900/30 rounded-full flex items-center justify-center">
            <i class="fas fa-user-md text-blue-600 dark:text-blue-400 text-4xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Veterinarian</h3>
          <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Dokter Hewan</p>
          <a href="/team/role/dokter-hewan" class="inline-block w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition shadow-md font-medium">
            <i class="fas fa-users mr-2"></i>Lihat Tim
          </a>
        </div>

        <!-- Groomer -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-gray-200 dark:border-gray-600 p-8 shadow-lg hover:shadow-2xl transition-all duration-300 text-center">
          <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-purple-100 to-pink-100 dark:from-purple-900/30 dark:to-pink-900/30 rounded-full flex items-center justify-center">
            <i class="fas fa-cut text-purple-600 dark:text-purple-400 text-4xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Groomer</h3>
          <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Pet Groomer</p>
          <a href="/team/role/groomer" class="inline-block w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-3 rounded-lg hover:from-purple-700 hover:to-pink-700 transition shadow-md font-medium">
            <i class="fas fa-users mr-2"></i>Lihat Tim
          </a>
        </div>

        <!-- Vaccination -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-gray-200 dark:border-gray-600 p-8 shadow-lg hover:shadow-2xl transition-all duration-300 text-center">
          <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-green-100 to-teal-100 dark:from-green-900/30 dark:to-teal-900/30 rounded-full flex items-center justify-center">
            <i class="fas fa-syringe text-green-600 dark:text-green-400 text-4xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Vaccination</h3>
          <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Vaksinasi</p>
          <a href="/team/role/vaksinasi" class="inline-block w-full bg-gradient-to-r from-green-600 to-teal-600 text-white px-6 py-3 rounded-lg hover:from-green-700 hover:to-teal-700 transition shadow-md font-medium">
            <i class="fas fa-users mr-2"></i>Lihat Tim
          </a>
        </div>

        <!-- Care -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-gray-200 dark:border-gray-600 p-8 shadow-lg hover:shadow-2xl transition-all duration-300 text-center">
          <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-red-100 to-pink-100 dark:from-red-900/30 dark:to-pink-900/30 rounded-full flex items-center justify-center">
            <i class="fas fa-heart text-red-600 dark:text-red-400 text-4xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Care</h3>
          <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Perawat Hewan</p>
          <a href="/team/role/perawat-hewan" class="inline-block w-full bg-gradient-to-r from-red-600 to-pink-600 text-white px-6 py-3 rounded-lg hover:from-red-700 hover:to-pink-700 transition shadow-md font-medium">
            <i class="fas fa-users mr-2"></i>Lihat Tim
          </a>
        </div>
      </div>
    </section>

    <section id="contact" class="bg-white dark:bg-gray-800 py-16 shadow-inner transition-colors duration-300">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Contact Us</h2>
          <p class="text-gray-600 dark:text-gray-300">Hubungi kami untuk informasi lebih lanjut</p>
        </div>
        <div class="grid md:grid-cols-2 gap-8">
          <div class="bg-gradient-to-br from-indigo-50 to-white dark:from-indigo-900/20 dark:to-gray-700 rounded-2xl p-8 border-2 border-indigo-200 dark:border-indigo-700 space-y-4">
            <div class="flex items-center">
              <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-map-marker-alt text-indigo-600 dark:text-indigo-400"></i>
              </div>
              <div>
                <p class="font-semibold text-gray-900 dark:text-white">Alamat</p>
                <p class="text-gray-600 dark:text-gray-300">Jl. PetCare No. 1</p>
              </div>
            </div>
            <div class="flex items-center">
              <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mr-4">
                <i class="fab fa-whatsapp text-green-600 dark:text-green-400"></i>
              </div>
              <div>
                <p class="font-semibold text-gray-900 dark:text-white">WhatsApp</p>
                <p class="text-gray-600 dark:text-gray-300">0812-3456-7890</p>
              </div>
            </div>
            <div class="flex items-center">
              <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-envelope text-purple-600 dark:text-purple-400"></i>
              </div>
              <div>
                <p class="font-semibold text-gray-900 dark:text-white">Email</p>
                <p class="text-gray-600 dark:text-gray-300">hello@petcare.com</p>
              </div>
            </div>
            <div class="flex items-center">
              <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/30 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-clock text-yellow-600 dark:text-yellow-400"></i>
              </div>
              <div>
                <p class="font-semibold text-gray-900 dark:text-white">Jam Operasional</p>
                <p class="text-gray-600 dark:text-gray-300">08:00 - 20:00</p>
              </div>
            </div>
          </div>
          <form id="contactForm" class="bg-white dark:bg-gray-700 rounded-2xl p-8 border-2 border-gray-200 dark:border-gray-600 space-y-4 shadow-lg">
            <input class="w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 transition" placeholder="Nama Anda">
            <input class="w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 transition" placeholder="Email Anda">
            <textarea class="w-full border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 transition" rows="4" placeholder="Pesan Anda"></textarea>
            <button class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-500 dark:to-purple-500 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg font-semibold">
              <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan
            </button>
          </form>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 dark:bg-black text-gray-200 dark:text-gray-300 transition-colors duration-300">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid md:grid-cols-3 gap-8">
        <div>
          <div class="flex items-center mb-4">
            <i class="fas fa-paw text-indigo-400 dark:text-indigo-300 text-2xl mr-3"></i>
            <span class="font-bold text-xl text-white">PetCare</span>
          </div>
          <p class="text-sm text-gray-400">Perawatan profesional untuk hewan kesayangan Anda dengan standar keamanan tinggi.</p>
          <div class="flex gap-3 mt-4">
            <a href="#" class="w-10 h-10 bg-gray-800 dark:bg-gray-700 rounded-full flex items-center justify-center hover:bg-indigo-600 transition">
              <i class="fab fa-facebook text-lg"></i>
            </a>
            <a href="#" class="w-10 h-10 bg-gray-800 dark:bg-gray-700 rounded-full flex items-center justify-center hover:bg-pink-600 transition">
              <i class="fab fa-instagram text-lg"></i>
            </a>
            <a href="#" class="w-10 h-10 bg-gray-800 dark:bg-gray-700 rounded-full flex items-center justify-center hover:bg-green-600 transition">
              <i class="fab fa-whatsapp text-lg"></i>
            </a>
          </div>
        </div>
        <div>
          <h4 class="font-semibold text-white mb-4">Quick Links</h4>
          <div class="space-y-2 text-sm">
            <a href="#home" class="block hover:text-indigo-400 transition"><i class="fas fa-angle-right mr-1"></i> Home</a>
            <a href="#services" class="block hover:text-indigo-400 transition"><i class="fas fa-angle-right mr-1"></i> Services</a>
            <a href="#pricing" class="block hover:text-indigo-400 transition"><i class="fas fa-angle-right mr-1"></i> Pricing</a>
            <a href="#contact" class="block hover:text-indigo-400 transition"><i class="fas fa-angle-right mr-1"></i> Contact</a>
            <a href="/login" class="block hover:text-indigo-400 transition"><i class="fas fa-angle-right mr-1"></i> Login</a>
          </div>
        </div>
        <div>
          <h4 class="font-semibold text-white mb-4">Newsletter</h4>
          <p class="text-sm text-gray-400 mb-3">Dapatkan informasi terbaru tentang layanan kami</p>
          <div class="flex">
            <input type="email" placeholder="Your email" class="flex-1 px-4 py-2 rounded-l-lg bg-gray-800 dark:bg-gray-700 border border-gray-700 dark:border-gray-600 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button class="bg-indigo-600 dark:bg-indigo-500 px-4 py-2 rounded-r-lg hover:bg-indigo-700 dark:hover:bg-indigo-600 transition">
              <i class="fas fa-paper-plane"></i>
            </button>
          </div>
        </div>
      </div>
      <div class="border-t border-gray-800 dark:border-gray-700 py-6 text-center">
        <p class="text-sm text-gray-400">
          © {{ date('Y') }} PetCare. All rights reserved. Made with <i class="fas fa-heart text-red-500"></i> for your pets
        </p>
      </div>
    </footer>
  </body>
</html>
