<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Peta Langsung - Sistem Tracking BIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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
        #map {
            height: calc(100vh - 350px);
            min-height: 400px;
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
                    
                    <a href="/admin/map" class="flex items-center px-3 py-2 text-green-700 bg-green-50 border-r-3 border-green-600 rounded-md text-sm font-medium">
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
                            <h1 class="text-xl font-bold text-gray-900">Peta Langsung</h1>
                            <p class="text-xs text-gray-600 mt-0.5">Pantau lokasi bus real-time</p>
                        </div>
                        <div class="flex items-center space-x-4 flex-nowrap">
                            <div class="text-xs text-gray-600 font-medium whitespace-nowrap">
                                <span id="current-time"></span>
                            </div>
                            <div class="flex items-center space-x-1.5 bg-green-50 px-2.5 py-1 rounded-full whitespace-nowrap">
                                <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></div>
                                <span class="text-xs text-green-700 font-medium">Pelacakan Aktif</span>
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

            <!-- Map Content -->
            <div class="main-content-wrapper">
                <main class="p-4 bg-gray-50 main-content-scrollable">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 h-full">
                    <!-- Map -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-lg shadow-sm p-2 h-full">
                            <div id="map" class="w-full rounded-lg"></div>
                        </div>
                    </div>

                    <!-- Sopir List -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-lg shadow-sm h-full flex flex-col">
                            <div class="px-4 py-3 border-b border-gray-200 bg-green-50">
                                <h2 class="text-base font-bold text-gray-900">Daftar Sopir</h2>
                                <p class="text-xs text-gray-600 mt-0.5">Sopir yang aktif di peta</p>
                            </div>
                            <div class="flex-1 p-4 overflow-y-auto" id="sopir-list">
                                <p class="text-gray-500 text-center py-6 text-sm">Memuat data...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        let map;
        let markers = [];

        // Initialize map
        function initMap() {
            // Default to Karawang coordinates
            map = L.map('map').setView([-6.3039, 107.3056], 13); // Karawang coordinates (default)

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);
        }

        // Load sopir locations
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

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                console.log('Sopir locations data:', data);
                
                // Debug: Log coordinates untuk setiap sopir
                if (data.success && data.sopir_locations) {
                    data.sopir_locations.forEach(sopir => {
                        console.log(`Sopir ${sopir.nama_sopir}: Lat=${sopir.latitude}, Lng=${sopir.longitude}, Address=${sopir.address}`);
                    });
                }

                if (data.success && data.sopir_locations) {
                    updateMapMarkers(data.sopir_locations);
                    updateSopirList(data.sopir_locations);
                } else {
                    document.getElementById('sopir-list').innerHTML = '<p class="text-gray-500 text-center py-6 text-sm">Tidak ada sopir aktif</p>';
                }
            } catch (error) {
                console.error('Error loading sopir locations:', error);
                document.getElementById('sopir-list').innerHTML = '<p class="text-red-500 text-center py-6 text-sm">Error memuat data sopir</p>';
            }
        }

        // Update map markers
        function updateMapMarkers(sopirLocations) {
            // Clear existing markers
            markers.forEach(marker => map.removeLayer(marker));
            markers = [];

            if (!sopirLocations || sopirLocations.length === 0) {
                return;
            }

            // Add new markers
            sopirLocations.forEach(sopir => {
                if (sopir.latitude && sopir.longitude) {
                    const statusConfig = {
                        'online': { color: 'green', text: 'Online' },
                        'jalan': { color: 'blue', text: 'Berjalan' },
                        'berhenti': { color: 'yellow', text: 'Berhenti' },
                        'offline': { color: 'gray', text: 'Offline' }
                    };
                    
                    const status = statusConfig[sopir.status_kerja] || statusConfig['offline'];
                    
                    const icon = L.divIcon({
                        className: 'custom-div-icon',
                        html: `<div style="background-color: ${status.color}; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.3);"></div>`,
                        iconSize: [24, 24],
                        iconAnchor: [12, 12]
                    });

                    // Ensure coordinates are valid numbers
                    const lat = parseFloat(sopir.latitude);
                    const lng = parseFloat(sopir.longitude);
                    
                    if (isNaN(lat) || isNaN(lng)) {
                        console.warn('Invalid coordinates for sopir:', sopir.id_sopir, sopir.latitude, sopir.longitude);
                        return;
                    }
                    
                    const marker = L.marker([lat, lng], { icon: icon }).addTo(map);
                    
                    const address = sopir.address || 'Tidak ada alamat';
                    const lastUpdate = sopir.last_update ? new Date(sopir.last_update).toLocaleString('id-ID') : 'Tidak ada';
                    
                    marker.bindPopup(`
                        <div class="p-3 min-w-[200px]">
                            <h3 class="font-bold text-base text-gray-900 mb-2">${sopir.nama_sopir || 'Tidak ada nama'}</h3>
                            <div class="space-y-1 text-sm">
                                <p class="text-gray-600"><span class="font-medium">Plat:</span> ${sopir.plat_nomor_bus || 'N/A'}</p>
                                <p class="text-gray-600"><span class="font-medium">ID:</span> ${sopir.id_driver || 'N/A'}</p>
                                <p class="text-gray-600"><span class="font-medium">Status:</span> <span class="font-semibold text-${status.color}-600">${status.text}</span></p>
                                <p class="text-gray-500 text-xs mt-2">${address}</p>
                                <p class="text-gray-400 text-xs">Koordinat: ${lat.toFixed(6)}, ${lng.toFixed(6)}</p>
                                <p class="text-gray-400 text-xs">Update: ${lastUpdate}</p>
                            </div>
                        </div>
                    `);

                    markers.push(marker);
                }
            });

            // Fit map to show all markers
            if (markers.length > 0) {
                const group = new L.featureGroup(markers);
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }

        // Update sopir list
        function updateSopirList(sopirLocations) {
            const container = document.getElementById('sopir-list');
            if (!container) return;

            if (sopirLocations && sopirLocations.length > 0) {
                container.innerHTML = sopirLocations.map(sopir => {
                    const statusConfig = {
                        'online': { color: 'green', text: 'Online' },
                        'jalan': { color: 'blue', text: 'Berjalan' },
                        'berhenti': { color: 'yellow', text: 'Berhenti' },
                        'offline': { color: 'gray', text: 'Offline' }
                    };
                    
                    const status = statusConfig[sopir.status_kerja] || statusConfig['offline'];
                    const statusColor = `bg-${status.color}-100 text-${status.color}-800 border-${status.color}-200`;
                    
                    return `
                        <div class="p-3 border border-gray-200 rounded-lg hover:shadow transition-shadow bg-white mb-2 cursor-pointer" onclick="focusMarker(${sopir.latitude || 0}, ${sopir.longitude || 0})">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center flex-1 min-w-0">
                                    <div class="w-2 h-2 rounded-full mr-2 bg-${status.color}-500 flex-shrink-0"></div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-sm text-gray-900 truncate">${sopir.nama_sopir || 'Tidak ada nama'}</p>
                                        <p class="text-xs text-gray-600">${sopir.plat_nomor_bus || 'Tidak ada plat'}</p>
                                    </div>
                                </div>
                                <span class="text-xs px-2 py-0.5 rounded ${statusColor} font-medium border ml-2 flex-shrink-0">${status.text}</span>
                            </div>
                        </div>
                    `;
                }).join('');
            } else {
                container.innerHTML = '<p class="text-gray-500 text-center py-6 text-sm">Tidak ada sopir aktif</p>';
            }
        }

        // Focus marker on map
        function focusMarker(lat, lng) {
            if (lat && lng) {
                map.setView([lat, lng], 15);
            }
        }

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
        initMap();
        updateTime();
        loadSopirLocations();

        // Update time every second
        setInterval(updateTime, 1000);

        // Refresh data every 30 seconds
        setInterval(() => {
            loadSopirLocations();
        }, 30000);
    </script>
                </main>
            </div>
        </div>
    </div>
</body>
</html>
