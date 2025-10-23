@extends('layouts.admin')

@section('page-title', 'Peta Real-time Bus')
@section('page-description', 'Pemantauan lokasi bus secara real-time')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-xl p-6 text-white">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold mb-2 flex items-center">
                    <i class="fas fa-map-marked-alt mr-3"></i>
                    Peta Real-time Bus
                </h1>
                <p class="text-indigo-100">Pemantauan lokasi bus secara real-time menggunakan OpenStreetMap</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button onclick="refreshMap()" class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl transition-all duration-200 flex items-center backdrop-blur-sm">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Refresh
                </button>
                <button onclick="centerMap()" class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl transition-all duration-200 flex items-center backdrop-blur-sm">
                    <i class="fas fa-crosshairs mr-2"></i>
                    Center Map
                </button>
                <button onclick="toggleTraffic()" class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl transition-all duration-200 flex items-center backdrop-blur-sm">
                    <i class="fas fa-road mr-2"></i>
                    Traffic
                </button>
            </div>
        </div>
    </div>

    <!-- Map Controls -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-sliders-h mr-3 text-indigo-600"></i>
                Kontrol Peta
            </h3>
            <p class="text-sm text-gray-600 mt-1">Filter dan kontrol untuk peta real-time</p>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label for="routeFilter" class="block text-sm font-medium text-gray-700 mb-2">Filter Rute</label>
                    <select id="routeFilter" onchange="filterByRoute()" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                        <option value="">Semua Rute</option>
                        <option value="1">Rute 1 - Kota A ke Kota B</option>
                        <option value="2">Rute 2 - Kota B ke Kota C</option>
                        <option value="3">Rute 3 - Kota C ke Kota A</option>
                    </select>
                </div>
                <div>
                    <label for="statusFilter" class="block text-sm font-medium text-gray-700 mb-2">Filter Status</label>
                    <select id="statusFilter" onchange="filterByStatus()" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="idle">Idle</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                <div>
                    <label for="driverFilter" class="block text-sm font-medium text-gray-700 mb-2">Filter Driver</label>
                    <select id="driverFilter" onchange="filterByDriver()" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                        <option value="">Semua Driver</option>
                        <option value="1">John Doe</option>
                        <option value="2">Jane Smith</option>
                        <option value="3">Bob Johnson</option>
                    </select>
                </div>
                <div>
                    <label for="updateInterval" class="block text-sm font-medium text-gray-700 mb-2">Interval Update (detik)</label>
                    <input type="number" id="updateInterval" value="10" min="5" max="60" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                </div>
            </div>
        </div>
    </div>

    <!-- Map and Bus List - Horizontal Layout -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <!-- Map Container -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <div class="bg-gradient-to-r from-green-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-map mr-3 text-green-600"></i>
                    Peta Real-time Bus
                </h3>
                <p class="text-sm text-gray-600 mt-1">Menggunakan OpenStreetMap - Layanan Peta Gratis</p>
            </div>
            <div id="map" class="w-full h-[600px] bg-gray-100 flex items-center justify-center relative">
                <div class="text-center">
                    <i class="fas fa-map-marked-alt text-6xl text-gray-400 mb-4"></i>
                    <p class="text-xl text-gray-600 font-medium">Memuat Peta...</p>
                    <p class="text-sm text-gray-500 mt-2">Sedang menginisialisasi OpenStreetMap</p>
                </div>
            </div>
        </div>

        <!-- Bus List -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-list mr-3 text-blue-600"></i>
                    Daftar Bus Aktif
                </h3>
                <p class="text-sm text-gray-600 mt-1">Informasi lengkap bus yang sedang beroperasi</p>
            </div>
            <div class="overflow-x-auto max-h-[600px]">
                <table class="w-full">
                    <thead class="bg-gray-50 sticky top-0">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Bus</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Driver</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rute</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi Terakhir</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Update Terakhir</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="busTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Data will be loaded via JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    .custom-marker {
        background: transparent !important;
        border: none !important;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    .leaflet-popup-tip {
        background: white;
    }
</style>

<script>
    let map;
    let markers = [];
    let busData = [];
    let updateInterval = 10000; // 10 seconds default
    let refreshTimer;

    // Initialize Leaflet Map
    function initMap() {
        try {
            // Check if Leaflet is loaded
            if (typeof L === 'undefined') {
                console.error('Leaflet library not loaded');
                document.getElementById('map').innerHTML = `
                    <div class="flex items-center justify-center h-full bg-gray-100 rounded-2xl">
                        <div class="text-center">
                            <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                            <p class="text-red-600 font-medium">Gagal memuat peta</p>
                            <p class="text-gray-500 text-sm">Leaflet library tidak tersedia</p>
                        </div>
                    </div>
                `;
                return;
            }

            // Default center (Jakarta)
            const center = [-6.2088, 106.8456];
            
            // Initialize map
            map = L.map('map', {
                center: center,
                zoom: 12,
                zoomControl: true,
                attributionControl: true
            });
            
            // Add OpenStreetMap tiles (GRATIS)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19,
                subdomains: ['a', 'b', 'c']
            }).addTo(map);
            
            // Add scale control
            L.control.scale({
                position: 'bottomright'
            }).addTo(map);
            
            console.log('Map initialized successfully with OpenStreetMap');
            
            // Load initial bus data
            loadBusData();
            
            // Start auto refresh
            startAutoRefresh();
            
        } catch (error) {
            console.error('Error initializing map:', error);
            document.getElementById('map').innerHTML = `
                <div class="flex items-center justify-center h-full bg-gray-100 rounded-2xl">
                    <div class="text-center">
                        <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                        <p class="text-red-600 font-medium">Gagal memuat peta</p>
                        <p class="text-gray-500 text-sm">${error.message}</p>
                    </div>
                </div>
            `;
        }
    }

    // Load bus data from API
    function loadBusData() {
        // Try to load from real API first
        fetch('/api/tracking/active-buses')
            .then(response => {
                if (!response.ok) {
                    throw new Error('API not available');
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.data && data.data.length > 0) {
                    busData = data.data;
                    updateMapMarkers();
                    updateBusTable();
                } else {
                    console.warn('API returned no data, using dummy data');
                    loadDummyData();
                }
            })
            .catch(error => {
                console.warn('API not available, using dummy data:', error.message);
                loadDummyData();
            });
    }

    // Load dummy data for demo purposes
    function loadDummyData() {
        // Generate more realistic dummy data around Jakarta area
        const jakartaCenter = [-6.2088, 106.8456];
        const routes = ['Rute 1 - Kota A ke Kota B', 'Rute 2 - Kota B ke Kota C', 'Rute 3 - Kota C ke Kota A'];
        const drivers = ['John Doe', 'Jane Smith', 'Bob Johnson', 'Alice Brown', 'Charlie Wilson'];
        const statuses = ['active', 'idle', 'maintenance'];
        
        busData = [];
        
        for (let i = 1; i <= 8; i++) {
            const status = statuses[Math.floor(Math.random() * statuses.length)];
            
            busData.push({
                id: i,
                bus_number: `B${i.toString().padStart(3, '0')}`,
                driver_name: drivers[Math.floor(Math.random() * drivers.length)],
                driver_id: `D${i.toString().padStart(3, '0')}`,
                route: routes[Math.floor(Math.random() * routes.length)],
                status: status,
                latitude: jakartaCenter[0] + (Math.random() - 0.5) * 0.2,
                longitude: jakartaCenter[1] + (Math.random() - 0.5) * 0.2,
                last_update: new Date(Date.now() - Math.random() * 300000).toISOString()
            });
        }
        
        updateMapMarkers();
        updateBusTable();
    }

    // Update map markers
    function updateMapMarkers() {
        // Clear existing markers
        markers.forEach(marker => map.removeLayer(marker));
        markers = [];

        busData.forEach(bus => {
            const position = [bus.latitude, bus.longitude];
            
            // Choose marker color based on status
            let markerColor = '#ef4444'; // red
            let iconClass = 'fa-circle';
            if (bus.status === 'active') {
                markerColor = '#16A34A'; // green
                iconClass = 'fa-bus';
            } else if (bus.status === 'idle') {
                markerColor = '#f59e0b'; // yellow
                iconClass = 'fa-pause-circle';
            } else if (bus.status === 'maintenance') {
                markerColor = '#ef4444'; // red
                iconClass = 'fa-wrench';
            }

            // Create custom icon
            const customIcon = L.divIcon({
                className: 'custom-marker',
                html: `<div style="width: 32px; height: 32px; background-color: ${markerColor}; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.3); border: 2px solid white;">
                    <i class="fas ${iconClass}" style="font-size: 14px;"></i>
                </div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 16]
            });

            const marker = L.marker(position, {
                icon: customIcon,
                title: `Bus ${bus.bus_number} - ${bus.driver_name}`
            });

            // Add popup
            marker.bindPopup(`
                <div style="padding: 12px; min-width: 200px;">
                    <div style="display: flex; align-items: center; margin-bottom: 8px;">
                        <div style="width: 12px; height: 12px; background-color: ${markerColor}; border-radius: 50%; margin-right: 8px;"></div>
                        <h6 style="font-weight: bold; color: #111827; font-size: 16px; margin: 0;">Bus ${bus.bus_number}</h6>
                    </div>
                    <div style="font-size: 14px; line-height: 1.5;">
                        <p style="margin: 4px 0;"><span style="font-weight: 500; color: #374151;">Driver:</span> ${bus.driver_name}</p>
                        <p style="margin: 4px 0;"><span style="font-weight: 500; color: #374151;">Rute:</span> ${bus.route}</p>
                        <p style="margin: 4px 0;"><span style="font-weight: 500; color: #374151;">Status:</span> 
                            <span style="padding: 2px 8px; font-size: 12px; border-radius: 12px; background-color: ${markerColor === '#16A34A' ? '#dcfce7' : markerColor === '#f59e0b' ? '#fef3c7' : '#fee2e2'}; color: ${markerColor === '#16A34A' ? '#166534' : markerColor === '#f59e0b' ? '#92400e' : '#991b1b'};">
                                ${bus.status}
                            </span>
                        </p>
                        <p style="margin: 4px 0;"><span style="font-weight: 500; color: #374151;">Update:</span> ${new Date(bus.last_update).toLocaleString()}</p>
                    </div>
                </div>
            `);

            marker.addTo(map);
            markers.push(marker);
        });
    }

    // Update bus table
    function updateBusTable() {
        const tbody = document.getElementById('busTableBody');
        tbody.innerHTML = '';

        busData.forEach(bus => {
            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50 transition-colors duration-200';
            row.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${bus.bus_number}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${bus.driver_name}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${bus.route}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                        bus.status === 'active' ? 'bg-green-100 text-green-800' : 
                        bus.status === 'idle' ? 'bg-yellow-100 text-yellow-800' : 
                        'bg-red-100 text-red-800'
                    }">
                        ${bus.status}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${bus.latitude.toFixed(6)}, ${bus.longitude.toFixed(6)}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${new Date(bus.last_update).toLocaleString()}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="centerOnBus(${bus.id})" class="text-indigo-600 hover:text-indigo-900 p-2 rounded-lg hover:bg-indigo-50 transition-colors duration-200" title="Center Map">
                        <i class="fas fa-crosshairs"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    // Center map on specific bus
    function centerOnBus(busId) {
        const bus = busData.find(b => b.id === busId);
        if (bus) {
            map.setView([bus.latitude, bus.longitude], 15);
        }
    }

    // Global function declarations
    window.filterByRoute = function() {
        const route = document.getElementById('routeFilter').value;
        console.log('Filter by route:', route);
        // Implement filtering logic here
    }

    window.filterByStatus = function() {
        const status = document.getElementById('statusFilter').value;
        console.log('Filter by status:', status);
        // Implement filtering logic here
    }

    window.filterByDriver = function() {
        const driver = document.getElementById('driverFilter').value;
        console.log('Filter by driver:', driver);
        // Implement filtering logic here
    }

    window.changeUpdateInterval = function() {
        const interval = parseInt(document.getElementById('updateInterval').value) * 1000;
        updateInterval = interval;
        clearInterval(refreshTimer);
        startAutoRefresh();
    }

    // Control functions
    window.refreshMap = function() {
        loadBusData();
    }

    window.centerMap = function() {
        if (busData.length > 0) {
            const group = new L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.1));
        }
    }

    window.toggleTraffic = function() {
        console.log('Toggle traffic clicked');
        // Implement traffic toggle logic here
    }

    // Auto refresh
    function startAutoRefresh() {
        refreshTimer = setInterval(() => {
            loadBusData();
        }, updateInterval);
    }

    // Initialize map when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Wait a bit for Leaflet to load
        setTimeout(() => {
            initMap();
        }, 100);
    });

    // Also try to initialize when window loads
    window.addEventListener('load', function() {
        if (!map) {
            setTimeout(() => {
                initMap();
            }, 100);
        }
    });

    // Clean up on page unload
    window.addEventListener('beforeunload', function() {
        clearInterval(refreshTimer);
    });
</script>
@endsection
