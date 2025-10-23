@extends('layouts.admin')

@section('page-title', 'Data Tracking')
@section('page-description', 'Data tracking lengkap dari modal supir')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-2xl shadow-xl p-6 text-white">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold mb-2 flex items-center">
                    <i class="fas fa-route mr-3"></i>
                    Data Tracking Lengkap
                </h1>
                <p class="text-green-100">Data tracking dari modal supir dengan informasi lengkap</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button onclick="refreshData()" class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl transition-all duration-200 flex items-center backdrop-blur-sm">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Refresh
                </button>
                <button onclick="exportData()" class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl transition-all duration-200 flex items-center backdrop-blur-sm">
                    <i class="fas fa-download mr-2"></i>
                    Export
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-route text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Tracking</p>
                    <p class="text-2xl font-bold text-gray-900" id="totalTracking">-</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-play text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Aktif</p>
                    <p class="text-2xl font-bold text-gray-900" id="activeTracking">-</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-pause text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Selesai</p>
                    <p class="text-2xl font-bold text-gray-900" id="completedTracking">-</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-stop text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Dibatalkan</p>
                    <p class="text-2xl font-bold text-gray-900" id="cancelledTracking">-</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-filter mr-3 text-green-600"></i>
            Filter Data
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="statusFilter" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select id="statusFilter" onchange="filterData()" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="completed">Selesai</option>
                    <option value="cancelled">Dibatalkan</option>
                </select>
            </div>
            <div>
                <label for="driverFilter" class="block text-sm font-medium text-gray-700 mb-2">Driver</label>
                <input type="text" id="driverFilter" onkeyup="filterData()" placeholder="Cari driver..." class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent">
            </div>
            <div>
                <label for="busFilter" class="block text-sm font-medium text-gray-700 mb-2">Nomor Bus</label>
                <input type="text" id="busFilter" onkeyup="filterData()" placeholder="Cari bus..." class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent">
            </div>
            <div>
                <label for="dateFilter" class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                <input type="date" id="dateFilter" onchange="filterData()" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent">
            </div>
        </div>
    </div>

    <!-- Tracking Data Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-table mr-3 text-green-600"></i>
                Data Tracking Lengkap
            </h3>
            <p class="text-sm text-gray-600 mt-1">Semua data dari modal tracking supir</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Driver</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bus</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">WhatsApp</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rute & Tujuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Mulai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody id="trackingTableBody" class="bg-white divide-y divide-gray-200">
                    <!-- Data will be loaded via JavaScript -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div id="detailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-2xl bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Detail Tracking</h3>
            <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="detailContent" class="space-y-4">
            <!-- Content will be loaded here -->
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let trackingData = [];

// Load tracking data
async function loadTrackingData() {
    try {
        const response = await fetch('/api/tracking-data');
        const result = await response.json();
        
        if (result.success) {
            trackingData = result.data.data || [];
            updateTrackingTable();
            updateStatistics();
        } else {
            console.error('Failed to load tracking data:', result.message);
        }
    } catch (error) {
        console.error('Error loading tracking data:', error);
    }
}

// Update tracking table
function updateTrackingTable() {
    const tbody = document.getElementById('trackingTableBody');
    tbody.innerHTML = '';

    trackingData.forEach(tracking => {
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50 transition-colors duration-200';
        
        const startTime = tracking.waktu_mulai ? new Date(tracking.waktu_mulai).toLocaleString('id-ID') : 'N/A';
        const endTime = tracking.waktu_selesai ? new Date(tracking.waktu_selesai).toLocaleString('id-ID') : '-';
        
        row.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-green-600"></i>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-900">${tracking.driver_name || 'N/A'}</div>
                        <div class="text-sm text-gray-500">ID: ${tracking.driver_id || 'N/A'}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">${tracking.bus_number || 'N/A'}</div>
                <div class="text-sm text-gray-500">${tracking.no_polisi || 'N/A'}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                ${tracking.phone_number ? `
                    <div class="flex items-center space-x-2">
                        <span class="font-mono text-sm bg-green-100 px-2 py-1 rounded">${tracking.phone_number}</span>
                        <a href="https://wa.me/${tracking.phone_number.replace(/[^0-9]/g, '')}" target="_blank" class="text-green-600 hover:text-green-800">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                ` : '<span class="text-gray-400">No WhatsApp</span>'}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">${tracking.rute || 'N/A'}</div>
                <div class="text-sm text-gray-500">${tracking.destination || tracking.tujuan || 'N/A'}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    tracking.status === 'active' ? 'bg-green-100 text-green-800' : 
                    tracking.status === 'completed' ? 'bg-yellow-100 text-yellow-800' : 
                    'bg-red-100 text-red-800'
                }">
                    ${tracking.status === 'active' ? 'Aktif' : 
                      tracking.status === 'completed' ? 'Selesai' : 'Dibatalkan'}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                ${startTime}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button onclick="showDetail(${tracking.id_tracking})" class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50 transition-colors duration-200" title="Lihat Detail">
                    <i class="fas fa-eye"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Update statistics
function updateStatistics() {
    const total = trackingData.length;
    const active = trackingData.filter(t => t.status === 'active').length;
    const completed = trackingData.filter(t => t.status === 'completed').length;
    const cancelled = trackingData.filter(t => t.status === 'cancelled').length;
    
    document.getElementById('totalTracking').textContent = total;
    document.getElementById('activeTracking').textContent = active;
    document.getElementById('completedTracking').textContent = completed;
    document.getElementById('cancelledTracking').textContent = cancelled;
}

// Show detail modal
function showDetail(trackingId) {
    const tracking = trackingData.find(t => t.id_tracking === trackingId);
    if (!tracking) return;

    const startTime = tracking.waktu_mulai ? new Date(tracking.waktu_mulai).toLocaleString('id-ID') : 'N/A';
    const endTime = tracking.waktu_selesai ? new Date(tracking.waktu_selesai).toLocaleString('id-ID') : '-';
    
    document.getElementById('detailContent').innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="text-sm font-medium text-gray-700 mb-2">Informasi Driver</h4>
                <div class="space-y-2">
                    <p><span class="font-medium">Nama:</span> ${tracking.driver_name || 'N/A'}</p>
                    <p><span class="font-medium">ID Driver:</span> ${tracking.driver_id || 'N/A'}</p>
                    <p><span class="font-medium">WhatsApp:</span> ${tracking.phone_number || 'N/A'}</p>
                </div>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-700 mb-2">Informasi Bus</h4>
                <div class="space-y-2">
                    <p><span class="font-medium">Nomor Bus:</span> ${tracking.bus_number || 'N/A'}</p>
                    <p><span class="font-medium">No Polisi:</span> ${tracking.no_polisi || 'N/A'}</p>
                    <p><span class="font-medium">Status:</span> 
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                            tracking.status === 'active' ? 'bg-green-100 text-green-800' : 
                            tracking.status === 'completed' ? 'bg-yellow-100 text-yellow-800' : 
                            'bg-red-100 text-red-800'
                        }">
                            ${tracking.status === 'active' ? 'Aktif' : 
                              tracking.status === 'completed' ? 'Selesai' : 'Dibatalkan'}
                        </span>
                    </p>
                </div>
            </div>
        </div>
        <div class="mt-6">
            <h4 class="text-sm font-medium text-gray-700 mb-2">Informasi Perjalanan</h4>
            <div class="space-y-2">
                <p><span class="font-medium">Rute:</span> ${tracking.rute || 'N/A'}</p>
                <p><span class="font-medium">Tujuan:</span> ${tracking.tujuan || 'N/A'}</p>
                <p><span class="font-medium">Destination:</span> ${tracking.destination || 'N/A'}</p>
                <p><span class="font-medium">Waktu Mulai:</span> ${startTime}</p>
                <p><span class="font-medium">Waktu Selesai:</span> ${endTime}</p>
                <p><span class="font-medium">Total Jarak:</span> ${tracking.total_distance || 0} km</p>
                <p><span class="font-medium">Kecepatan Rata-rata:</span> ${tracking.average_speed || 0} km/h</p>
            </div>
        </div>
        ${tracking.notes ? `
        <div class="mt-6">
            <h4 class="text-sm font-medium text-gray-700 mb-2">Catatan</h4>
            <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">${tracking.notes}</p>
        </div>
        ` : ''}
    `;
    
    document.getElementById('detailModal').classList.remove('hidden');
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

// Filter data
function filterData() {
    const statusFilter = document.getElementById('statusFilter').value;
    const driverFilter = document.getElementById('driverFilter').value.toLowerCase();
    const busFilter = document.getElementById('busFilter').value.toLowerCase();
    const dateFilter = document.getElementById('dateFilter').value;
    
    let filteredData = trackingData;
    
    if (statusFilter) {
        filteredData = filteredData.filter(t => t.status === statusFilter);
    }
    
    if (driverFilter) {
        filteredData = filteredData.filter(t => 
            (t.driver_name && t.driver_name.toLowerCase().includes(driverFilter)) ||
            (t.driver_id && t.driver_id.toLowerCase().includes(driverFilter))
        );
    }
    
    if (busFilter) {
        filteredData = filteredData.filter(t => 
            (t.bus_number && t.bus_number.toLowerCase().includes(busFilter)) ||
            (t.no_polisi && t.no_polisi.toLowerCase().includes(busFilter))
        );
    }
    
    if (dateFilter) {
        filteredData = filteredData.filter(t => {
            if (!t.waktu_mulai) return false;
            const trackingDate = new Date(t.waktu_mulai).toISOString().split('T')[0];
            return trackingDate === dateFilter;
        });
    }
    
    // Update table with filtered data
    const tbody = document.getElementById('trackingTableBody');
    tbody.innerHTML = '';
    
    filteredData.forEach(tracking => {
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50 transition-colors duration-200';
        
        const startTime = tracking.waktu_mulai ? new Date(tracking.waktu_mulai).toLocaleString('id-ID') : 'N/A';
        
        row.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-green-600"></i>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-900">${tracking.driver_name || 'N/A'}</div>
                        <div class="text-sm text-gray-500">ID: ${tracking.driver_id || 'N/A'}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">${tracking.bus_number || 'N/A'}</div>
                <div class="text-sm text-gray-500">${tracking.no_polisi || 'N/A'}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                ${tracking.phone_number ? `
                    <div class="flex items-center space-x-2">
                        <span class="font-mono text-sm bg-green-100 px-2 py-1 rounded">${tracking.phone_number}</span>
                        <a href="https://wa.me/${tracking.phone_number.replace(/[^0-9]/g, '')}" target="_blank" class="text-green-600 hover:text-green-800">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                ` : '<span class="text-gray-400">No WhatsApp</span>'}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">${tracking.rute || 'N/A'}</div>
                <div class="text-sm text-gray-500">${tracking.destination || tracking.tujuan || 'N/A'}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    tracking.status === 'active' ? 'bg-green-100 text-green-800' : 
                    tracking.status === 'completed' ? 'bg-yellow-100 text-yellow-800' : 
                    'bg-red-100 text-red-800'
                }">
                    ${tracking.status === 'active' ? 'Aktif' : 
                      tracking.status === 'completed' ? 'Selesai' : 'Dibatalkan'}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                ${startTime}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button onclick="showDetail(${tracking.id_tracking})" class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50 transition-colors duration-200" title="Lihat Detail">
                    <i class="fas fa-eye"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Refresh data
function refreshData() {
    loadTrackingData();
}

// Export data
function exportData() {
    // Simple CSV export
    const csvContent = "data:text/csv;charset=utf-8," + 
        "ID,Driver Name,Driver ID,Bus Number,Phone,Route,Destination,Status,Start Time,Notes\n" +
        trackingData.map(t => 
            `${t.id_tracking},${t.driver_name || ''},${t.driver_id || ''},${t.bus_number || ''},${t.phone_number || ''},${t.rute || ''},${t.destination || t.tujuan || ''},${t.status},${t.waktu_mulai || ''},${t.notes || ''}`
        ).join("\n");
    
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "tracking_data.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Load data on page load
document.addEventListener('DOMContentLoaded', function() {
    loadTrackingData();
});
</script>
@endpush
