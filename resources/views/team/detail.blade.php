<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Team Member - PetCare</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  @vite(['resources/css/app.css', 'resources/js/team-detail.js'])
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
          <button id="themeToggle" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition">
            <i class="fas fa-moon dark:hidden"></i>
            <i class="fas fa-sun hidden dark:inline"></i>
          </button>
        </div>
      </div>
    </div>
  </nav>

  <!-- Loading State -->
  <div id="loadingState" class="max-w-5xl mx-auto px-4 py-16">
    <div class="text-center">
      <i class="fas fa-spinner fa-spin text-4xl text-indigo-600 mb-4"></i>
      <p class="text-gray-600 dark:text-gray-400">Memuat profil...</p>
    </div>
  </div>

  <!-- Error State -->
  <div id="errorState" class="max-w-5xl mx-auto px-4 py-16 hidden">
    <div class="bg-red-50 dark:bg-red-900/20 border-2 border-red-200 dark:border-red-800 rounded-2xl p-8 text-center">
      <i class="fas fa-exclamation-circle text-5xl text-red-600 dark:text-red-400 mb-4"></i>
      <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Profil Tidak Ditemukan</h2>
      <p class="text-gray-600 dark:text-gray-400 mb-6">Maaf, anggota tim yang Anda cari tidak tersedia.</p>
      <a href="/user/dashboard#ourTeam" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Our Team
      </a>
    </div>
  </div>

  <!-- Team Member Detail Content -->
  <div id="teamDetail" class="max-w-5xl mx-auto px-4 py-12 hidden">
    <!-- Breadcrumb -->
    <nav class="mb-8">
      <ol class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
        <li><a href="/" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">Home</a></li>
        <li><i class="fas fa-chevron-right text-xs"></i></li>
        <li><a href="/user/dashboard#ourTeam" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">Our Team</a></li>
        <li><i class="fas fa-chevron-right text-xs"></i></li>
        <li class="text-gray-900 dark:text-white font-medium" id="breadcrumbName">...</li>
      </ol>
    </nav>

    <!-- Profile Header -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden mb-8 border-2 border-gray-200 dark:border-gray-600">
      <div id="headerGradient" class="h-32 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
      <div class="px-8 pb-8">
        <div class="flex flex-col md:flex-row gap-6 -mt-16">
          <div class="relative">
            <img id="memberPhoto" src="/images/default-avatar.png" alt="Team Member" class="w-32 h-32 md:w-40 md:h-40 rounded-full object-cover border-6 border-white dark:border-gray-800 shadow-xl" onerror="this.src='/images/default-avatar.png'">
            <div id="roleIcon" class="absolute bottom-2 right-2 w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center border-4 border-white dark:border-gray-800 shadow-lg">
              <i class="fas fa-user text-white text-lg"></i>
            </div>
          </div>
          <div class="flex-1 mt-4 md:mt-16">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
              <div>
                <h1 id="memberName" class="text-3xl font-bold text-gray-900 dark:text-white mb-2">...</h1>
                <div id="memberRole" class="text-lg font-medium bg-gradient-to-r from-blue-500 to-indigo-600 bg-clip-text text-transparent mb-3">...</div>
                <div class="flex flex-wrap gap-3 text-sm text-gray-600 dark:text-gray-400">
                  <span id="memberSpecialization" class="hidden"><i class="fas fa-star text-yellow-500 mr-1"></i><span id="specializationText">...</span></span>
                  <span id="memberExperience" class="hidden"><i class="fas fa-clock mr-1"></i><span id="experienceText">...</span> tahun pengalaman</span>
                </div>
              </div>
              <div id="memberStatus" class="inline-block"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bio Section -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 mb-8 border-2 border-gray-200 dark:border-gray-600">
      <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
        <i class="fas fa-user-circle text-indigo-600 dark:text-indigo-400"></i>
        Tentang Saya
      </h2>
      <div id="memberBio" class="text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line">
        ...
      </div>
    </div>

    <!-- Expertise & Qualifications -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 mb-8 border-2 border-gray-200 dark:border-gray-600">
      <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
        <i class="fas fa-award text-yellow-600 dark:text-yellow-400"></i>
        Keahlian & Kualifikasi
      </h2>
      <div class="grid md:grid-cols-2 gap-4">
        <div class="flex items-start gap-3">
          <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-certificate text-blue-600 dark:text-blue-400"></i>
          </div>
          <div>
            <div class="font-semibold text-gray-900 dark:text-white">Tersertifikasi</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Memiliki sertifikasi profesional</div>
          </div>
        </div>
        <div class="flex items-start gap-3">
          <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-heart text-green-600 dark:text-green-400"></i>
          </div>
          <div>
            <div class="font-semibold text-gray-900 dark:text-white">Penuh Perhatian</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Peduli dengan hewan kesayangan Anda</div>
          </div>
        </div>
        <div class="flex items-start gap-3">
          <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-graduation-cap text-purple-600 dark:text-purple-400"></i>
          </div>
          <div>
            <div class="font-semibold text-gray-900 dark:text-white">Berpengalaman</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Track record yang terbukti</div>
          </div>
        </div>
        <div class="flex items-start gap-3">
          <div class="w-10 h-10 bg-orange-100 dark:bg-orange-900/30 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-hands-helping text-orange-600 dark:text-orange-400"></i>
          </div>
          <div>
            <div class="font-semibold text-gray-900 dark:text-white">Ramah & Profesional</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Pelayanan terbaik untuk Anda</div>
          </div>
        </div>
      </div>
    </div>

    <!-- CTA Section -->
    <div id="ctaSection" class="bg-gradient-to-r rounded-2xl shadow-xl p-8 text-center text-white">
      <h2 class="text-2xl font-bold mb-2">Tertarik Menggunakan Layanan Kami?</h2>
      <p class="mb-6 opacity-90">Booking sekarang dan dapatkan perawatan terbaik dari tim profesional kami</p>
      <div class="flex gap-4 justify-center flex-wrap">
        <a href="/user/dashboard#booking" class="bg-white text-indigo-600 px-8 py-3 rounded-lg hover:bg-gray-100 transition shadow-lg font-semibold">
          <i class="fas fa-calendar-plus mr-2"></i> Book Sekarang
        </a>
        <a href="/user/dashboard#ourTeam" class="bg-white/20 backdrop-blur text-white px-8 py-3 rounded-lg hover:bg-white/30 transition shadow-lg font-semibold">
          <i class="fas fa-users mr-2"></i> Lihat Tim Lainnya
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
    window.TEAM_UUID = '{{ $uuid }}';
    window.TEAM_SLUG = '{{ $slug }}';
  </script>
</body>
</html>
