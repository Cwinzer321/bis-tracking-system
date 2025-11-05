<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin - Sistem Tracking BIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }
        body {
            overflow: hidden;
        }
        .sidebar-fixed {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .header-fixed {
            position: fixed;
            top: 0;
            right: 0;
            left: 256px;
            z-index: 10;
        }
        .main-content-scrollable {
            margin-left: 256px;
            margin-top: 73px;
            height: calc(100vh - 73px);
            overflow-y: auto;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div id="sidebar" class="bg-white shadow-lg sidebar-transition w-64 sidebar-fixed">
            <div class="p-4">
                <div class="flex items-center mb-6">
                    <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center mr-2">
                        <span class="text-white text-lg font-bold">🚌</span>
                    </div>
                    <h1 class="text-lg font-bold text-gray-900">BIS Admin</h1>
                </div>
                
                <nav class="space-y-1">
                    <a href="/admin/dashboard" class="flex items-center px-3 py-2 text-green-700 bg-green-50 border-r-3 border-green-600 rounded-md text-sm font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                        </svg>
                        Dashboard
                    </a>
                    
                    <a href="/admin/map" class="flex items-center px-3 py-2 text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-md transition-colors text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Peta Langsung
                    </a>
                    
                    <a href="/admin/vehicles" class="flex items-center px-3 py-2 text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-md transition-colors text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        Kendaraan
                    </a>
                    
                    <a href="/admin/violations" class="flex items-center px-3 py-2 text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-md transition-colors text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        Pelanggaran
                    </a>
                    
                    <a href="/admin/reports" class="flex items-center px-3 py-2 text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-md transition-colors text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Laporan
                    </a>
                    
                    <a href="/admin/driver-monitoring" class="flex items-center px-3 py-2 text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-md transition-colors text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Monitor Sopir
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 header-fixed w-full">
                <div class="px-4 py-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">Dashboard</h1>
                            <p class="text-xs text-gray-600 mt-0.5">Monitoring sistem tracking bus real-time</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-xs text-gray-600 font-medium">
                                <span id="current-time"></span>
                            </div>
                            <div class="flex items-center space-x-1.5 bg-green-50 px-2.5 py-1 rounded-full">
                                <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></div>
                                <span class="text-xs text-green-700 font-medium">Sistem Online</span>
                            </div>
                            
                            <!-- User Info & Logout -->
                            <div class="flex items-center space-x-3 pl-4 border-l border-gray-200">
                                <div class="flex items-center space-x-2">
                                    <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center">
                                        <span class="text-white font-bold text-xs">A</span>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-900">{{ Auth::user()->name ?? 'Admin' }}</p>
                                        <p class="text-xs text-gray-500">Admin</p>
                                    </div>
                                </div>
                                <form id="logout-form" method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center px-3 py-1.5 text-xs text-white bg-red-500 hover:bg-red-600 rounded-md transition-colors" title="Keluar">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="flex-1 p-4 bg-gray-50 main-content-scrollable">
                <!-- Statistics Cards -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                    <div class="bg-white rounded-lg shadow-sm hover:shadow transition-shadow p-4 border-l-3 border-blue-500">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-600 mb-0.5">Total Sopir</p>
                                <p class="text-2xl font-bold text-gray-900" id="total-sopir">0</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm hover:shadow transition-shadow p-4 border-l-3 border-green-500">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-600 mb-0.5">Online</p>
                                <p class="text-2xl font-bold text-gray-900" id="online-sopir">0</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm hover:shadow transition-shadow p-4 border-l-3 border-purple-500">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-600 mb-0.5">Bus Berjalan</p>
                                <p class="text-2xl font-bold text-gray-900" id="moving-bus">0</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm hover:shadow transition-shadow p-4 border-l-3 border-red-500">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-gray-600 mb-0.5">Berhenti Sembarangan</p>
                                <p class="text-2xl font-bold text-gray-900" id="pending-violations">0</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                    <!-- Status Sopir Real-time -->
                    <div class="bg-white rounded-lg shadow-sm">
                        <div class="px-4 py-3 border-b border-gray-200 bg-green-50">
                            <h2 class="text-base font-bold text-gray-900">Status Sopir Real-time</h2>
                            <p class="text-xs text-gray-600 mt-0.5">Monitoring bus yang berjalan dan berhenti</p>
                        </div>
                        <div class="p-4">
                            <div id="sopir-locations" class="space-y-2 max-h-80 overflow-y-auto">
                                <p class="text-gray-500 text-center py-6 text-sm">Memuat data...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pelanggaran Berhenti Sembarangan -->
                    <div class="bg-white rounded-lg shadow-sm">
                        <div class="px-4 py-3 border-b border-gray-200 bg-red-50">
                            <h2 class="text-base font-bold text-gray-900">Pelanggaran Berhenti Sembarangan</h2>
                            <p class="text-xs text-gray-600 mt-0.5">Bus yang berhenti terlalu lama (>5 menit)</p>
                        </div>
                        <div class="p-4">
                            <div id="violations" class="space-y-2 max-h-80 overflow-y-auto">
                                <p class="text-gray-500 text-center py-6 text-sm">Memuat data...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <h3 class="text-base font-bold text-gray-900 mb-3">Aksi Cepat</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <a href="/admin/map" class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-green-500 hover:bg-green-50 transition-all group">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-blue-200 transition-colors flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-semibold text-sm text-gray-900 group-hover:text-green-700">Peta Langsung</h4>
                                <p class="text-xs text-gray-600">Pantau lokasi real-time</p>
                            </div>
                        </a>
                        
                        <a href="/admin/violations" class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-red-500 hover:bg-red-50 transition-all group">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-red-200 transition-colors flex-shrink-0">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-semibold text-sm text-gray-900 group-hover:text-red-700">Pelanggaran</h4>
                                <p class="text-xs text-gray-600">Lihat pelanggaran</p>
                            </div>
                        </a>
                        
                        <a href="/admin/reports" class="flex items-center p-3 border border-gray-200 rounded-lg hover:border-green-500 hover:bg-green-50 transition-all group">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-green-200 transition-colors flex-shrink-0">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-semibold text-sm text-gray-900 group-hover:text-green-700">Laporan</h4>
                                <p class="text-xs text-gray-600">Buat laporan</p>
                            </div>
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Update current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            const timeElement = document.getElementById('current-time');
            if (timeElement) {
                timeElement.textContent = timeString;
            }
        }

        // Global data storage
        let dashboardData = null;

        // Load dashboard data
        async function loadDashboardData() {
            try {
                // Use web route with session auth (not API route with token auth)
                const response = await fetch('/admin/api/dashboard', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin'
                });
                
                console.log('Dashboard API Response Status:', response.status);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('Dashboard API Data:', data);
                
                if (data.success) {
                    dashboardData = data;
                    
                    // Update statistics
                    const totalSopir = data.statistics?.total_sopir ?? 0;
                    const onlineSopir = data.statistics?.online_sopir ?? 0;
                    const movingBus = data.statistics?.moving_bus ?? 0;
                    const pendingViolations = data.statistics?.pending_violations ?? 0;
                    
                    console.log('Updating statistics:', { totalSopir, onlineSopir, movingBus, pendingViolations });
                    
                    document.getElementById('total-sopir').textContent = totalSopir;
                    document.getElementById('online-sopir').textContent = onlineSopir;
                    document.getElementById('moving-bus').textContent = movingBus;
                    document.getElementById('pending-violations').textContent = pendingViolations;
                    
                    // Update active sopir from dashboard data (always update, even if empty)
                    if (data.active_sopir !== undefined) {
                        updateSopirLocationsDisplay(data.active_sopir || []);
                    } else {
                        // Fallback: try to load separately
                        loadSopirLocations();
                    }
                    
                    // Update violations from dashboard data (always update, even if empty)
                    if (data.recent_violations !== undefined) {
                        updateViolationsDisplay(data.recent_violations || []);
                    } else {
                        // Fallback: try to load separately
                        loadViolations();
                    }
                }
            } catch (error) {
                console.error('Error loading dashboard data:', error);
                // Set default values to 0 on error
                document.getElementById('total-sopir').textContent = 0;
                document.getElementById('online-sopir').textContent = 0;
                document.getElementById('moving-bus').textContent = 0;
                document.getElementById('pending-violations').textContent = 0;
            }
        }

        // Update sopir locations display
        function updateSopirLocationsDisplay(sopirList) {
            const container = document.getElementById('sopir-locations');
            if (!container) return;

            if (sopirList && sopirList.length > 0) {
                container.innerHTML = sopirList.map(sopir => {
                    const statusConfig = {
                        'online': { color: 'green', text: 'Online' },
                        'jalan': { color: 'blue', text: 'Berjalan' },
                        'berhenti': { color: 'yellow', text: 'Berhenti' },
                        'offline': { color: 'gray', text: 'Offline' }
                    };
                    
                    const status = statusConfig[sopir.status_kerja] || statusConfig['offline'];
                    const statusColor = `bg-${status.color}-100 text-${status.color}-800 border-${status.color}-200`;
                    
                    const lastUpdate = sopir.last_active_at ? new Date(sopir.last_active_at).toLocaleString('id-ID') : 'Tidak ada';
                    const location = sopir.latest_location || sopir.latestLocation;
                    const address = location?.address || 'Tidak ada lokasi';
                    
                    return `
                        <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:shadow transition-shadow bg-white">
                            <div class="flex items-center flex-1 min-w-0">
                                <div class="w-2 h-2 rounded-full mr-2 bg-${status.color}-500 flex-shrink-0"></div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-sm text-gray-900 truncate">${sopir.nama_sopir || 'Tidak ada nama'}</p>
                                    <p class="text-xs text-gray-600">${sopir.plat_nomor_bus || 'Tidak ada plat'}</p>
                                    <p class="text-xs text-gray-500">ID: ${sopir.id_driver || 'N/A'}</p>
                                </div>
                            </div>
                            <div class="text-right ml-3 flex-shrink-0">
                                <span class="text-xs px-2 py-0.5 rounded ${statusColor} font-medium border text-xs">${status.text}</span>
                                <p class="text-xs ${sopir.gps_active ? 'text-green-600' : 'text-red-600'} mt-1.5 font-medium">
                                    ${sopir.gps_active ? '✓ GPS' : '✗ GPS'}
                                </p>
                            </div>
                        </div>
                    `;
                }).join('');
            } else {
                container.innerHTML = '<p class="text-gray-500 text-center py-6 text-sm">Tidak ada sopir online</p>';
            }
        }

        // Update violations display
        function updateViolationsDisplay(violationsList) {
            const container = document.getElementById('violations');
            if (!container) return;

            if (violationsList && violationsList.length > 0) {
                container.innerHTML = violationsList.map(violation => {
                    const duration = violation.duration_minutes ? `${violation.duration_minutes} menit` : 'Tidak diketahui';
                    const statusColor = violation.status === 'pending' ? 'bg-red-100 text-red-800 border-red-200' : 
                                      violation.status === 'dikirim' ? 'bg-yellow-100 text-yellow-800 border-yellow-200' : 
                                      'bg-green-100 text-green-800 border-green-200';
                    
                    const sopirName = violation.sopir?.nama_sopir || 'Tidak diketahui';
                    const platNomor = violation.sopir?.plat_nomor_bus || 'Tidak diketahui';
                    const createdAt = new Date(violation.created_at).toLocaleString('id-ID');
                    
                    return `
                        <div class="p-3 border border-gray-200 rounded-lg hover:shadow transition-shadow bg-white">
                            <div class="flex items-center justify-between mb-1.5">
                                <h3 class="font-semibold text-sm text-gray-900 truncate">${sopirName}</h3>
                                <span class="text-xs px-2 py-0.5 rounded ${statusColor} border font-medium ml-2 flex-shrink-0">${violation.status}</span>
                            </div>
                            <div class="space-y-0.5">
                                <p class="text-xs text-gray-600">Plat: ${platNomor}</p>
                                <p class="text-xs text-red-600 font-semibold">Berhenti ${duration}</p>
                                <p class="text-xs text-gray-500">${createdAt}</p>
                            </div>
                        </div>
                    `;
                }).join('');
            } else {
                container.innerHTML = '<p class="text-gray-500 text-center py-6 text-sm">Tidak ada pelanggaran berhenti sembarangan</p>';
            }
        }

        // Load sopir locations (fallback if dashboard data not available)
        async function loadSopirLocations() {
            try {
                const response = await fetch('/admin/api/sopir-locations', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin'
                });
                const data = await response.json();
                
                if (data.success && data.sopir_locations) {
                    updateSopirLocationsDisplay(data.sopir_locations);
                }
            } catch (error) {
                console.error('Error loading sopir locations:', error);
                const container = document.getElementById('sopir-locations');
                if (container && !dashboardData?.active_sopir) {
                    container.innerHTML = '<p class="text-red-500 text-center py-8">Error memuat data sopir</p>';
                }
            }
        }

        // Load violations (fallback if dashboard data not available)
        async function loadViolations() {
            try {
                const response = await fetch('/admin/api/violations?limit=5&status=pending', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin'
                });
                const data = await response.json();
                
                if (data.success && data.violations) {
                    updateViolationsDisplay(data.violations);
                }
            } catch (error) {
                console.error('Error loading violations:', error);
                const container = document.getElementById('violations');
                if (container && !dashboardData?.recent_violations) {
                    container.innerHTML = '<p class="text-red-500 text-center py-8">Error memuat data pelanggaran</p>';
                }
            }
        }

        // Logout form confirmation
        document.addEventListener('DOMContentLoaded', function() {
            const logoutForm = document.getElementById('logout-form');
            if (logoutForm) {
                logoutForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (confirm('Apakah Anda yakin ingin keluar?')) {
                        this.submit();
                    }
                });
            }
        });

        // Initialize
        updateTime();
        loadDashboardData();

        // Update time every second
        setInterval(updateTime, 1000);

        // Refresh data every 30 seconds
        setInterval(() => {
            loadDashboardData();
        }, 30000);
    </script>
</body>
</html>
