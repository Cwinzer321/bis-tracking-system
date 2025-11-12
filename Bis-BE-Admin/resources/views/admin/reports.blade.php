<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laporan - Sistem Tracking BIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                    
                    <a href="/admin/reports" class="flex items-center px-3 py-2 text-green-700 bg-green-50 border-r-3 border-green-600 rounded-md text-sm font-medium">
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
                            <h1 class="text-xl font-bold text-gray-900">Laporan & Analisis</h1>
                            <p class="text-xs text-gray-600 mt-0.5">Buat laporan dan analisis data tracking</p>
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

            <!-- Reports Content -->
            <div class="main-content-wrapper">
                <main class="p-4 bg-gray-50 main-content-scrollable">
                <!-- Summary Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-600">Total Pelanggaran</p>
                                <p class="text-xl font-bold text-gray-900" id="total-violations">0</p>
                                <p class="text-xs text-red-600">+12% dari bulan lalu</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-600">Rata-rata Waktu Respon</p>
                                <p class="text-xl font-bold text-gray-900" id="avg-response">3.2 menit</p>
                                <p class="text-xs text-green-600">-8% dari bulan lalu</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-600">Tingkat Kepatuhan</p>
                                <p class="text-xl font-bold text-gray-900" id="compliance-rate">87%</p>
                                <p class="text-xs text-green-600">+5% dari bulan lalu</p>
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
                                <p class="text-xs font-medium text-gray-600">Jam Aktif</p>
                                <p class="text-xl font-bold text-gray-900" id="active-hours">156j</p>
                                <p class="text-xs text-blue-600">Bulan ini</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section - Layout: 2 charts di kiri, legend di kanan -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
                    <!-- Left: 2 Charts -->
                    <div class="lg:col-span-2 space-y-4">
                        <!-- Violations Chart -->
                        <div class="bg-white rounded-lg shadow-sm p-4">
                            <h3 class="text-sm font-bold text-gray-900 mb-3">Pelanggaran Berdasarkan Waktu</h3>
                            <div class="relative" style="height: 200px;">
                                <canvas id="violationsChart"></canvas>
                            </div>
                        </div>

                        <!-- Driver Performance Chart -->
                        <div class="bg-white rounded-lg shadow-sm p-4">
                            <h3 class="text-sm font-bold text-gray-900 mb-3">Kinerja Sopir</h3>
                            <div class="relative" style="height: 200px;">
                                <canvas id="driverChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Legend/Keterangan -->
                    <div class="space-y-4">
                        <!-- Violations Legend -->
                        <div class="bg-white rounded-lg shadow-sm p-4">
                            <h3 class="text-sm font-bold text-gray-900 mb-3">Keterangan Pelanggaran</h3>
                            <div class="space-y-2">
                                <div class="flex items-center text-xs">
                                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                    <span class="text-gray-700">Senin: 12</span>
                                </div>
                                <div class="flex items-center text-xs">
                                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                    <span class="text-gray-700">Selasa: 19</span>
                                </div>
                                <div class="flex items-center text-xs">
                                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                    <span class="text-gray-700">Rabu: 3</span>
                                </div>
                                <div class="flex items-center text-xs">
                                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                    <span class="text-gray-700">Kamis: 5</span>
                                </div>
                                <div class="flex items-center text-xs">
                                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                    <span class="text-gray-700">Jumat: 2</span>
                                </div>
                                <div class="flex items-center text-xs">
                                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                    <span class="text-gray-700">Sabtu: 3</span>
                                </div>
                                <div class="flex items-center text-xs">
                                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                    <span class="text-gray-700">Minggu: 7</span>
                                </div>
                            </div>
                        </div>

                        <!-- Driver Performance Legend -->
                        <div class="bg-white rounded-lg shadow-sm p-4">
                            <h3 class="text-sm font-bold text-gray-900 mb-3">Keterangan Kinerja</h3>
                            <div class="space-y-2">
                                <div class="flex items-center text-xs">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                    <span class="text-gray-700">Sangat Baik: 45%</span>
                                </div>
                                <div class="flex items-center text-xs">
                                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                                    <span class="text-gray-700">Baik: 30%</span>
                                </div>
                                <div class="flex items-center text-xs">
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                                    <span class="text-gray-700">Cukup: 20%</span>
                                </div>
                                <div class="flex items-center text-xs">
                                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                    <span class="text-gray-700">Kurang: 5%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Reports Table -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-4 py-3 border-b border-gray-200 bg-green-50">
                        <h2 class="text-base font-bold text-gray-900">Laporan Terbaru</h2>
                        <p class="text-xs text-gray-600 mt-0.5">Laporan dan analisis yang telah dibuat</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Laporan</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Dibuat</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-2">
                                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </div>
                                            <div class="text-sm text-gray-900">Laporan Pelanggaran Harian</div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                        22 Okt 2025, 14:30
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Selesai
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                                        <button onclick="viewReport('violations-daily', 'Laporan Pelanggaran Harian', '22 Okt 2025, 14:30')" class="text-blue-600 hover:text-blue-900 mr-2 text-xs">Lihat</button>
                                        <button onclick="downloadReport('violations-daily', 'Laporan Pelanggaran Harian')" class="text-green-600 hover:text-green-900 text-xs">Unduh</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-2">
                                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                                </svg>
                                            </div>
                                            <div class="text-sm text-gray-900">Ringkasan Kinerja Mingguan</div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                        21 Okt 2025, 16:45
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Selesai
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                                        <button onclick="viewReport('performance-weekly', 'Ringkasan Kinerja Mingguan', '21 Okt 2025, 16:45')" class="text-blue-600 hover:text-blue-900 mr-2 text-xs">Lihat</button>
                                        <button onclick="downloadReport('performance-weekly', 'Ringkasan Kinerja Mingguan')" class="text-green-600 hover:text-green-900 text-xs">Unduh</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-2">
                                                <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                                </svg>
                                            </div>
                                            <div class="text-sm text-gray-900">Laporan Penggunaan Kendaraan</div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                        20 Okt 2025, 10:15
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Selesai
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                                        <button onclick="viewReport('vehicle-usage', 'Laporan Penggunaan Kendaraan', '20 Okt 2025, 10:15')" class="text-blue-600 hover:text-blue-900 mr-2 text-xs">Lihat</button>
                                        <button onclick="downloadReport('vehicle-usage', 'Laporan Penggunaan Kendaraan')" class="text-green-600 hover:text-green-900 text-xs">Unduh</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                </main>
            </div>
        </div>
    </div>

    <!-- Modal View Report -->
    <div id="report-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900" id="modal-title">Detail Laporan</h3>
                <button onclick="closeReportModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="p-6" id="modal-content">
                <!-- Content will be loaded here -->
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                <button onclick="closeReportModal()" class="px-4 py-2 text-sm text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors">
                    Tutup
                </button>
                <button onclick="printReport()" class="px-4 py-2 text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-md transition-colors">
                    Cetak
                </button>
                <button onclick="downloadFromModal()" class="px-4 py-2 text-sm text-white bg-green-600 hover:bg-green-700 rounded-md transition-colors">
                    Unduh PDF
                </button>
            </div>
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

        // Violations Chart (smaller, no legend)
        const violationsCtx = document.getElementById('violationsChart').getContext('2d');
        new Chart(violationsCtx, {
            type: 'line',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Pelanggaran',
                    data: [12, 19, 3, 5, 2, 3, 7],
                    borderColor: 'rgb(239, 68, 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });

        // Driver Performance Chart (smaller doughnut, no legend)
        const driverCtx = document.getElementById('driverChart').getContext('2d');
        new Chart(driverCtx, {
            type: 'doughnut',
            data: {
                labels: ['Sangat Baik', 'Baik', 'Cukup', 'Kurang'],
                datasets: [{
                    data: [45, 30, 20, 5],
                    backgroundColor: [
                        'rgb(34, 197, 94)',
                        'rgb(59, 130, 246)',
                        'rgb(251, 191, 36)',
                        'rgb(239, 68, 68)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // View Report Modal Functions
        let currentReportId = null;
        let currentReportTitle = null;

        function viewReport(reportId, reportTitle, reportDate) {
            currentReportId = reportId;
            currentReportTitle = reportTitle;
            
            const modal = document.getElementById('report-modal');
            const modalTitle = document.getElementById('modal-title');
            const modalContent = document.getElementById('modal-content');
            
            modalTitle.textContent = reportTitle;
            
            // Load report data based on type
            let content = '';
            
            switch(reportId) {
                case 'violations-daily':
                    content = `
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-600 mb-2"><strong>Tanggal Dibuat:</strong> ${reportDate}</p>
                                <p class="text-sm text-gray-600"><strong>Jenis:</strong> Laporan Harian</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-red-50 p-4 rounded-lg">
                                    <p class="text-xs text-gray-600">Total Pelanggaran</p>
                                    <p class="text-2xl font-bold text-red-600">26</p>
                                </div>
                                <div class="bg-yellow-50 p-4 rounded-lg">
                                    <p class="text-xs text-gray-600">Pelanggaran Pending</p>
                                    <p class="text-2xl font-bold text-yellow-600">12</p>
                                </div>
                            </div>
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <h4 class="text-sm font-bold text-gray-900 mb-3">Ringkasan Pelanggaran</h4>
                                <p class="text-sm text-gray-700">Laporan ini mencakup semua pelanggaran yang terjadi pada hari ini, termasuk pelanggaran berhenti sembarangan, kecepatan berlebihan, dan pelanggaran lainnya.</p>
                            </div>
                        </div>
                    `;
                    break;
                case 'performance-weekly':
                    content = `
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-600 mb-2"><strong>Tanggal Dibuat:</strong> ${reportDate}</p>
                                <p class="text-sm text-gray-600"><strong>Jenis:</strong> Laporan Mingguan</p>
                            </div>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <p class="text-xs text-gray-600">Sangat Baik</p>
                                    <p class="text-2xl font-bold text-green-600">45%</p>
                                </div>
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <p class="text-xs text-gray-600">Baik</p>
                                    <p class="text-2xl font-bold text-blue-600">30%</p>
                                </div>
                                <div class="bg-yellow-50 p-4 rounded-lg">
                                    <p class="text-xs text-gray-600">Cukup</p>
                                    <p class="text-2xl font-bold text-yellow-600">20%</p>
                                </div>
                            </div>
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <h4 class="text-sm font-bold text-gray-900 mb-3">Ringkasan Kinerja</h4>
                                <p class="text-sm text-gray-700">Laporan ini menampilkan kinerja sopir selama seminggu terakhir, termasuk rating, jumlah pelanggaran, dan waktu aktif.</p>
                            </div>
                        </div>
                    `;
                    break;
                case 'vehicle-usage':
                    content = `
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-600 mb-2"><strong>Tanggal Dibuat:</strong> ${reportDate}</p>
                                <p class="text-sm text-gray-600"><strong>Jenis:</strong> Laporan Kendaraan</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <p class="text-xs text-gray-600">Total Kendaraan</p>
                                    <p class="text-2xl font-bold text-blue-600">6</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <p class="text-xs text-gray-600">Kendaraan Aktif</p>
                                    <p class="text-2xl font-bold text-green-600">4</p>
                                </div>
                            </div>
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <h4 class="text-sm font-bold text-gray-900 mb-3">Ringkasan Penggunaan</h4>
                                <p class="text-sm text-gray-700">Laporan ini menampilkan penggunaan kendaraan selama periode tertentu, termasuk jumlah kendaraan aktif, perawatan, dan offline.</p>
                            </div>
                        </div>
                    `;
                    break;
                default:
                    content = '<p class="text-sm text-gray-500">Data laporan tidak tersedia</p>';
            }
            
            modalContent.innerHTML = content;
            modal.classList.remove('hidden');
        }

        function closeReportModal() {
            const modal = document.getElementById('report-modal');
            modal.classList.add('hidden');
            currentReportId = null;
            currentReportTitle = null;
        }

        function printReport() {
            if (!currentReportId) return;
            
            const printWindow = window.open('', '_blank');
            const modalContent = document.getElementById('modal-content').innerHTML;
            const modalTitle = document.getElementById('modal-title').textContent;
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>${modalTitle}</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        h1 { color: #333; }
                        .grid { display: grid; }
                        .bg-gray-50 { background: #f9fafb; padding: 10px; margin: 10px 0; }
                        .bg-red-50 { background: #fef2f2; padding: 10px; }
                        .bg-green-50 { background: #f0fdf4; padding: 10px; }
                        .bg-blue-50 { background: #eff6ff; padding: 10px; }
                        .bg-yellow-50 { background: #fefce8; padding: 10px; }
                        @media print {
                            body { margin: 0; }
                        }
                    </style>
                </head>
                <body>
                    <h1>${modalTitle}</h1>
                    ${modalContent}
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }

        function downloadReport(reportId, reportTitle) {
            // Show loading
            const loadingMsg = document.createElement('div');
            loadingMsg.className = 'fixed top-4 right-4 bg-blue-600 text-white px-4 py-2 rounded-lg shadow-lg z-50';
            loadingMsg.textContent = 'Mengunduh laporan...';
            document.body.appendChild(loadingMsg);
            
            // Generate report data
            let reportData = {
                title: reportTitle,
                date: new Date().toLocaleDateString('id-ID'),
                type: reportId,
                generated_at: new Date().toISOString()
            };
            
            // Create and download as JSON (or you can generate PDF/Excel)
            const dataStr = JSON.stringify(reportData, null, 2);
            const dataBlob = new Blob([dataStr], { type: 'application/json' });
            const url = URL.createObjectURL(dataBlob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `${reportTitle.replace(/\s+/g, '_')}_${new Date().toISOString().split('T')[0]}.json`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            
            // Remove loading message
            setTimeout(() => {
                if (document.body.contains(loadingMsg)) {
                    document.body.removeChild(loadingMsg);
                }
            }, 2000);
            
            // Show success message
            const successMsg = document.createElement('div');
            successMsg.className = 'fixed top-4 right-4 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg z-50';
            successMsg.textContent = `Laporan "${reportTitle}" berhasil diunduh!`;
            document.body.appendChild(successMsg);
            setTimeout(() => {
                if (document.body.contains(successMsg)) {
                    document.body.removeChild(successMsg);
                }
            }, 3000);
        }

        function downloadFromModal() {
            if (currentReportId && currentReportTitle) {
                downloadReport(currentReportId, currentReportTitle);
            }
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('report-modal');
            if (e.target === modal) {
                closeReportModal();
            }
        });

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
        setInterval(updateTime, 1000);
    </script>
</body>
</html>
