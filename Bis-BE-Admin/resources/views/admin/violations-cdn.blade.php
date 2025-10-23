<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Pelanggaran - Sistem Tracking Bus</title>
    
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
                            <i class="fas fa-exclamation-triangle text-primary mr-3"></i>
                            Kelola Pelanggaran
                        </h1>
                        <p class="text-gray-600">Manajemen data pelanggaran dan notifikasi</p>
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
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                        <div class="flex items-center">
                            <div class="p-2 bg-red-100 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Pelanggaran</p>
                                <p class="text-2xl font-bold text-gray-900">26</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                        <div class="flex items-center">
                            <div class="p-2 bg-yellow-100 rounded-lg">
                                <i class="fas fa-clock text-yellow-600 text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Pending</p>
                                <p class="text-2xl font-bold text-gray-900">12</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <i class="fas fa-check-circle text-blue-600 text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Dikonfirmasi</p>
                                <p class="text-2xl font-bold text-gray-900">10</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-100 rounded-lg">
                                <i class="fas fa-check-double text-green-600 text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Selesai</p>
                                <p class="text-2xl font-bold text-gray-900">4</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-filter mr-3 text-primary"></i>
                        Filter & Pencarian
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cari Pelanggaran</label>
                            <input type="text" id="searchInput" placeholder="Nomor bus, driver, atau jenis..." class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="statusFilter" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Semua Status</option>
                                <option value="pending">Pending</option>
                                <option value="acknowledged">Dikonfirmasi</option>
                                <option value="resolved">Selesai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tingkat Keparahan</label>
                            <select id="severityFilter" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Semua Tingkat</option>
                                <option value="low">Rendah</option>
                                <option value="medium">Sedang</option>
                                <option value="high">Tinggi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                            <input type="date" id="dateFilter" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <div class="flex items-end">
                            <button onclick="applyFilters()" class="w-full px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-search mr-2"></i>
                                Terapkan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Violations Table -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-list mr-3 text-primary"></i>
                            Daftar Pelanggaran
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bus</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Driver</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Pelanggaran</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tingkat</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="violationsTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Data will be loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Menampilkan <span class="font-medium">1</span> sampai <span class="font-medium">10</span> dari <span class="font-medium">26</span> hasil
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
        const violationsData = [
            {
                id: 1,
                bus_number: 'B001',
                driver_name: 'John Doe',
                violation_type: 'Kecepatan Berlebihan',
                severity: 'high',
                status: 'pending',
                location: 'Jl. Sudirman, Jakarta',
                timestamp: '2024-01-15 14:30:00',
                speed: 85,
                speed_limit: 60
            },
            {
                id: 2,
                bus_number: 'B002',
                driver_name: 'Jane Smith',
                violation_type: 'Tidak Menggunakan Sabuk Pengaman',
                severity: 'medium',
                status: 'acknowledged',
                location: 'Jl. Thamrin, Jakarta',
                timestamp: '2024-01-15 14:25:00',
                speed: 45,
                speed_limit: 50
            },
            {
                id: 3,
                bus_number: 'B003',
                driver_name: 'Bob Johnson',
                violation_type: 'Melanggar Lampu Merah',
                severity: 'high',
                status: 'resolved',
                location: 'Jl. Gatot Subroto, Jakarta',
                timestamp: '2024-01-15 14:20:00',
                speed: 0,
                speed_limit: 0
            },
            {
                id: 4,
                bus_number: 'B004',
                driver_name: 'Alice Brown',
                violation_type: 'Kecepatan Berlebihan',
                severity: 'low',
                status: 'pending',
                location: 'Jl. HR Rasuna Said, Jakarta',
                timestamp: '2024-01-15 14:15:00',
                speed: 65,
                speed_limit: 50
            },
            {
                id: 5,
                bus_number: 'B005',
                driver_name: 'Charlie Wilson',
                violation_type: 'Tidak Mengikuti Rute',
                severity: 'medium',
                status: 'acknowledged',
                location: 'Jl. Kuningan, Jakarta',
                timestamp: '2024-01-15 14:10:00',
                speed: 40,
                speed_limit: 50
            }
        ];

        // Load violations data
        function loadViolationsData() {
            const tbody = document.getElementById('violationsTableBody');
            tbody.innerHTML = '';

            violationsData.forEach(violation => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50 transition-colors duration-200';
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#${violation.id}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${violation.bus_number}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${violation.driver_name}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${violation.violation_type}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                            violation.severity === 'high' ? 'bg-red-100 text-red-800' : 
                            violation.severity === 'medium' ? 'bg-yellow-100 text-yellow-800' : 
                            'bg-green-100 text-green-800'
                        }">
                            ${violation.severity === 'high' ? 'Tinggi' : 
                              violation.severity === 'medium' ? 'Sedang' : 'Rendah'}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                            violation.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                            violation.status === 'acknowledged' ? 'bg-blue-100 text-blue-800' : 
                            'bg-green-100 text-green-800'
                        }">
                            ${violation.status === 'pending' ? 'Pending' : 
                              violation.status === 'acknowledged' ? 'Dikonfirmasi' : 'Selesai'}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${new Date(violation.timestamp).toLocaleString()}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <button onclick="viewViolation(${violation.id})" class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50 transition-colors duration-200" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button onclick="updateStatus(${violation.id})" class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50 transition-colors duration-200" title="Update Status">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteViolation(${violation.id})" class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50 transition-colors duration-200" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Violation actions
        function viewViolation(id) {
            const violation = violationsData.find(v => v.id === id);
            Swal.fire({
                title: `Detail Pelanggaran #${violation.id}`,
                html: `
                    <div class="text-left space-y-3">
                        <div class="flex justify-between">
                            <span class="font-medium">Nomor Bus:</span>
                            <span>${violation.bus_number}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Driver:</span>
                            <span>${violation.driver_name}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Jenis Pelanggaran:</span>
                            <span>${violation.violation_type}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Tingkat Keparahan:</span>
                            <span class="px-2 py-1 rounded-full text-xs ${
                                violation.severity === 'high' ? 'bg-red-100 text-red-800' : 
                                violation.severity === 'medium' ? 'bg-yellow-100 text-yellow-800' : 
                                'bg-green-100 text-green-800'
                            }">${violation.severity === 'high' ? 'Tinggi' : 
                              violation.severity === 'medium' ? 'Sedang' : 'Rendah'}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Status:</span>
                            <span class="px-2 py-1 rounded-full text-xs ${
                                violation.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                violation.status === 'acknowledged' ? 'bg-blue-100 text-blue-800' : 
                                'bg-green-100 text-green-800'
                            }">${violation.status === 'pending' ? 'Pending' : 
                              violation.status === 'acknowledged' ? 'Dikonfirmasi' : 'Selesai'}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Lokasi:</span>
                            <span>${violation.location}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Kecepatan:</span>
                            <span>${violation.speed} km/h (Limit: ${violation.speed_limit} km/h)</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Waktu:</span>
                            <span>${new Date(violation.timestamp).toLocaleString()}</span>
                        </div>
                    </div>
                `,
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'rounded-3xl'
                }
            });
        }

        function updateStatus(id) {
            const violation = violationsData.find(v => v.id === id);
            Swal.fire({
                title: 'Update Status Pelanggaran',
                html: `
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Saat Ini</label>
                            <div class="px-3 py-2 bg-gray-100 rounded-lg text-sm">${
                                violation.status === 'pending' ? 'Pending' : 
                                violation.status === 'acknowledged' ? 'Dikonfirmasi' : 'Selesai'
                            }</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Baru</label>
                            <select id="newStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="pending">Pending</option>
                                <option value="acknowledged">Dikonfirmasi</option>
                                <option value="resolved">Selesai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                            <textarea id="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Tambahkan catatan..."></textarea>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Update',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#16A34A',
                customClass: {
                    popup: 'rounded-3xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Berhasil!', 'Status pelanggaran berhasil diupdate.', 'success');
                }
            });
        }

        function deleteViolation(id) {
            Swal.fire({
                title: 'Hapus Pelanggaran?',
                text: 'Apakah Anda yakin ingin menghapus pelanggaran ini?',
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
                    Swal.fire('Dihapus!', 'Pelanggaran berhasil dihapus.', 'success');
                }
            });
        }

        function applyFilters() {
            const search = document.getElementById('searchInput').value;
            const status = document.getElementById('statusFilter').value;
            const severity = document.getElementById('severityFilter').value;
            const date = document.getElementById('dateFilter').value;
            
            console.log('Filters applied:', { search, status, severity, date });
            // Implement filtering logic here
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            loadViolationsData();
        });
    </script>
</body>
</html>
