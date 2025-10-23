<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - BIS Tracking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        }
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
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
                    <a href="/admin/dashboard" class="flex items-center px-4 py-3 text-gray-700 bg-green-50 border-r-4 border-green-600 rounded-lg">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                        </svg>
                        Dashboard
                    </a>
                    
                    <a href="/admin/map" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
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
                        <h1 class="text-xl font-bold text-gray-900">Dashboard</h1>
                        <p class="text-sm text-gray-600">Monitoring sistem tracking bus real-time</p>
                    </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-sm text-gray-500">
                                <span id="current-time"></span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <span class="text-sm text-gray-600">System Online</span>
                            </div>
                        </div>
                    </div>
                </div>
            </header>


            <!-- Dashboard Content -->
            <main class="flex-1 p-4">
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Sopir</p>
                                <p class="text-2xl font-semibold text-gray-900" id="total-sopir">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Online</p>
                                <p class="text-2xl font-semibold text-gray-900" id="online-sopir">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Bus Berjalan</p>
                                <p class="text-2xl font-semibold text-gray-900" id="moving-bus">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Berhenti Sembarangan</p>
                                <p class="text-2xl font-semibold text-gray-900" id="pending-violations">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Sopir Locations -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900">Status Sopir Real-time</h2>
                            <p class="text-sm text-gray-600 mt-1">Monitoring bus yang berjalan dan berhenti</p>
                        </div>
                        <div class="p-6">
                            <div id="sopir-locations" class="space-y-4">
                                <p class="text-gray-500 text-center py-4">Loading...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Violations -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900">Pelanggaran Berhenti Sembarangan</h2>
                            <p class="text-sm text-gray-600 mt-1">Bus yang berhenti terlalu lama (>5 menit)</p>
                        </div>
                        <div class="p-6">
                            <div id="violations" class="space-y-4">
                                <p class="text-gray-500 text-center py-4">Loading...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="mt-6 bg-white rounded-lg shadow p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="/admin/map" class="quick-action flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900">Live Map</h4>
                                <p class="text-sm text-gray-600">Monitor lokasi real-time</p>
                            </div>
                        </a>
                        
                        <a href="/admin/violations" class="quick-action flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900">Violations</h4>
                                <p class="text-sm text-gray-600">Lihat pelanggaran</p>
                            </div>
                        </a>
                        
                        <a href="/admin/reports" class="quick-action flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900">Reports</h4>
                                <p class="text-sm text-gray-600">Generate laporan</p>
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
            document.getElementById('current-time').textContent = timeString;
        }

        
        // Load dashboard data
        async function loadDashboardData() {
            try {
                const response = await fetch('/api/admin/dashboard');
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('total-sopir').textContent = data.statistics.total_sopir || 0;
                    document.getElementById('online-sopir').textContent = data.statistics.online_sopir || 0;
                    document.getElementById('moving-bus').textContent = data.statistics.moving_bus || 0;
                    document.getElementById('pending-violations').textContent = data.statistics.pending_violations || 0;
                }
            } catch (error) {
                console.error('Error loading dashboard data:', error);
            }
        }

        // Load sopir locations
        async function loadSopirLocations() {
            try {
                const response = await fetch('/api/admin/sopir-locations');
                const data = await response.json();
                
                const container = document.getElementById('sopir-locations');
                if (data.success && data.sopir_locations.length > 0) {
                    container.innerHTML = data.sopir_locations.map(sopir => {
                        const statusColor = sopir.status_kerja === 'online' ? 'bg-green-500' : 
                                          sopir.status_kerja === 'jalan' ? 'bg-blue-500' : 
                                          sopir.status_kerja === 'berhenti' ? 'bg-yellow-500' : 'bg-red-500';
                        
                        const statusText = sopir.status_kerja === 'online' ? 'Online' :
                                         sopir.status_kerja === 'jalan' ? 'Berjalan' :
                                         sopir.status_kerja === 'berhenti' ? 'Berhenti' : 'Offline';
                        
                        return `
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full mr-3 ${statusColor}"></div>
                                    <div>
                                        <p class="font-medium text-gray-900">${sopir.nama_sopir}</p>
                                        <p class="text-sm text-gray-600">${sopir.plat_nomor_bus}</p>
                                        <p class="text-xs text-gray-500">ID: ${sopir.id_driver}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs px-2 py-1 rounded-full ${statusColor.replace('bg-', 'bg-').replace('-500', '-100')} ${statusColor.replace('bg-', 'text-').replace('-500', '-800')}">${statusText}</span>
                                    ${sopir.gps_active ? '<p class="text-xs text-green-600 mt-1">GPS Aktif</p>' : '<p class="text-xs text-red-600 mt-1">GPS Nonaktif</p>'}
                                </div>
                            </div>
                        `;
                    }).join('');
                } else {
                    container.innerHTML = '<p class="text-gray-500 text-center py-4">Tidak ada sopir online</p>';
                }
            } catch (error) {
                console.error('Error loading sopir locations:', error);
            }
        }

        // Load violations
        async function loadViolations() {
            try {
                const response = await fetch('/api/admin/violations?limit=5');
                const data = await response.json();
                
                const container = document.getElementById('violations');
                if (data.success && data.violations.length > 0) {
                    container.innerHTML = data.violations.map(violation => {
                        const duration = violation.duration_minutes ? `${violation.duration_minutes} menit` : 'Unknown';
                        const statusColor = violation.status === 'pending' ? 'bg-red-100 text-red-800' : 
                                          violation.status === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : 
                                          'bg-green-100 text-green-800';
                        
                        return `
                            <div class="p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center justify-between mb-2">
                                    <h3 class="font-medium text-gray-900">${violation.sopir?.nama_sopir || 'Unknown'}</h3>
                                    <span class="text-xs px-2 py-1 rounded-full ${statusColor}">${violation.status}</span>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-sm text-gray-600">${violation.sopir?.plat_nomor_bus || 'Unknown'}</p>
                                    <p class="text-sm text-red-600 font-medium">Berhenti ${duration}</p>
                                    <p class="text-xs text-gray-500">${new Date(violation.created_at).toLocaleString()}</p>
                                </div>
                            </div>
                        `;
                    }).join('');
                } else {
                    container.innerHTML = '<p class="text-gray-500 text-center py-4">Tidak ada pelanggaran berhenti sembarangan</p>';
                }
            } catch (error) {
                console.error('Error loading violations:', error);
            }
        }

        // Initialize
        updateTime();
        loadDashboardData();
        loadSopirLocations();
        loadViolations();

        // Update time every second
        setInterval(updateTime, 1000);

        // Refresh data every 30 seconds
        setInterval(() => {
            loadDashboardData();
            loadSopirLocations();
            loadViolations();
        }, 30000);

        // Add click handlers for quick actions
        document.addEventListener('DOMContentLoaded', function() {
            // Quick action buttons
            const quickActionButtons = document.querySelectorAll('.quick-action');
            quickActionButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const href = this.getAttribute('href');
                    if (href) {
                        window.location.href = href;
                    }
                });
            });

            // Logout button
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

    </script>
</body>
</html>