<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - Sistem Tracking Bus</title>
    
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
                        <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-bus text-primary mr-3"></i>
                            Sistem Tracking Bus
                        </h1>
                        <p class="text-gray-600">Admin Panel - Semua Halaman dengan Styling Lengkap</p>
                    </div>
                    <div class="flex items-center space-x-4">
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
            <div class="space-y-8">
                <!-- Status Info -->
                <div class="bg-green-50 border border-green-200 rounded-xl p-6">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-600 text-2xl mr-4"></i>
                        <div>
                            <h3 class="text-lg font-semibold text-green-800">✅ Semua Halaman Sudah Diperbaiki!</h3>
                            <p class="text-green-700">Semua halaman admin sekarang menggunakan Tailwind CSS CDN dan memiliki styling yang lengkap.</p>
                        </div>
                    </div>
                </div>

                <!-- Main Pages -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Dashboard -->
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-200">
                        <div class="flex items-center mb-4">
                            <div class="p-3 bg-blue-100 rounded-lg">
                                <i class="fas fa-tachometer-alt text-blue-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Dashboard</h3>
                                <p class="text-sm text-gray-600">Ringkasan statistik sistem</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Halaman dashboard dengan statistik lengkap, charts interaktif, dan aktivitas terbaru.</p>
                        <div class="flex space-x-2">
                            <a href="/admin/dashboard-cdn" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 text-center">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                Buka Dashboard
                            </a>
                        </div>
                    </div>

                    <!-- Map -->
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-200">
                        <div class="flex items-center mb-4">
                            <div class="p-3 bg-green-100 rounded-lg">
                                <i class="fas fa-map-marked-alt text-green-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Peta Real-time</h3>
                                <p class="text-sm text-gray-600">Pemantauan lokasi bus</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Peta real-time dengan OpenStreetMap, markers bus, dan data dummy untuk demo.</p>
                        <div class="flex space-x-2">
                            <a href="/admin/map-clean" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 text-center">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                Buka Peta
                            </a>
                        </div>
                    </div>

                    <!-- Vehicles -->
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-200">
                        <div class="flex items-center mb-4">
                            <div class="p-3 bg-purple-100 rounded-lg">
                                <i class="fas fa-bus text-purple-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Kelola Kendaraan</h3>
                                <p class="text-sm text-gray-600">Manajemen data kendaraan</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Kelola data kendaraan, driver, rute, dan status dengan tabel interaktif.</p>
                        <div class="flex space-x-2">
                            <a href="/admin/vehicles-cdn" class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors duration-200 text-center">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                Buka Kendaraan
                            </a>
                        </div>
                    </div>

                    <!-- Violations -->
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-200">
                        <div class="flex items-center mb-4">
                            <div class="p-3 bg-red-100 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Kelola Pelanggaran</h3>
                                <p class="text-sm text-gray-600">Manajemen data pelanggaran</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Kelola data pelanggaran, status, tingkat keparahan, dan notifikasi.</p>
                        <div class="flex space-x-2">
                            <a href="/admin/violations-cdn" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 text-center">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                Buka Pelanggaran
                            </a>
                        </div>
                    </div>

                    <!-- Reports -->
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-200">
                        <div class="flex items-center mb-4">
                            <div class="p-3 bg-yellow-100 rounded-lg">
                                <i class="fas fa-chart-bar text-yellow-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Laporan</h3>
                                <p class="text-sm text-gray-600">Statistik dan laporan</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Laporan dengan diagram interaktif, statistik pelanggaran, dan analisis data.</p>
                        <div class="flex space-x-2">
                            <a href="/admin/reports-fixed" class="flex-1 px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors duration-200 text-center">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                Buka Laporan
                            </a>
                        </div>
                    </div>

                    <!-- Test Pages -->
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-200">
                        <div class="flex items-center mb-4">
                            <div class="p-3 bg-indigo-100 rounded-lg">
                                <i class="fas fa-flask text-indigo-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Halaman Test</h3>
                                <p class="text-sm text-gray-600">Testing dan debugging</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-4">Halaman test untuk debugging CSS dan troubleshooting.</p>
                        <div class="flex space-x-2">
                            <a href="/css-fix" class="flex-1 px-3 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-200 text-center text-sm">
                                CSS Fix
                            </a>
                            <a href="/css-hybrid" class="flex-1 px-3 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-200 text-center text-sm">
                                CSS Hybrid
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Features Info -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-star mr-3 text-primary"></i>
                        Fitur yang Tersedia
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span class="text-sm text-green-800">Tailwind CSS CDN</span>
                        </div>
                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span class="text-sm text-green-800">Responsive Design</span>
                        </div>
                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span class="text-sm text-green-800">Interactive Charts</span>
                        </div>
                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span class="text-sm text-green-800">Real-time Map</span>
                        </div>
                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span class="text-sm text-green-800">Data Tables</span>
                        </div>
                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span class="text-sm text-green-800">SweetAlert2</span>
                        </div>
                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span class="text-sm text-green-800">Font Awesome Icons</span>
                        </div>
                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span class="text-sm text-green-800">OpenStreetMap</span>
                        </div>
                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span class="text-sm text-green-800">Dummy Data</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-link mr-3 text-primary"></i>
                        Quick Links
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="/admin/dashboard-cdn" class="p-4 bg-blue-50 hover:bg-blue-100 rounded-lg border border-blue-200 transition-colors duration-200 text-center">
                            <i class="fas fa-tachometer-alt text-blue-600 text-2xl mb-2"></i>
                            <p class="font-medium text-blue-800">Dashboard</p>
                        </a>
                        <a href="/admin/map-clean" class="p-4 bg-green-50 hover:bg-green-100 rounded-lg border border-green-200 transition-colors duration-200 text-center">
                            <i class="fas fa-map text-green-600 text-2xl mb-2"></i>
                            <p class="font-medium text-green-800">Peta</p>
                        </a>
                        <a href="/admin/vehicles-cdn" class="p-4 bg-purple-50 hover:bg-purple-100 rounded-lg border border-purple-200 transition-colors duration-200 text-center">
                            <i class="fas fa-bus text-purple-600 text-2xl mb-2"></i>
                            <p class="font-medium text-purple-800">Kendaraan</p>
                        </a>
                        <a href="/admin/violations-cdn" class="p-4 bg-red-50 hover:bg-red-100 rounded-lg border border-red-200 transition-colors duration-200 text-center">
                            <i class="fas fa-exclamation-triangle text-red-600 text-2xl mb-2"></i>
                            <p class="font-medium text-red-800">Pelanggaran</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        console.log('🎉 Admin Panel Index Loaded');
        console.log('✅ All pages now have complete styling');
        console.log('🚀 Ready for production use');
    </script>
</body>
</html>
