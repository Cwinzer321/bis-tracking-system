<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Violations - BIS Tracking System</title>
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
                    
                    <a href="/admin/violations" class="flex items-center px-4 py-3 text-gray-700 bg-green-50 border-r-4 border-green-600 rounded-lg">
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
                            <h1 class="text-xl font-bold text-gray-900">Violations</h1>
                            <p class="text-gray-600">Monitor and manage traffic violations</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <button class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                                Send Warning
                            </button>
                            <div class="text-sm text-gray-500">
                                <span id="current-time"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Violations Content -->
            <main class="flex-1 p-4">
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Violations</p>
                                <p class="text-2xl font-semibold text-gray-900" id="total-violations">12</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Pending</p>
                                <p class="text-2xl font-semibold text-gray-900" id="pending-violations">8</p>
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
                                <p class="text-sm font-medium text-gray-600">Resolved</p>
                                <p class="text-2xl font-semibold text-gray-900" id="resolved-violations">4</p>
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
                                <p class="text-sm font-medium text-gray-600">Today</p>
                                <p class="text-2xl font-semibold text-gray-900" id="today-violations">3</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Violations List -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-3 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Recent Violations</h2>
                        <p class="text-sm text-gray-600 mt-1">Monitor traffic violations and send warnings</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Driver</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Violation</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="violations-list">
                                <tr>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center mr-4">
                                                <span class="text-gray-600 font-bold text-sm">B</span>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">Budi Santoso</div>
                                                <div class="text-sm text-gray-500">DRV001</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">B 1234 ABC</div>
                                        <div class="text-sm text-gray-500">Mercedes Benz</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Berhenti Sembarangan</div>
                                        <div class="text-sm text-gray-500">Jl. Sudirman No. 123</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">8 menit</div>
                                        <div class="text-sm text-gray-500">14:30 - 14:38</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            Pending
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium">
                                        <button class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                        <button class="text-green-600 hover:text-green-900 mr-3">Send Warning</button>
                                        <button class="text-gray-600 hover:text-gray-900">Resolve</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center mr-4">
                                                <span class="text-gray-600 font-bold text-sm">S</span>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">Siti Rahayu</div>
                                                <div class="text-sm text-gray-500">DRV002</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">B 5678 DEF</div>
                                        <div class="text-sm text-gray-500">Scania</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Berhenti Sembarangan</div>
                                        <div class="text-sm text-gray-500">Jl. Thamrin No. 45</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">12 menit</div>
                                        <div class="text-sm text-gray-500">13:15 - 13:27</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Warning Sent
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium">
                                        <button class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                        <button class="text-gray-600 hover:text-gray-900">Resolve</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center mr-4">
                                                <span class="text-gray-600 font-bold text-sm">A</span>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">Ahmad Wijaya</div>
                                                <div class="text-sm text-gray-500">DRV003</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">B 9012 GHI</div>
                                        <div class="text-sm text-gray-500">Volvo</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Berhenti Sembarangan</div>
                                        <div class="text-sm text-gray-500">Jl. Gatot Subroto No. 78</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">6 menit</div>
                                        <div class="text-sm text-gray-500">12:45 - 12:51</div>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Resolved
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm font-medium">
                                        <button class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                        <button class="text-gray-400 cursor-not-allowed">Resolved</button>
                                    </td>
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
            document.getElementById('current-time').textContent = timeString;
        }
        
        updateTime();
        setInterval(updateTime, 1000);

        // Load violations data
        async function loadViolationsData() {
            try {
                const response = await fetch('/api/admin/violations');
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('total-violations').textContent = data.statistics.total || 0;
                    document.getElementById('pending-violations').textContent = data.statistics.pending || 0;
                    document.getElementById('resolved-violations').textContent = data.statistics.resolved || 0;
                    document.getElementById('today-violations').textContent = data.statistics.today || 0;
                }
            } catch (error) {
                console.error('Error loading violations data:', error);
            }
        }

        loadViolationsData();

        // Add functionality to buttons
        document.addEventListener('DOMContentLoaded', function() {
            // Send Warning button
            const sendWarningBtn = document.querySelector('button:contains("Send Warning")');
            if (sendWarningBtn) {
                sendWarningBtn.addEventListener('click', function() {
                    sendWarningToAll();
                });
            }

            // Action buttons in table
            document.addEventListener('click', function(e) {
                if (e.target.textContent === 'View') {
                    e.preventDefault();
                    const row = e.target.closest('tr');
                    const violationId = row.dataset.violationId || '1';
                    viewViolation(violationId);
                } else if (e.target.textContent === 'Send Warning') {
                    e.preventDefault();
                    const row = e.target.closest('tr');
                    const violationId = row.dataset.violationId || '1';
                    sendWarning(violationId);
                } else if (e.target.textContent === 'Resolve') {
                    e.preventDefault();
                    const row = e.target.closest('tr');
                    const violationId = row.dataset.violationId || '1';
                    resolveViolation(violationId);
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

        function sendWarningToAll() {
            if (confirm('Kirim peringatan ke semua driver yang melanggar?')) {
                alert('Peringatan berhasil dikirim ke semua driver!');
                // Here you would make an API call to send warnings
            }
        }

        function viewViolation(violationId) {
            alert(`View violation ${violationId} - Detail akan ditampilkan!`);
        }

        function sendWarning(violationId) {
            if (confirm(`Kirim peringatan untuk violation ${violationId}?`)) {
                alert(`Peringatan berhasil dikirim untuk violation ${violationId}!`);
                // Here you would make an API call to send warning
            }
        }

        function resolveViolation(violationId) {
            if (confirm(`Resolve violation ${violationId}?`)) {
                alert(`Violation ${violationId} berhasil diresolve!`);
                // Here you would make an API call to resolve violation
                location.reload(); // Refresh to update the list
            }
        }
    </script>
</body>
</html>