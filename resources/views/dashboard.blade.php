<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Petcare Dashboard</title>
    @vite(['resources/css/app.css','resources/js/dashboard.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  </head>
  <body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <i class="fas fa-paw text-blue-600 text-2xl mr-3"></i>
            <span class="text-xl font-bold text-gray-900">Petcare</span>
            <span class="ml-2 px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">Dashboard</span>
          </div>
          <div class="flex items-center gap-4">
            <a href="/" class="text-gray-600 hover:text-gray-900 transition"><i class="fas fa-home mr-1"></i> Home</a>
            <button id="logoutBtn" class="bg-gradient-to-r from-red-500 to-red-600 text-white px-4 py-2 rounded-lg hover:from-red-600 hover:to-red-700 transition">
              <i class="fas fa-sign-out-alt mr-1"></i> Logout
            </button>
          </div>
        </div>
      </div>
    </nav>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

      <!-- Hero Section -->
      <section class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-8 mb-8 text-white">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-3xl font-bold mb-2"><i class="fas fa-heart mr-2"></i> <span id="welcomeMessage">Welcome to Petcare Dashboard</span></h1>
            <p class="text-blue-100 text-lg">Manage your pets and appointments with ease. All operations are secured with JWT authentication.</p>
            <div class="mt-4 flex gap-3">
              <div class="bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2">
                <i class="fas fa-shield-alt mr-2"></i> JWT Protected
              </div>
              <div class="bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2">
                <i class="fas fa-database mr-2"></i> Real-time CRUD
              </div>
              <div id="userBadge" class="bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2">
                <i class="fas fa-user mr-2"></i> <span id="userName">Loading...</span>
              </div>
            </div>
          </div>
          <div class="hidden md:block">
            <i class="fas fa-dog text-8xl opacity-20"></i>
          </div>
        </div>
      </section>

      <section class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100">
        <div class="mb-6">
          <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
              <div class="bg-gradient-to-br from-blue-500 to-blue-600 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-paw text-white text-xl"></i>
              </div>
              <div>
                <h2 class="text-2xl font-bold text-gray-900">Pets Management</h2>
                <p class="text-sm text-gray-500">Create and manage your pet records</p>
              </div>
            </div>
            <button id="loadPets" class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white px-4 py-2 rounded-lg hover:from-indigo-600 hover:to-indigo-700 transition shadow-md">
              <i class="fas fa-sync-alt mr-1"></i> Reload
            </button>
          </div>

          <!-- Filter & Controls Row -->
          <div class="bg-gray-50 rounded-lg p-4 space-y-3">
            <div class="flex items-center justify-between flex-wrap gap-3">
              <div class="flex items-center gap-3 flex-wrap">
                <div class="flex items-center gap-2">
                  <i class="fas fa-search text-gray-400"></i>
                  <input id="petsSearch" class="rounded-lg border border-gray-300 px-3 py-2 text-sm w-64 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Search pets..." />
                </div>
                <div class="h-6 w-px bg-gray-300"></div>
                <div class="flex items-center gap-2">
                  <label for="petsSortBy" class="text-sm font-medium text-gray-600">Sort by</label>
                  <select id="petsSortBy" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="id" selected>ID</option>
                    <option value="name">Name</option>
                    <option value="species">Species</option>
                    <option value="owner_name">Owner</option>
                    <option value="status">Status</option>
                    <option value="created_at">Created</option>
                  </select>
                  <select id="petsOrderBy" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="asc">↑ Asc</option>
                    <option value="desc" selected>↓ Desc</option>
                  </select>
                </div>
              </div>
              <div class="flex items-center gap-3">
                <span id="petsStatus" class="text-sm text-gray-600 font-medium"></span>
              </div>
            </div>

            <!-- Pagination Row -->
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <label for="petsPerPage" class="text-sm font-medium text-gray-600">Show</label>
                <select id="petsPerPage" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                  <option value="5" selected>5</option>
                  <option value="25">25</option>
                  <option value="50">50</option>
                </select>
                <span class="text-sm text-gray-600">per page</span>
              </div>
              <div class="flex items-center gap-2">
                <button id="petsPrev" class="bg-white border border-gray-300 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-50 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed" title="Previous page">
                  <i class="fas fa-chevron-left"></i>
                </button>
                <span id="petsPageInfo" class="text-sm font-medium text-gray-700 px-3">Page 1/1</span>
                <button id="petsNext" class="bg-white border border-gray-300 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-50 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed" title="Next page">
                  <i class="fas fa-chevron-right"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="bg-gradient-to-br from-blue-50 to-white rounded-xl p-6 border border-blue-100 shadow-sm">
            <h3 class="text-lg font-semibold mb-4 flex items-center text-gray-900">
              <i class="fas fa-plus-circle text-green-600 mr-2"></i> Create New Pet
            </h3>
            <form id="createPetForm" class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pet Name</label>
                <input class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" name="name" placeholder="e.g., Fluffy" required />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Species</label>
                <select class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" name="species" required>
                  <option value="cat">🐱 Cat</option>
                  <option value="dog">🐶 Dog</option>
                  <option value="bird">🐦 Bird</option>
                  <option value="other">🐾 Other</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Owner Name (Optional)</label>
                <input class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" name="owner_name" placeholder="e.g., John Doe" />
              </div>
              <button class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-lg hover:from-green-600 hover:to-green-700 transition shadow-md font-medium">
                <i class="fas fa-save mr-2"></i> Create Pet
              </button>
              <p class="text-xs text-gray-500 flex items-center"><i class="fas fa-lock mr-1"></i> JWT Authentication Required</p>
            </form>
          </div>

          <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200 rounded-t-xl">
              <h3 class="font-semibold text-gray-900 flex items-center">
                <i class="fas fa-list text-blue-600 mr-2"></i> All Pets
              </h3>
            </div>
            <div class="overflow-x-auto">
              <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                  <tr class="text-left text-gray-700">
                    <th class="py-3 px-4 font-semibold w-16 text-center">No</th>
                    <th class="py-3 px-4 font-semibold admin-only-column hidden text-xs">UUID</th>
                    <th class="py-3 px-4 font-semibold">Name</th>
                    <th class="py-3 px-4 font-semibold">Species</th>
                    <th class="py-3 px-4 font-semibold">Owner</th>
                    <th class="py-3 px-4 font-semibold">Status</th>
                    <th class="py-3 px-4 font-semibold text-center">Actions</th>
                  </tr>
                </thead>
                <tbody id="petsTableBody" class="divide-y divide-gray-100"></tbody>
              </table>
            </div>
          </div>
        </div>
      </section>

      <section class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="mb-6">
          <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
              <div class="bg-gradient-to-br from-purple-500 to-purple-600 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-calendar-check text-white text-xl"></i>
              </div>
              <div>
                <h2 class="text-2xl font-bold text-gray-900">Appointments Management</h2>
                <p class="text-sm text-gray-500">View and manage all pet appointments</p>
              </div>
            </div>
            <button id="loadAppointments" class="bg-gradient-to-r from-purple-500 to-purple-600 text-white px-4 py-2 rounded-lg hover:from-purple-600 hover:to-purple-700 transition shadow-md">
              <i class="fas fa-sync-alt mr-1"></i> Reload
            </button>
          </div>

          <!-- Filter & Controls Row -->
          <div class="bg-gray-50 rounded-lg p-4 space-y-3">
            <div class="flex items-center justify-between flex-wrap gap-3">
              <div class="flex items-center gap-3 flex-wrap">
                <div class="flex items-center gap-2">
                  <i class="fas fa-search text-gray-400"></i>
                  <input id="appointmentsSearch" class="rounded-lg border border-gray-300 px-3 py-2 text-sm w-64 focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Search appointments..." />
                </div>
                <div class="h-6 w-px bg-gray-300"></div>
                <div class="flex items-center gap-2">
                  <label for="appointmentsSortBy" class="text-sm font-medium text-gray-600">Sort by</label>
                  <select id="appointmentsSortBy" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="id" selected>ID</option>
                    <option value="service">Service</option>
                    <option value="price">Price</option>
                    <option value="scheduled_at">Scheduled</option>
                    <option value="status">Status</option>
                    <option value="created_at">Created</option>
                  </select>
                  <select id="appointmentsOrderBy" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="asc">↑ Asc</option>
                    <option value="desc" selected>↓ Desc</option>
                  </select>
                </div>
              </div>
              <div class="flex items-center gap-3">
                <span id="appointmentsStatus" class="text-sm text-gray-600 font-medium"></span>
              </div>
            </div>

            <!-- Pagination Row -->
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <label for="appointmentsPerPage" class="text-sm font-medium text-gray-600">Show</label>
                <select id="appointmentsPerPage" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                  <option value="5" selected>5</option>
                  <option value="25">25</option>
                  <option value="50">50</option>
                </select>
                <span class="text-sm text-gray-600">per page</span>
              </div>
              <div class="flex items-center gap-2">
                <button id="appointmentsPrev" class="bg-white border border-gray-300 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-50 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed" title="Previous page">
                  <i class="fas fa-chevron-left"></i>
                </button>
                <span id="appointmentsPageInfo" class="text-sm font-medium text-gray-700 px-3">Page 1/1</span>
                <button id="appointmentsNext" class="bg-white border border-gray-300 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-50 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed" title="Next page">
                  <i class="fas fa-chevron-right"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 bg-gradient-to-r from-purple-50 to-indigo-50 border-b border-gray-200 rounded-t-xl">
              <h3 class="font-semibold text-gray-900 flex items-center">
                <i class="fas fa-list text-purple-600 mr-2"></i> All Appointments
              </h3>
            </div>
            <div class="overflow-x-auto">
              <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                  <tr class="text-left text-gray-700">
                    <th class="py-3 px-4 font-semibold w-16 text-center">No</th>
                    <th class="py-3 px-4 font-semibold admin-only-column hidden text-xs">UUID</th>
                    <th class="py-3 px-4 font-semibold">Service</th>
                    <th class="py-3 px-4 font-semibold">Price</th>
                    <th class="py-3 px-4 font-semibold">Scheduled</th>
                    <th class="py-3 px-4 font-semibold">Status</th>
                    <th class="py-3 px-4 font-semibold">Pet</th>
                    <th class="py-3 px-4 font-semibold">User</th>
                    <th class="py-3 px-4 font-semibold">Notes</th>
                    <th class="py-3 px-4 font-semibold text-center">Actions</th>
                  </tr>
                </thead>
                <tbody id="appointmentsTableBody" class="divide-y divide-gray-100"></tbody>
              </table>
            </div>
          </div>
        </div>
      </section>

      <!-- Services Management (Admin Only) -->
      <section id="servicesSection" class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hidden">
        <div class="mb-6">
          <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
              <div class="bg-gradient-to-br from-orange-500 to-orange-600 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-cogs text-white text-xl"></i>
              </div>
              <div>
                <h2 class="text-2xl font-bold text-gray-900">Services Management</h2>
                <p class="text-sm text-gray-500"><i class="fas fa-crown text-yellow-500 mr-1"></i> Admin Only - Manage service offerings</p>
              </div>
            </div>
            <button id="loadServices" class="bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-2 rounded-lg hover:from-orange-600 hover:to-orange-700 transition shadow-md">
              <i class="fas fa-sync-alt mr-1"></i> Reload
            </button>
          </div>

          <!-- Filter & Controls Row -->
          <div class="bg-gray-50 rounded-lg p-4 space-y-3">
            <div class="flex items-center justify-between flex-wrap gap-3">
              <div class="flex items-center gap-3 flex-wrap">
                <div class="flex items-center gap-2">
                  <i class="fas fa-search text-gray-400"></i>
                  <input id="servicesSearch" class="rounded-lg border border-gray-300 px-3 py-2 text-sm w-64 focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="Search services..." />
                </div>
                <div class="h-6 w-px bg-gray-300"></div>
                <div class="flex items-center gap-2">
                  <label for="servicesSortBy" class="text-sm font-medium text-gray-600">Sort by</label>
                  <select id="servicesSortBy" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    <option value="id" selected>ID</option>
                    <option value="name">Name</option>
                    <option value="price">Price</option>
                    <option value="status">Status</option>
                    <option value="created_at">Created</option>
                  </select>
                  <select id="servicesOrderBy" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    <option value="asc">↑ Asc</option>
                    <option value="desc" selected>↓ Desc</option>
                  </select>
                </div>
              </div>
              <div class="flex items-center gap-3">
                <span id="servicesStatus" class="text-sm text-gray-600 font-medium"></span>
              </div>
            </div>

            <!-- Pagination Row -->
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <label for="servicesPerPage" class="text-sm font-medium text-gray-600">Show</label>
                <select id="servicesPerPage" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                  <option value="5" selected>5</option>
                  <option value="25">25</option>
                  <option value="50">50</option>
                </select>
                <span class="text-sm text-gray-600">per page</span>
              </div>
              <div class="flex items-center gap-2">
                <button id="servicesPrev" class="bg-white border border-gray-300 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-50 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed" title="Previous page">
                  <i class="fas fa-chevron-left"></i>
                </button>
                <span id="servicesPageInfo" class="text-sm font-medium text-gray-700 px-3">Page 1/1</span>
                <button id="servicesNext" class="bg-white border border-gray-300 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-50 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed" title="Next page">
                  <i class="fas fa-chevron-right"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="bg-gradient-to-br from-orange-50 to-white rounded-xl p-6 border border-orange-100 shadow-sm">
            <h3 class="text-lg font-semibold mb-4 flex items-center text-gray-900">
              <i class="fas fa-plus-circle text-green-600 mr-2"></i> Create New Service
            </h3>
            <form id="createServiceForm" class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Service Name</label>
                <input class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition" name="name" placeholder="e.g., Grooming" required />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition" name="description" placeholder="Service details..." rows="2"></textarea>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (Rp)</label>
                <input class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition" name="price" type="number" placeholder="45000" required />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition" name="status">
                  <option value="active">✅ Active</option>
                  <option value="inactive">❌ Inactive</option>
                </select>
              </div>
              <button class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-lg hover:from-green-600 hover:to-green-700 transition shadow-md font-medium">
                <i class="fas fa-save mr-2"></i> Create Service
              </button>
            </form>
          </div>

          <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 bg-gradient-to-r from-orange-50 to-yellow-50 border-b border-gray-200 rounded-t-xl">
              <h3 class="font-semibold text-gray-900 flex items-center">
                <i class="fas fa-list text-orange-600 mr-2"></i> All Services
              </h3>
            </div>
            <div class="overflow-x-auto">
              <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                  <tr class="text-left text-gray-700">
                    <th class="py-3 px-4 font-semibold w-16 text-center">No</th>
                    <th class="py-3 px-4 font-semibold">Service</th>
                    <th class="py-3 px-4 font-semibold">Price</th>
                    <th class="py-3 px-4 font-semibold">Status</th>
                    <th class="py-3 px-4 font-semibold text-center">Actions</th>
                  </tr>
                </thead>
                <tbody id="servicesTableBody" class="divide-y divide-gray-100"></tbody>
              </table>
            </div>
          </div>
        </div>
      </section>

      <!-- Team Management (Admin Only) -->
      <section id="teamsSection" class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hidden">
        <div class="mb-6">
          <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
              <div class="bg-gradient-to-br from-blue-500 to-blue-600 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-users text-white text-xl"></i>
              </div>
              <div>
                <h2 class="text-2xl font-bold text-gray-900">Team Management</h2>
                <p class="text-sm text-gray-500"><i class="fas fa-crown text-yellow-500 mr-1"></i> Admin Only - Manage team members</p>
              </div>
            </div>
            <button id="loadTeams" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2 rounded-lg hover:from-blue-600 hover:to-blue-700 transition shadow-md">
              <i class="fas fa-sync-alt mr-1"></i> Reload
            </button>
          </div>

          <!-- Filter & Controls Row -->
          <div class="bg-gray-50 rounded-lg p-4 space-y-3">
            <div class="flex items-center justify-between flex-wrap gap-3">
              <div class="flex items-center gap-3 flex-wrap">
                <div class="flex items-center gap-2">
                  <i class="fas fa-search text-gray-400"></i>
                  <input id="teamsSearch" class="rounded-lg border border-gray-300 px-3 py-2 text-sm w-64 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Search team members..." />
                </div>
                <div class="h-6 w-px bg-gray-300"></div>
                <div class="flex items-center gap-2">
                  <label for="teamsSortBy" class="text-sm font-medium text-gray-600">Sort by</label>
                  <select id="teamsSortBy" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="id" selected>ID</option>
                    <option value="name">Name</option>
                    <option value="role">Role</option>
                    <option value="created_at">Created</option>
                  </select>
                  <select id="teamsOrderBy" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="asc">↑ Asc</option>
                    <option value="desc" selected>↓ Desc</option>
                  </select>
                </div>
              </div>
              <div class="flex items-center gap-3">
                <span id="teamsStatus" class="text-sm text-gray-600 font-medium"></span>
              </div>
            </div>

            <!-- Pagination Row -->
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <label for="teamsPerPage" class="text-sm font-medium text-gray-600">Show</label>
                <select id="teamsPerPage" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                  <option value="5" selected>5</option>
                  <option value="25">25</option>
                  <option value="50">50</option>
                </select>
                <span class="text-sm text-gray-600">per page</span>
              </div>
              <div class="flex items-center gap-2">
                <button id="teamsPrev" class="bg-white border border-gray-300 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-50 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed" title="Previous page">
                  <i class="fas fa-chevron-left"></i>
                </button>
                <span id="teamsPageInfo" class="text-sm font-medium text-gray-700 px-3">Page 1/1</span>
                <button id="teamsNext" class="bg-white border border-gray-300 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-50 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed" title="Next page">
                  <i class="fas fa-chevron-right"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="bg-gradient-to-br from-blue-50 to-white rounded-xl p-6 border border-blue-100 shadow-sm">
            <h3 class="text-lg font-semibold mb-4 flex items-center text-gray-900">
              <i class="fas fa-user-plus text-green-600 mr-2"></i> Add Team Member
            </h3>
            <form id="createTeamForm" class="space-y-4" enctype="multipart/form-data">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" name="name" placeholder="e.g., Dr. John Doe" required />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" name="role" required>
                  <option value="">-- Pilih Role --</option>
                  <option value="dokter_hewan">Dokter Hewan</option>
                  <option value="groomer">Groomer</option>
                  <option value="vaksinasi">Vaksinasi</option>
                  <option value="perawat_hewan">Perawat Hewan</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Photo</label>
                <input type="file" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm" name="photo" accept="image/*" />
                <p class="mt-1 text-xs text-gray-500">Max 5MB (JPG, PNG, GIF)</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                <textarea class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" name="bio" placeholder="Short bio..." rows="2"></textarea>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Specialization</label>
                <input class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" name="specialization" placeholder="e.g., Spesialis Kucing" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Experience (years)</label>
                <input type="number" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" name="experience_years" placeholder="0" min="0" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" name="status">
                  <option value="active">✅ Active</option>
                  <option value="inactive">❌ Inactive</option>
                </select>
              </div>
              <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-lg hover:from-green-600 hover:to-green-700 transition shadow-md font-medium">
                <i class="fas fa-save mr-2"></i> Add Team Member
              </button>
            </form>
          </div>

          <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200 rounded-t-xl">
              <h3 class="font-semibold text-gray-900 flex items-center">
                <i class="fas fa-users text-blue-600 mr-2"></i> All Team Members
              </h3>
            </div>
            <div class="overflow-x-auto">
              <table class="min-w-full text-sm">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                  <tr class="text-left text-gray-700">
                    <th class="py-3 px-4 font-semibold w-16 text-center">No</th>
                    <th class="py-3 px-4 font-semibold">Photo</th>
                    <th class="py-3 px-4 font-semibold">Name</th>
                    <th class="py-3 px-4 font-semibold">Role</th>
                    <th class="py-3 px-4 font-semibold">Status</th>
                    <th class="py-3 px-4 font-semibold text-center">Actions</th>
                  </tr>
                </thead>
                <tbody id="teamsTableBody" class="divide-y divide-gray-100"></tbody>
              </table>
            </div>
          </div>
        </div>
      </section>
    </div>
  </body>
</html>
