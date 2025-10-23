<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Driver Monitoring - BIS Tracking System</title>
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
                    <a href="/admin/dashboard" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                        </svg>
                        Dashboard
                    </a>
                    
                    <a href="/admin/map" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors">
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
                    
                    <a href="/admin/driver-monitoring" class="flex items-center px-4 py-3 text-gray-700 bg-green-50 border-r-4 border-green-600 rounded-lg">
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
                            <h1 class="text-xl font-bold text-gray-900">Driver Monitoring</h1>
                            <p class="text-gray-600">Real-time driver status and performance tracking</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Send Message
                            </button>
                            <div class="text-sm text-gray-500">
                                <span id="current-time"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Driver Monitoring Content -->
            <main class="flex-1 p-4">
                <!-- Driver Status Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Online Drivers</p>
                                <p class="text-3xl font-bold text-green-600" id="online-drivers">3</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Active Tracking</p>
                                <p class="text-3xl font-bold text-blue-600" id="active-tracking">2</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Violations Today</p>
                                <p class="text-3xl font-bold text-red-600" id="violations-today">5</p>
                            </div>
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Driver List -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Active Drivers -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-3 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Active Drivers</h3>
                            <p class="text-sm text-gray-600 mt-1">Currently online and tracking</p>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4" id="active-drivers-list">
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-green-600 font-bold">B</span>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Budi Santoso</h4>
                                            <p class="text-sm text-gray-600">B 1234 ABC • DRV001</p>
                                            <p class="text-xs text-green-600">Online • Moving</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500">Last seen: 2 min ago</p>
                                        <div class="flex space-x-2 mt-2">
                                            <button class="text-blue-600 hover:text-blue-900 text-sm">Track</button>
                                            <button class="text-green-600 hover:text-green-900 text-sm">Message</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-green-600 font-bold">A</span>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Ahmad Wijaya</h4>
                                            <p class="text-sm text-gray-600">B 9012 GHI • DRV003</p>
                                            <p class="text-xs text-green-600">Online • Moving</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500">Last seen: 1 min ago</p>
                                        <div class="flex space-x-2 mt-2">
                                            <button class="text-blue-600 hover:text-blue-900 text-sm">Track</button>
                                            <button class="text-green-600 hover:text-green-900 text-sm">Message</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Driver Performance -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-3 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Driver Performance</h3>
                            <p class="text-sm text-gray-600 mt-1">Performance metrics and ratings</p>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4" id="driver-performance-list">
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-gray-600 font-bold">B</span>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Budi Santoso</h4>
                                            <p class="text-sm text-gray-600">DRV001</p>
                                            <div class="flex items-center mt-1">
                                                <div class="flex text-yellow-400">
                                                    <span>★★★★★</span>
                                                </div>
                                                <span class="text-xs text-gray-500 ml-2">4.8/5</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-green-600">Excellent</p>
                                        <p class="text-xs text-gray-500">0 violations</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-gray-600 font-bold">S</span>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Siti Rahayu</h4>
                                            <p class="text-sm text-gray-600">DRV002</p>
                                            <div class="flex items-center mt-1">
                                                <div class="flex text-yellow-400">
                                                    <span>★★★★☆</span>
                                                </div>
                                                <span class="text-xs text-gray-500 ml-2">4.2/5</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-yellow-600">Good</p>
                                        <p class="text-xs text-gray-500">2 violations</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-gray-600 font-bold">A</span>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-900">Ahmad Wijaya</h4>
                                            <p class="text-sm text-gray-600">DRV003</p>
                                            <div class="flex items-center mt-1">
                                                <div class="flex text-yellow-400">
                                                    <span>★★★★★</span>
                                                </div>
                                                <span class="text-xs text-gray-500 ml-2">4.9/5</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-green-600">Excellent</p>
                                        <p class="text-xs text-gray-500">0 violations</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="mt-8 bg-white rounded-lg shadow">
                    <div class="px-6 py-3 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                        <p class="text-sm text-gray-600 mt-1">Latest driver activities and updates</p>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4" id="recent-activity-list">
                            <div class="flex items-center p-4 border border-gray-200 rounded-lg">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900"><span class="font-medium">Budi Santoso</span> started GPS tracking</p>
                                    <p class="text-xs text-gray-500">2 minutes ago</p>
                                </div>
                            </div>

                            <div class="flex items-center p-4 border border-gray-200 rounded-lg">
                                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-4">
                                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900"><span class="font-medium">Siti Rahayu</span> violated parking rules</p>
                                    <p class="text-xs text-gray-500">15 minutes ago</p>
                                </div>
                            </div>

                            <div class="flex items-center p-4 border border-gray-200 rounded-lg">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900"><span class="font-medium">Ahmad Wijaya</span> completed route</p>
                                    <p class="text-xs text-gray-500">1 hour ago</p>
                                </div>
                            </div>
                        </div>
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
        
        updateTime();
        setInterval(updateTime, 1000);

        // Load driver monitoring data
        async function loadDriverData() {
            try {
                // Here you would fetch data from your API
                console.log('Loading driver monitoring data...');
            } catch (error) {
                console.error('Error loading driver data:', error);
            }
        }

        loadDriverData();

        // Auto-refresh data every 30 seconds
        setInterval(() => {
            loadDriverData();
        }, 30000);

        // Add functionality to buttons
        document.addEventListener('DOMContentLoaded', function() {
            // Send Message button
            const sendMessageBtn = document.querySelector('button:contains("Send Message")');
            if (sendMessageBtn) {
                sendMessageBtn.addEventListener('click', function() {
                    sendMessageToAll();
                });
            }

            // Action buttons in driver lists
            document.addEventListener('click', function(e) {
                if (e.target.textContent === 'Track') {
                    e.preventDefault();
                    const driverId = e.target.dataset.driverId || '1';
                    trackDriver(driverId);
                } else if (e.target.textContent === 'Message') {
                    e.preventDefault();
                    const driverId = e.target.dataset.driverId || '1';
                    sendMessageToDriver(driverId);
                }
            });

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

        function sendMessageToAll() {
            const message = prompt('Masukkan pesan untuk semua driver:');
            if (message) {
                alert(`Pesan "${message}" berhasil dikirim ke semua driver!`);
                // Here you would make an API call to send message to all drivers
            }
        }

        function trackDriver(driverId) {
            window.location.href = `/admin/map?driver=${driverId}`;
        }

        function sendMessageToDriver(driverId) {
            const message = prompt(`Masukkan pesan untuk driver ${driverId}:`);
            if (message) {
                alert(`Pesan "${message}" berhasil dikirim ke driver ${driverId}!`);
                // Here you would make an API call to send message to specific driver
            }
        }
    </script>
</body>
</html>