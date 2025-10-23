<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Kendaraan - Sistem Tracking Bus</title>
    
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
                            <i class="fas fa-bus text-primary mr-3"></i>
                            Kelola Kendaraan
                        </h1>
                        <p class="text-gray-600">Manajemen data kendaraan dan driver</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button onclick="location.reload()" class="p-3 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md" title="Refresh Data">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                        <button onclick="addVehicle()" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Kendaraan
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="p-6">
            <div class="space-y-6">
                <!-- Filters -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-filter mr-3 text-primary"></i>
                        Filter & Pencarian
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cari Kendaraan</label>
                            <input type="text" id="searchInput" placeholder="Nomor bus, driver, atau rute..." class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="statusFilter" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Semua Status</option>
                                <option value="active">Aktif</option>
                                <option value="idle">Idle</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rute</label>
                            <select id="routeFilter" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Semua Rute</option>
                                <option value="1">Rute 1 - Kota A ke Kota B</option>
                                <option value="2">Rute 2 - Kota B ke Kota C</option>
                                <option value="3">Rute 3 - Kota C ke Kota A</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button onclick="applyFilters()" class="w-full px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-search mr-2"></i>
                                Terapkan Filter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Vehicles Table -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-list mr-3 text-primary"></i>
                            Daftar Kendaraan
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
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
                            <tbody id="vehiclesTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Data will be loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Menampilkan <span class="font-medium">1</span> sampai <span class="font-medium">10</span> dari <span class="font-medium">25</span> hasil
                        </div>
                        <div class="flex space-x-2">
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                Sebelumnya
                            </button>
                            <button class="px-3 py-2 text-sm font-medium text-white bg-primary border border-transparent rounded-lg">
                                1
                            </button>
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                2
                            </button>
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                3
                            </button>
                            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                Selanjutnya
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sample data
        const vehiclesData = [
            {
                id: 1,
                bus_number: 'B001',
                driver_name: 'John Doe',
                driver_phone: '081234567890',
                route: 'Rute 1 - Kota A ke Kota B',
                status: 'active',
                location: 'Jl. Sudirman, Jakarta',
                last_update: '2024-01-15 14:30:00',
                speed: 45
            },
            {
                id: 2,
                bus_number: 'B002',
                driver_name: 'Jane Smith',
                driver_phone: '081234567891',
                route: 'Rute 2 - Kota B ke Kota C',
                status: 'idle',
                location: 'Terminal Bus Jakarta',
                last_update: '2024-01-15 14:25:00',
                speed: 0
            },
            {
                id: 3,
                bus_number: 'B003',
                driver_name: 'Bob Johnson',
                driver_phone: '081234567892',
                route: 'Rute 3 - Kota C ke Kota A',
                status: 'maintenance',
                location: 'Bengkel Pusat',
                last_update: '2024-01-15 10:15:00',
                speed: 0
            },
            {
                id: 4,
                bus_number: 'B004',
                driver_name: 'Alice Brown',
                driver_phone: '081234567893',
                route: 'Rute 1 - Kota A ke Kota B',
                status: 'active',
                location: 'Jl. Thamrin, Jakarta',
                last_update: '2024-01-15 14:28:00',
                speed: 38
            },
            {
                id: 5,
                bus_number: 'B005',
                driver_name: 'Charlie Wilson',
                driver_phone: '081234567894',
                route: 'Rute 2 - Kota B ke Kota C',
                status: 'active',
                location: 'Jl. Gatot Subroto, Jakarta',
                last_update: '2024-01-15 14:32:00',
                speed: 52
            }
        ];

        // Load vehicles data
        function loadVehiclesData() {
            const tbody = document.getElementById('vehiclesTableBody');
            tbody.innerHTML = '';

            vehiclesData.forEach(vehicle => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50 transition-colors duration-200';
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${vehicle.bus_number}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div>
                            <div class="text-sm font-medium text-gray-900">${vehicle.driver_name}</div>
                            <div class="text-sm text-gray-500">${vehicle.driver_phone}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${vehicle.route}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                            vehicle.status === 'active' ? 'bg-green-100 text-green-800' : 
                            vehicle.status === 'idle' ? 'bg-yellow-100 text-yellow-800' : 
                            'bg-red-100 text-red-800'
                        }">
                            <div class="w-2 h-2 bg-current rounded-full mr-2"></div>
                            ${vehicle.status}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${vehicle.location}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${new Date(vehicle.last_update).toLocaleString()}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <button onclick="viewVehicle(${vehicle.id})" class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50 transition-colors duration-200" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button onclick="editVehicle(${vehicle.id})" class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50 transition-colors duration-200" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteVehicle(${vehicle.id})" class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50 transition-colors duration-200" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Vehicle actions
        function addVehicle() {
            Swal.fire({
                title: 'Tambah Kendaraan',
                html: `
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Bus</label>
                            <input type="text" id="busNumber" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="B001">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Driver</label>
                            <input type="text" id="driverName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="John Doe">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                            <input type="text" id="driverPhone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="081234567890">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rute</label>
                            <select id="route" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="1">Rute 1 - Kota A ke Kota B</option>
                                <option value="2">Rute 2 - Kota B ke Kota C</option>
                                <option value="3">Rute 3 - Kota C ke Kota A</option>
                            </select>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Tambah',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#16A34A',
                customClass: {
                    popup: 'rounded-3xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Berhasil!', 'Kendaraan berhasil ditambahkan.', 'success');
                }
            });
        }

        function viewVehicle(id) {
            const vehicle = vehiclesData.find(v => v.id === id);
            Swal.fire({
                title: `Detail Kendaraan ${vehicle.bus_number}`,
                html: `
                    <div class="text-left space-y-3">
                        <div class="flex justify-between">
                            <span class="font-medium">Nomor Bus:</span>
                            <span>${vehicle.bus_number}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Driver:</span>
                            <span>${vehicle.driver_name}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Telepon:</span>
                            <span>${vehicle.driver_phone}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Rute:</span>
                            <span>${vehicle.route}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Status:</span>
                            <span class="px-2 py-1 rounded-full text-xs ${
                                vehicle.status === 'active' ? 'bg-green-100 text-green-800' : 
                                vehicle.status === 'idle' ? 'bg-yellow-100 text-yellow-800' : 
                                'bg-red-100 text-red-800'
                            }">${vehicle.status}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Lokasi:</span>
                            <span>${vehicle.location}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Kecepatan:</span>
                            <span>${vehicle.speed} km/h</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Update Terakhir:</span>
                            <span>${new Date(vehicle.last_update).toLocaleString()}</span>
                        </div>
                    </div>
                `,
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'rounded-3xl'
                }
            });
        }

        function editVehicle(id) {
            Swal.fire('Info', 'Fitur edit akan segera tersedia.', 'info');
        }

        function deleteVehicle(id) {
            Swal.fire({
                title: 'Hapus Kendaraan?',
                text: 'Apakah Anda yakin ingin menghapus kendaraan ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-3xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Dihapus!', 'Kendaraan berhasil dihapus.', 'success');
                }
            });
        }

        function applyFilters() {
            const search = document.getElementById('searchInput').value;
            const status = document.getElementById('statusFilter').value;
            const route = document.getElementById('routeFilter').value;
            
            console.log('Filters applied:', { search, status, route });
            // Implement filtering logic here
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            loadVehiclesData();
        });
    </script>
</body>
</html>
