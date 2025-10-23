<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Map - BIS Tracking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        }
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }
        #map {
            height: calc(100vh - 80px);
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div id="sidebar" class="bg-white shadow-lg sidebar-transition w-64">
            <div class="p-6">
                <div class="flex items-center mb-8">
                    <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center mr-3">
                        <span class="text-white font-bold">🚌</span>
                    </div>
                    <h1 class="text-xl font-bold text-gray-900">BIS Admin</h1>
                </div>
                
                <nav class="space-y-2">
                    <a href="/admin/dashboard" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                        </svg>
                        Dashboard
                    </a>
                    
                    <a href="/admin/map" class="flex items-center px-4 py-3 text-gray-700 bg-green-50 border-r-4 border-green-600 rounded-lg">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        </svg>
                        Live Map
                    </a>
                    
                    <a href="/admin/vehicles" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        Vehicles
                    </a>
                    
                    <a href="/admin/violations" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        Violations
                    </a>
                    
                    <a href="/admin/reports" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Reports
                    </a>
                    
                    <a href="/admin/driver-monitoring" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Driver Monitor
                    </a>
                </nav>
            </div>
            
            <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-gray-200">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center mr-3">
                        <span class="text-gray-600 font-bold text-sm">A</span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Admin</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                </div>
                <a href="/logout" class="mt-3 flex items-center px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors border border-red-200 hover:border-red-300 w-fit">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b">
                <div class="px-6 py-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">Live Map</h1>
                            <p class="text-sm text-gray-600">Real-time tracking bus locations</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-sm text-gray-500">
                                <span id="current-time"></span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <span class="text-sm text-gray-600">Live Tracking</span>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Map Content -->
            <main class="flex-1 p-4">
                <div id="map" class="w-full h-full"></div>
            </main>
        </div>
    </div>

    <script>
        // Initialize map
        const map = L.map('map').setView([-6.2088, 106.8456], 13); // Jakarta coordinates

        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Sample bus locations (replace with real data from API)
        const busLocations = [
            {
                id: 1,
                name: 'Budi Santoso',
                plate: 'B 1234 ABC',
                lat: -6.2088,
                lng: 106.8456,
                status: 'moving',
                speed: 45
            },
            {
                id: 2,
                name: 'Siti Rahayu',
                plate: 'B 5678 DEF',
                lat: -6.2146,
                lng: 106.8451,
                status: 'stopped',
                speed: 0
            },
            {
                id: 3,
                name: 'Ahmad Wijaya',
                plate: 'B 9012 GHI',
                lat: -6.2000,
                lng: 106.8500,
                status: 'moving',
                speed: 30
            }
        ];

        // Add markers for each bus
        busLocations.forEach(bus => {
            const iconColor = bus.status === 'moving' ? 'green' : 'red';
            const icon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="background-color: ${iconColor}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>`,
                iconSize: [20, 20],
                iconAnchor: [10, 10]
            });

            const marker = L.marker([bus.lat, bus.lng], { icon: icon }).addTo(map);
            
            marker.bindPopup(`
                <div class="p-2">
                    <h3 class="font-bold text-lg">${bus.name}</h3>
                    <p class="text-sm text-gray-600">${bus.plate}</p>
                    <p class="text-sm">Status: <span class="font-medium ${bus.status === 'moving' ? 'text-green-600' : 'text-red-600'}">${bus.status}</span></p>
                    <p class="text-sm">Speed: ${bus.speed} km/h</p>
                </div>
            `);
        });

        // Update current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('current-time').textContent = timeString;
        }
        
        updateTime();
        setInterval(updateTime, 1000);

        // Auto-refresh map data every 30 seconds
        setInterval(() => {
            // Here you would fetch new data from your API
            console.log('Refreshing map data...');
            refreshMapData();
        }, 30000);

        // Add functionality to buttons
        document.addEventListener('DOMContentLoaded', function() {
            // Logout functionality
            const logoutButton = document.querySelector('a[href="/logout"]');
            if (logoutButton) {
                logoutButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (confirm('Apakah Anda yakin ingin logout?')) {
                        // Create form and submit
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '/logout';
                        
                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                        
                        form.appendChild(csrfToken);
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }
        });

        function refreshMapData() {
            // Fetch real-time data from API
            fetch('/api/admin/sopir-locations')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateMapMarkers(data.sopir_locations);
                    }
                })
                .catch(error => {
                    console.error('Error refreshing map data:', error);
                });
        }

        function updateMapMarkers(sopirLocations) {
            // Clear existing markers
            map.eachLayer(function(layer) {
                if (layer instanceof L.Marker) {
                    map.removeLayer(layer);
                }
            });

            // Add new markers
            sopirLocations.forEach(sopir => {
                if (sopir.latest_location) {
                    const iconColor = sopir.status_kerja === 'jalan' ? 'green' : 'red';
                    const icon = L.divIcon({
                        className: 'custom-div-icon',
                        html: `<div style="background-color: ${iconColor}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>`,
                        iconSize: [20, 20],
                        iconAnchor: [10, 10]
                    });

                    const marker = L.marker([sopir.latest_location.latitude, sopir.latest_location.longitude], { icon: icon }).addTo(map);
                    
                    marker.bindPopup(`
                        <div class="p-2">
                            <h3 class="font-bold text-lg">${sopir.nama_sopir}</h3>
                            <p class="text-sm text-gray-600">${sopir.plat_nomor_bus}</p>
                            <p class="text-sm">Status: <span class="font-medium ${sopir.status_kerja === 'jalan' ? 'text-green-600' : 'text-red-600'}">${sopir.status_kerja}</span></p>
                            <p class="text-sm">GPS: ${sopir.gps_active ? 'Aktif' : 'Nonaktif'}</p>
                        </div>
                    `);
                }
            });
        }
    </script>
</body>
</html>