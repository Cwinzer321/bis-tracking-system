<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Sistem Tracking Bus</title>
    
    <!-- Tailwind CSS CDN - Direct Solution -->
    <script src="https://cdn.tailwindcss.com/3.4.0"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#16A34A',
                        secondary: '#FFFFFF'
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <div class="bg-white shadow-lg border-b border-gray-200">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-tachometer-alt text-primary mr-3"></i>
                            Dashboard
                        </h1>
                        <p class="text-gray-600">Ringkasan statistik dan informasi umum sistem pemantauan kendaraan</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button onclick="location.reload()" class="p-3 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md" title="Refresh Data">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                        <div class="text-sm text-gray-500 bg-gray-100 px-3 py-2 rounded-lg">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            {{ now()->format('l, d F Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="p-6">
            <div class="space-y-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <i class="fas fa-bus text-blue-600 text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Kendaraan</p>
                                <p class="text-2xl font-bold text-gray-900">25</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-100 rounded-lg">
                                <i class="fas fa-check-circle text-green-600 text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Kendaraan Aktif</p>
                                <p class="text-2xl font-bold text-gray-900">18</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="p-2 bg-yellow-100 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-yellow-600 text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Pelanggaran Hari Ini</p>
                                <p class="text-2xl font-bold text-gray-900">7</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                        <div class="flex items-center">
                            <div class="p-2 bg-purple-100 rounded-lg">
                                <i class="fas fa-route text-purple-600 text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Rute Aktif</p>
                                <p class="text-2xl font-bold text-gray-900">12</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Violations Chart -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-chart-pie mr-3 text-primary"></i>
                            Pelanggaran Berdasarkan Tingkat Keparahan
                        </h3>
                        <div class="h-64">
                            <canvas id="violationsChart"></canvas>
                        </div>
                    </div>

                    <!-- Status Chart -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-chart-donut mr-3 text-primary"></i>
                            Status Kendaraan
                        </h3>
                        <div class="h-64">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-xl shadow-lg">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-history mr-3 text-primary"></i>
                            Aktivitas Terbaru
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center p-4 bg-green-50 rounded-lg border border-green-200">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-bus text-green-600 text-lg"></i>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-medium text-green-800">Bus B001 memulai perjalanan</p>
                                    <p class="text-xs text-green-600">Driver: John Doe - 2 menit yang lalu</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-yellow-600 text-lg"></i>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-medium text-yellow-800">Pelanggaran kecepatan terdeteksi</p>
                                    <p class="text-xs text-yellow-600">Bus B003 - 5 menit yang lalu</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center p-4 bg-blue-50 rounded-lg border border-blue-200">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-blue-600 text-lg"></i>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-medium text-blue-800">Update lokasi bus B005</p>
                                    <p class="text-xs text-blue-600">Lokasi: Jl. Sudirman - 8 menit yang lalu</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center p-4 bg-red-50 rounded-lg border border-red-200">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-wrench text-red-600 text-lg"></i>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-medium text-red-800">Bus B007 masuk maintenance</p>
                                    <p class="text-xs text-red-600">Driver: Alice Brown - 15 menit yang lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-bolt mr-3 text-primary"></i>
                        Aksi Cepat
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <button onclick="window.location.href='/admin/map-clean'" class="p-4 bg-blue-50 hover:bg-blue-100 rounded-lg border border-blue-200 transition-colors duration-200 text-left">
                            <i class="fas fa-map text-blue-600 text-xl mb-2"></i>
                            <p class="font-medium text-blue-800">Lihat Peta</p>
                            <p class="text-xs text-blue-600">Peta real-time</p>
                        </button>
                        
                        <button onclick="window.location.href='/admin/vehicles'" class="p-4 bg-green-50 hover:bg-green-100 rounded-lg border border-green-200 transition-colors duration-200 text-left">
                            <i class="fas fa-bus text-green-600 text-xl mb-2"></i>
                            <p class="font-medium text-green-800">Kelola Kendaraan</p>
                            <p class="text-xs text-green-600">Data kendaraan</p>
                        </button>
                        
                        <button onclick="window.location.href='/admin/violations'" class="p-4 bg-yellow-50 hover:bg-yellow-100 rounded-lg border border-yellow-200 transition-colors duration-200 text-left">
                            <i class="fas fa-exclamation-triangle text-yellow-600 text-xl mb-2"></i>
                            <p class="font-medium text-yellow-800">Lihat Pelanggaran</p>
                            <p class="text-xs text-yellow-600">Data pelanggaran</p>
                        </button>
                        
                        <button onclick="window.location.href='/admin/reports-fixed'" class="p-4 bg-purple-50 hover:bg-purple-100 rounded-lg border border-purple-200 transition-colors duration-200 text-left">
                            <i class="fas fa-chart-bar text-purple-600 text-xl mb-2"></i>
                            <p class="font-medium text-purple-800">Laporan</p>
                            <p class="text-xs text-purple-600">Statistik & laporan</p>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Violations Chart
            const violationsCtx = document.getElementById('violationsChart').getContext('2d');
            new Chart(violationsCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Rendah', 'Sedang', 'Tinggi'],
                    datasets: [{
                        data: [15, 8, 3],
                        backgroundColor: [
                            '#10B981',
                            '#F59E0B',
                            '#EF4444'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Status Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: ['Aktif', 'Idle', 'Maintenance'],
                    datasets: [{
                        data: [18, 5, 2],
                        backgroundColor: [
                            '#10B981',
                            '#F59E0B',
                            '#EF4444'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
