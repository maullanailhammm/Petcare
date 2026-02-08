<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Layanan - PetCare</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  @vite(['resources/css/app.css', 'resources/js/service-detail.js'])
</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
  <!-- Navigation -->
  <nav class="bg-white dark:bg-gray-800 shadow-lg sticky top-0 z-50 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center">
            <i class="fas fa-paw text-white"></i>
          </div>
          <a href="/" class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">PetCare</a>
        </div>
        <div class="flex items-center gap-4">
          <a href="/" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
            <i class="fas fa-home mr-1"></i> Home
          </a>
          <a href="/user/dashboard" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
            <i class="fas fa-th-large mr-1"></i> Dashboard
          </a>
          <a href="/user/dashboard#booking" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
            <i class="fas fa-calendar-check mr-1"></i> My Bookings
          </a>
          <button id="themeToggle" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition">
            <i class="fas fa-moon dark:hidden"></i>
            <i class="fas fa-sun hidden dark:inline"></i>
          </button>
        </div>
      </div>
    </div>
  </nav>

  <!-- Loading State -->
  <div id="loadingState" class="max-w-4xl mx-auto px-4 py-16">
    <div class="text-center">
      <i class="fas fa-spinner fa-spin text-4xl text-indigo-600 mb-4"></i>
      <p class="text-gray-600 dark:text-gray-400">Memuat detail layanan...</p>
    </div>
  </div>

  <!-- Error State -->
  <div id="errorState" class="max-w-4xl mx-auto px-4 py-16 hidden">
    <div class="bg-red-50 dark:bg-red-900/20 border-2 border-red-200 dark:border-red-800 rounded-2xl p-8 text-center">
      <i class="fas fa-exclamation-circle text-5xl text-red-600 dark:text-red-400 mb-4"></i>
      <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Layanan Tidak Ditemukan</h2>
      <p class="text-gray-600 dark:text-gray-400 mb-6">Maaf, layanan yang Anda cari tidak tersedia.</p>
      <a href="/user/dashboard" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
      </a>
    </div>
  </div>

  <!-- Service Detail Content -->
  <div id="serviceDetail" class="max-w-4xl mx-auto px-4 py-12 hidden">
    <!-- Breadcrumb -->
    <nav class="mb-8">
      <ol class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
        <li><a href="/" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">Home</a></li>
        <li><i class="fas fa-chevron-right text-xs"></i></li>
        <li><a href="/user/dashboard#services" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">Services</a></li>
        <li><i class="fas fa-chevron-right text-xs"></i></li>
        <li class="text-gray-900 dark:text-white font-medium" id="breadcrumbName">...</li>
      </ol>
    </nav>

    <!-- Service Header -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 mb-8 border-2 border-gray-200 dark:border-gray-600 transition-colors duration-300">
      <div class="flex items-start gap-6 flex-col md:flex-row">
        <div id="serviceIcon" class="w-20 h-20 bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 rounded-2xl flex items-center justify-center flex-shrink-0">
          <i class="fas fa-paw text-indigo-600 dark:text-indigo-400 text-4xl"></i>
        </div>
        <div class="flex-1">
          <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
              <h1 id="serviceName" class="text-3xl font-bold text-gray-900 dark:text-white mb-2">...</h1>
              <div id="serviceStatus" class="inline-block"></div>
            </div>
            <div class="text-right">
              <div class="text-sm text-gray-500 dark:text-gray-400">Harga Mulai Dari</div>
              <div id="servicePrice" class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">...</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Service Description -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 mb-8 border-2 border-gray-200 dark:border-gray-600 transition-colors duration-300">
      <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
        <i class="fas fa-info-circle text-indigo-600 dark:text-indigo-400"></i>
        Deskripsi Layanan
      </h2>
      <div id="serviceDescription" class="text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line">
        ...
      </div>
    </div>

    <!-- Service Features -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 mb-8 border-2 border-gray-200 dark:border-gray-600 transition-colors duration-300">
      <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
        <i class="fas fa-check-circle text-green-600 dark:text-green-400"></i>
        Yang Anda Dapatkan
      </h2>
      <div class="grid md:grid-cols-2 gap-4">
        <div class="flex items-start gap-3">
          <div class="w-8 h-8 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
            <i class="fas fa-user-md text-green-600 dark:text-green-400 text-sm"></i>
          </div>
          <div>
            <div class="font-semibold text-gray-900 dark:text-white">Tenaga Profesional</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Ditangani oleh ahli berpengalaman</div>
          </div>
        </div>
        <div class="flex items-start gap-3">
          <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
            <i class="fas fa-shield-alt text-blue-600 dark:text-blue-400 text-sm"></i>
          </div>
          <div>
            <div class="font-semibold text-gray-900 dark:text-white">Jaminan Keamanan</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Protokol kesehatan terjaga</div>
          </div>
        </div>
        <div class="flex items-start gap-3">
          <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
            <i class="fas fa-clock text-purple-600 dark:text-purple-400 text-sm"></i>
          </div>
          <div>
            <div class="font-semibold text-gray-900 dark:text-white">Waktu Fleksibel</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Booking sesuai jadwal Anda</div>
          </div>
        </div>
        <div class="flex items-start gap-3">
          <div class="w-8 h-8 bg-orange-100 dark:bg-orange-900/30 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
            <i class="fas fa-heart text-orange-600 dark:text-orange-400 text-sm"></i>
          </div>
          <div>
            <div class="font-semibold text-gray-900 dark:text-white">Perawatan Terbaik</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Kualitas layanan premium</div>
          </div>
        </div>
      </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-xl p-8 text-center text-white">
      <h2 class="text-2xl font-bold mb-2">Tertarik dengan Layanan Ini?</h2>
      <p class="mb-6 opacity-90">Segera booking dan berikan perawatan terbaik untuk hewan kesayangan Anda</p>
      <div class="flex gap-4 justify-center flex-wrap">
        <button id="bookNowBtn" class="bg-white text-indigo-600 px-8 py-3 rounded-lg hover:bg-gray-100 transition shadow-lg font-semibold">
          <i class="fas fa-calendar-plus mr-2"></i> Booking Layanan Sekarang
        </button>
        <a href="/user/dashboard#services" class="bg-indigo-800 text-white px-8 py-3 rounded-lg hover:bg-indigo-900 transition shadow-lg font-semibold">
          <i class="fas fa-th mr-2"></i> Lihat Layanan Lain
        </a>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-gray-800 dark:bg-gray-950 text-white py-12 mt-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <div class="flex items-center justify-center gap-3 mb-4">
        <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center">
          <i class="fas fa-paw text-white"></i>
        </div>
        <span class="text-2xl font-bold">PetCare</span>
      </div>
      <p class="text-gray-400 mb-4">Perawatan terbaik untuk hewan kesayangan Anda</p>
      <div class="text-sm text-gray-500">
        &copy; 2025 PetCare. All rights reserved.
      </div>
    </div>
  </footer>

  <script>
    // Pass UUID and slug to JS
    window.SERVICE_UUID = '{{ $uuid }}';
    window.SERVICE_SLUG = '{{ $slug }}';
  </script>
</body>
</html>
