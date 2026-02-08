<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Team - PetCare</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  @vite(['resources/css/app.css', 'resources/js/team-by-role.js'])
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

  <!-- Content -->
  <div class="max-w-7xl mx-auto px-4 py-12">
    <!-- Breadcrumb -->
    <nav class="mb-8">
      <ol class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
        <li><a href="/" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">Home</a></li>
        <li><i class="fas fa-chevron-right text-xs"></i></li>
        <li><a href="/user/dashboard#ourTeam" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">Our Team</a></li>
        <li><i class="fas fa-chevron-right text-xs"></i></li>
        <li class="text-gray-900 dark:text-white font-medium" id="breadcrumbRole">...</li>
      </ol>
    </nav>

    <!-- Header -->
    <div id="roleHeader" class="text-center mb-12">
      <div id="roleIcon" class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center"></div>
      <h1 id="roleTitle" class="text-4xl font-bold text-gray-900 dark:text-white mb-2">...</h1>
      <p id="roleDescription" class="text-gray-600 dark:text-gray-400">...</p>
    </div>

    <!-- Loading State -->
    <div id="loadingState" class="text-center py-16">
      <i class="fas fa-spinner fa-spin text-4xl text-indigo-600 mb-4"></i>
      <p class="text-gray-600 dark:text-gray-400">Memuat tim...</p>
    </div>

    <!-- Team Grid -->
    <div id="teamGrid" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 hidden"></div>

    <!-- Empty State -->
    <div id="emptyState" class="text-center py-16 hidden">
      <i class="fas fa-users text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
      <p class="text-gray-600 dark:text-gray-400 text-lg">Belum ada anggota tim untuk kategori ini.</p>
      <a href="/user/dashboard#ourTeam" class="inline-block mt-6 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
        <i class="fas fa-arrow-left mr-2"></i> Kembali
      </a>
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
    // Pass role to JS
    window.TEAM_ROLE = '{{ $role }}';
    console.log('Window TEAM_ROLE set to:', window.TEAM_ROLE);
  </script>
</body>
</html>
