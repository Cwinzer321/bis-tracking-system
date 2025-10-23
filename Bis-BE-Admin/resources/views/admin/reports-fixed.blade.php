@extends('layouts.admin')

@section('page-title', 'Laporan Pelanggaran - Production')
@section('page-description', 'Analisis dan visualisasi data pelanggaran dengan Tailwind CSS Production')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="flex gap-3">
            <button onclick="refreshReports()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-200 flex items-center">
                <i class="fas fa-sync-alt mr-2"></i>
                Refresh
            </button>
            <button onclick="exportReports()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center">
                <i class="fas fa-download mr-2"></i>
                Export PDF
            </button>
            <button onclick="printReports()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                <i class="fas fa-print mr-2"></i>
                Print
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium uppercase tracking-wide">Total Pelanggaran</p>
                    <p class="text-3xl font-bold" id="totalViolations">{{ $recentActivity['violations'] }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <i class="fas fa-exclamation-triangle text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium uppercase tracking-wide">Tingkat Rendah</p>
                    <p class="text-3xl font-bold" id="lowViolations">{{ $violationStats->get('low', 0) }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium uppercase tracking-wide">Tingkat Sedang</p>
                    <p class="text-3xl font-bold" id="mediumViolations">{{ $violationStats->get('medium', 0) }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <i class="fas fa-exclamation text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium uppercase tracking-wide">Tingkat Tinggi</p>
                    <p class="text-3xl font-bold" id="highViolations">{{ $violationStats->get('high', 0) }}</p>
                </div>
                <div class="bg-white bg-opacity-20 rounded-full p-3">
                    <i class="fas fa-times-circle text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pelanggaran Berdasarkan Tingkat Keparahan -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-chart-pie mr-3 text-indigo-600"></i>
                    Pelanggaran Berdasarkan Tingkat Keparahan
                </h3>
                <div class="flex gap-2">
                    <button onclick="toggleChartType('severity', 'pie')" class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-200 transition-colors">
                        <i class="fas fa-chart-pie mr-1"></i>Pie
                    </button>
                    <button onclick="toggleChartType('severity', 'bar')" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                        <i class="fas fa-chart-bar mr-1"></i>Bar
                    </button>
                </div>
            </div>
            <div class="relative" style="height: 300px;">
                <canvas id="severityChart"></canvas>
                <div id="severityChartLoading" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-75 hidden">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin text-2xl text-indigo-600 mb-2"></i>
                        <p class="text-gray-600">Memuat diagram...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pelanggaran Berdasarkan Status -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-chart-donut mr-3 text-green-600"></i>
                    Pelanggaran Berdasarkan Status
                </h3>
                <div class="flex gap-2">
                    <button onclick="toggleChartType('status', 'doughnut')" class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-sm font-medium hover:bg-green-200 transition-colors">
                        <i class="fas fa-chart-pie mr-1"></i>Doughnut
                    </button>
                    <button onclick="toggleChartType('status', 'bar')" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                        <i class="fas fa-chart-bar mr-1"></i>Bar
                    </button>
                </div>
            </div>
            <div class="relative" style="height: 300px;">
                <canvas id="statusChart"></canvas>
                <div id="statusChartLoading" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-75 hidden">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin text-2xl text-green-600 mb-2"></i>
                        <p class="text-gray-600">Memuat diagram...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Table -->
    <div class="bg-white rounded-2xl shadow-lg">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-table mr-3 text-indigo-600"></i>
                Statistik Detail
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Persentase</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tingkat Keparahan - Rendah</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $violationStats->get('low', 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $violationStats->sum() > 0 ? round(($violationStats->get('low', 0) / $violationStats->sum()) * 100, 1) : 0 }}%</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check mr-1"></i>Baik
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tingkat Keparahan - Sedang</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $violationStats->get('medium', 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $violationStats->sum() > 0 ? round(($violationStats->get('medium', 0) / $violationStats->sum()) * 100, 1) : 0 }}%</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-exclamation mr-1"></i>Waspada
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tingkat Keparahan - Tinggi</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $violationStats->get('high', 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $violationStats->sum() > 0 ? round(($violationStats->get('high', 0) / $violationStats->sum()) * 100, 1) : 0 }}%</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times mr-1"></i>Kritis
                            </span>
                        </td>
                    </tr>
                    <tr class="bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Status - Pending</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $statusStats->get('pending', 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $statusStats->sum() > 0 ? round(($statusStats->get('pending', 0) / $statusStats->sum()) * 100, 1) : 0 }}%</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-1"></i>Menunggu
                            </span>
                        </td>
                    </tr>
                    <tr class="bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Status - Diterima</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $statusStats->get('acknowledged', 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $statusStats->sum() > 0 ? round(($statusStats->get('acknowledged', 0) / $statusStats->sum()) * 100, 1) : 0 }}%</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-check mr-1"></i>Diproses
                            </span>
                        </td>
                    </tr>
                    <tr class="bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Status - Selesai</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $statusStats->get('resolved', 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $statusStats->sum() > 0 ? round(($statusStats->get('resolved', 0) / $statusStats->sum()) * 100, 1) : 0 }}%</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-flag-checkered mr-1"></i>Selesai
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Chart instances
let severityChart = null;
let statusChart = null;

// Chart data from PHP
const violationStats = @json($violationStats);
const statusStats = @json($statusStats);

// Chart configurations
const chartConfigs = {
    severity: {
        pie: {
            type: 'pie',
            data: {
                labels: ['Rendah', 'Sedang', 'Tinggi'],
                datasets: [{
                    data: [
                        violationStats.low || 0,
                        violationStats.medium || 0,
                        violationStats.high || 0
                    ],
                    backgroundColor: [
                        '#10b981', // green
                        '#f59e0b', // yellow
                        '#ef4444'  // red
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                return `${context.label}: ${context.parsed} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        },
        bar: {
            type: 'bar',
            data: {
                labels: ['Rendah', 'Sedang', 'Tinggi'],
                datasets: [{
                    label: 'Jumlah Pelanggaran',
                    data: [
                        violationStats.low || 0,
                        violationStats.medium || 0,
                        violationStats.high || 0
                    ],
                    backgroundColor: [
                        '#10b981',
                        '#f59e0b',
                        '#ef4444'
                    ],
                    borderColor: [
                        '#059669',
                        '#d97706',
                        '#dc2626'
                    ],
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
                            stepSize: 1
                        }
                    }
                }
            }
        }
    },
    status: {
        doughnut: {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Diterima', 'Selesai'],
                datasets: [{
                    data: [
                        statusStats.pending || 0,
                        statusStats.acknowledged || 0,
                        statusStats.resolved || 0
                    ],
                    backgroundColor: [
                        '#f59e0b', // yellow
                        '#3b82f6', // blue
                        '#10b981'  // green
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                return `${context.label}: ${context.parsed} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        },
        bar: {
            type: 'bar',
            data: {
                labels: ['Pending', 'Diterima', 'Selesai'],
                datasets: [{
                    label: 'Jumlah Pelanggaran',
                    data: [
                        statusStats.pending || 0,
                        statusStats.acknowledged || 0,
                        statusStats.resolved || 0
                    ],
                    backgroundColor: [
                        '#f59e0b',
                        '#3b82f6',
                        '#10b981'
                    ],
                    borderColor: [
                        '#d97706',
                        '#2563eb',
                        '#059669'
                    ],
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
                            stepSize: 1
                        }
                    }
                }
            }
        }
    }
};

// Initialize charts
function initCharts() {
    try {
        // Check if Chart.js is loaded
        if (typeof Chart === 'undefined') {
            console.error('Chart.js not loaded');
            return;
        }

        // Show loading indicators
        showLoading('severityChartLoading');
        showLoading('statusChartLoading');

        // Severity Chart
        const severityCanvas = document.getElementById('severityChart');
        if (severityCanvas) {
            const severityCtx = severityCanvas.getContext('2d');
            severityChart = new Chart(severityCtx, chartConfigs.severity.pie);
            hideLoading('severityChartLoading');
        }

        // Status Chart
        const statusCanvas = document.getElementById('statusChart');
        if (statusCanvas) {
            const statusCtx = statusCanvas.getContext('2d');
            statusChart = new Chart(statusCtx, chartConfigs.status.doughnut);
            hideLoading('statusChartLoading');
        }
    } catch (error) {
        console.error('Error initializing charts:', error);
        hideAllLoading();
    }
}

// Show loading indicator
function showLoading(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.classList.remove('hidden');
    }
}

// Hide loading indicator
function hideLoading(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.classList.add('hidden');
    }
}

// Hide all loading indicators
function hideAllLoading() {
    hideLoading('severityChartLoading');
    hideLoading('statusChartLoading');
}

// Toggle chart type
function toggleChartType(chartType, newType) {
    try {
        if (chartType === 'severity') {
            if (severityChart) {
                severityChart.destroy();
            }
            const severityCanvas = document.getElementById('severityChart');
            if (severityCanvas) {
                const severityCtx = severityCanvas.getContext('2d');
                severityChart = new Chart(severityCtx, chartConfigs.severity[newType]);
            }
            
            // Update button states
            document.querySelectorAll('button[onclick*="severity"]').forEach(btn => {
                btn.className = 'px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors';
            });
            if (event && event.target) {
                event.target.className = 'px-3 py-1 bg-indigo-100 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-200 transition-colors';
            }
        } else if (chartType === 'status') {
            if (statusChart) {
                statusChart.destroy();
            }
            const statusCanvas = document.getElementById('statusChart');
            if (statusCanvas) {
                const statusCtx = statusCanvas.getContext('2d');
                statusChart = new Chart(statusCtx, chartConfigs.status[newType]);
            }
            
            // Update button states
            document.querySelectorAll('button[onclick*="status"]').forEach(btn => {
                btn.className = 'px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors';
            });
            if (event && event.target) {
                event.target.className = 'px-3 py-1 bg-green-100 text-green-700 rounded-lg text-sm font-medium hover:bg-green-200 transition-colors';
            }
        }
    } catch (error) {
        console.error('Error toggling chart type:', error);
    }
}

// Global functions
window.refreshReports = function() {
    location.reload();
};

window.exportReports = function() {
    alert('Fitur export PDF akan segera tersedia');
};

window.printReports = function() {
    window.print();
};

// Initialize charts when page loads
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        try {
            initCharts();
        } catch (error) {
            console.error('Error initializing charts on page load:', error);
        }
    }, 1000);
});
</script>
@endpush
