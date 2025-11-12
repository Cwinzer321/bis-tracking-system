<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kendaraan - Sistem Tracking BIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }
        body {
            overflow: hidden;
            height: 100vh;
        }
        .sidebar-fixed {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 20;
            display: flex;
            flex-direction: column;
        }
        .sidebar-content {
            flex: 1;
            overflow-y: auto;
        }
        .sidebar-footer {
            border-top: 1px solid #e5e7eb;
            padding: 1rem;
            background: white;
            margin-top: auto;
        }
        .header-fixed {
            position: fixed;
            top: 0;
            right: 0;
            left: 256px;
            z-index: 15;
            background: white;
            width: calc(100vw - 256px);
            overflow: visible;
        }
        .header-fixed .flex {
            overflow: visible;
        }
        #logout-form {
            flex-shrink: 0;
        }
        .main-content-wrapper {
            margin-left: 256px;
            margin-top: 73px;
            width: calc(100vw - 256px);
            height: calc(100vh - 73px);
            position: relative;
        }
        .main-content-scrollable {
            width: 100%;
            height: 100%;
            overflow-y: scroll !important;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            position: relative;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div id="sidebar" class="bg-white shadow-lg sidebar-transition w-64 sidebar-fixed">
            <div class="sidebar-content p-4">
                <div class="flex items-center mb-6">
                    <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center mr-2">
                        <span class="text-white text-lg font-bold">🚌</span>
                    </div>
                    <h1 class="text-lg font-bold text-gray-900">BIS Admin</h1>
                </div>
                
                <nav class="space-y-1">
                    <a href="/admin/dashboard" class="flex items-center px-3 py-2 text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-md transition-colors text-sm">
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
                    
                    <a href="/admin/vehicles" class="flex items-center px-3 py-2 text-green-700 bg-green-50 border-r-3 border-green-600 rounded-md text-sm font-medium">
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
            
            <!-- Sidebar Footer - User Info & Logout -->
            <div class="sidebar-footer">
                <div class="flex items-center mb-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center flex-shrink-0 mr-2">
                        <span class="text-white font-bold text-xs">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-gray-900 truncate">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-xs text-gray-500">Admin</p>
                    </div>
                </div>
                <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center px-3 py-2 text-xs text-white bg-red-500 hover:bg-red-600 rounded-md transition-colors" title="Keluar">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 header-fixed w-full">
                <div class="px-4 py-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">Kendaraan</h1>
                            <p class="text-xs text-gray-600 mt-0.5">Kelola armada bus dan penugasan sopir</p>
                        </div>
                        <div class="flex items-center space-x-4 flex-nowrap">
                            <div class="text-xs text-gray-600 font-medium whitespace-nowrap">
                                <span id="current-time"></span>
                            </div>
                            <div class="flex items-center space-x-1.5 bg-green-50 px-2.5 py-1 rounded-full whitespace-nowrap">
                                <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></div>
                                <span class="text-xs text-green-700 font-medium">Sistem Online</span>
                            </div>
                            
                            <!-- User Info & Logout -->
                            <div class="flex items-center space-x-3 pl-4 border-l border-gray-200 flex-nowrap">
                                <div class="flex items-center space-x-2 whitespace-nowrap">
                                    <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-white font-bold text-xs">A</span>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <p class="text-xs font-medium text-gray-900">{{ Auth::user()->name ?? 'Admin' }}</p>
                                        <p class="text-xs text-gray-500">Admin</p>
                                    </div>
                                </div>
                                <form id="logout-form" method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
                                    @csrf
                                    <button type="submit" class="flex items-center px-3 py-1.5 text-xs text-white bg-red-500 hover:bg-red-600 rounded-md transition-colors whitespace-nowrap" title="Keluar">
                                        <svg class="w-3.5 h-3.5 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

            <!-- Vehicle Content -->
            <div class="main-content-wrapper">
                <main class="p-4 bg-gray-50 main-content-scrollable">
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-600">Total Kendaraan</p>
                                <p class="text-xl font-bold text-gray-900" id="total-vehicles">0</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-600">Aktif</p>
                                <p class="text-xl font-bold text-gray-900" id="active-vehicles">0</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-600">Perawatan</p>
                                <p class="text-xl font-bold text-gray-900" id="maintenance-vehicles">0</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-600">Offline</p>
                                <p class="text-xl font-bold text-gray-900" id="offline-vehicles">0</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vehicle List -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-4 py-3 border-b border-gray-200 bg-green-50">
                        <h2 class="text-base font-bold text-gray-900">Daftar Kendaraan</h2>
                        <p class="text-xs text-gray-600 mt-0.5">Kelola armada bus dan penugasan sopir</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kendaraan</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sopir</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Update Terakhir</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="vehicle-list">
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500 text-sm">Memuat data...</td>
                                </tr>
                            </tbody>
                        </table>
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

        // Load vehicle data
        async function loadVehicleData() {
            try {
                // Fetch from API
                const response = await fetch('/admin/api/sopir-locations', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin'
                });

                if (response.ok) {
                    const data = await response.json();
                    if (data.success && data.sopir_locations) {
                        updateVehicleList(data.sopir_locations);
                        updateVehicleStats(data.sopir_locations);
                    }
                }
            } catch (error) {
                console.error('Error loading vehicle data:', error);
                document.getElementById('vehicle-list').innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-red-500 text-sm">Error memuat data</td></tr>';
            }
        }

        function updateVehicleList(sopirLocations) {
            const tbody = document.getElementById('vehicle-list');
            if (!tbody) return;

            if (sopirLocations && sopirLocations.length > 0) {
                tbody.innerHTML = sopirLocations.map(sopir => {
                    const statusConfig = {
                        'online': { color: 'green', text: 'Online' },
                        'jalan': { color: 'blue', text: 'Berjalan' },
                        'berhenti': { color: 'yellow', text: 'Berhenti' },
                        'offline': { color: 'gray', text: 'Offline' }
                    };
                    
                    const status = statusConfig[sopir.status_kerja] || statusConfig['offline'];
                    const lastUpdate = sopir.last_update ? new Date(sopir.last_update).toLocaleString('id-ID', { 
                        day: '2-digit', 
                        month: 'short', 
                        hour: '2-digit', 
                        minute: '2-digit' 
                    }) : 'Tidak ada';

                    return `
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-2">
                                        <span class="text-green-600 text-xs">🚌</span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">${sopir.plat_nomor_bus || 'Tidak ada plat'}</div>
                                        <div class="text-xs text-gray-500">ID: ${sopir.id_driver || 'N/A'}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="text-sm text-gray-900">${sopir.nama_sopir || 'Tidak ada nama'}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-${status.color}-100 text-${status.color}-800">
                                    ${status.text}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                ${lastUpdate}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                                <button onclick="trackVehicle('${sopir.plat_nomor_bus}')" class="text-green-600 hover:text-green-900 mr-2 text-xs">Lacak</button>
                                <button onclick="viewVehicle('${sopir.id_sopir}')" class="text-blue-600 hover:text-blue-900 text-xs">Detail</button>
                            </td>
                        </tr>
                    `;
                }).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-gray-500 text-sm">Tidak ada kendaraan</td></tr>';
            }
        }

        function updateVehicleStats(sopirLocations) {
            const total = sopirLocations.length;
            const active = sopirLocations.filter(s => s.status_kerja === 'jalan' || s.status_kerja === 'online').length;
            const maintenance = sopirLocations.filter(s => s.status_kerja === 'berhenti').length;
            const offline = sopirLocations.filter(s => s.status_kerja === 'offline').length;

            document.getElementById('total-vehicles').textContent = total || 0;
            document.getElementById('active-vehicles').textContent = active || 0;
            document.getElementById('maintenance-vehicles').textContent = maintenance || 0;
            document.getElementById('offline-vehicles').textContent = offline || 0;
        }

        function trackVehicle(platNomor) {
            window.location.href = `/admin/map?vehicle=${encodeURIComponent(platNomor)}`;
        }

        function viewVehicle(idSopir) {
            alert(`Detail kendaraan untuk ID Sopir: ${idSopir}`);
        }

        // Logout form confirmation
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar logout form
            const sidebarLogoutForm = document.getElementById('sidebar-logout-form');
            if (sidebarLogoutForm) {
                sidebarLogoutForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (confirm('Apakah Anda yakin ingin keluar?')) {
                        this.submit();
                    }
                });
            }
            
            // Header logout form (if exists)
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
        loadVehicleData();
        setInterval(updateTime, 1000);
        setInterval(loadVehicleData, 30000);
    </script>
                </main>
            </div>
        </div>
    </div>
</body>
</html>
