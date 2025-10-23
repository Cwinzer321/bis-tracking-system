<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pelanggaran - Sistem Bis</title>
    
    <!-- Tailwind CSS Production Build -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* Custom styles for production */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        .chart-loading {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
        }
        
        .gradient-bg-blue {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }
        
        .gradient-bg-green {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        
        .gradient-bg-yellow {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }
        
        .gradient-bg-red {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <div class="bg-white shadow-lg border-b border-gray-200">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-chart-bar text-green-600 mr-3"></i>
                            Laporan Pelanggaran
                        </h1>
                        <p class="text-gray-600">Analisis dan visualisasi data pelanggaran sistem tracking bus</p>
                    </div>
                    <div class="flex gap-3">
                        <button onclick="refreshReports()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center">
                            <i class="fas fa-sync-alt mr-2"></i>
                            Refresh
                        </button>
                        <button onclick="printReports()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                            <i class="fas fa-print mr-2"></i>
                            Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="p-6">
            <div class="space-y-6">
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="gradient-bg-blue rounded-2xl p-6 text-white shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm font-medium uppercase tracking-wide">Total Pelanggaran</p>
                                <p class="text-3xl font-bold" id="totalViolations">0</p>
                            </div>
                            <div class="bg-white bg-opacity-20 rounded-full p-3">
                                <i class="fas fa-exclamation-triangle text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="gradient-bg-green rounded-2xl p-6 text-white shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-sm font-medium uppercase tracking-wide">Tingkat Rendah</p>
                                <p class="text-3xl font-bold" id="lowViolations">0</p>
                            </div>
                            <div class="bg-white bg-opacity-20 rounded-full p-3">
                                <i class="fas fa-check-circle text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="gradient-bg-yellow rounded-2xl p-6 text-white shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-yellow-100 text-sm font-medium uppercase tracking-wide">Tingkat Sedang</p>
                                <p class="text-3xl font-bold" id="mediumViolations">0</p>
                            </div>
                            <div class="bg-white bg-opacity-20 rounded-full p-3">
                                <i class="fas fa-exclamation text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="gradient-bg-red rounded-2xl p-6 text-white shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-red-100 text-sm font-medium uppercase tracking-wide">Tingkat Tinggi</p>
                                <p class="text-3xl font-bold" id="highViolations">0</p>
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
                                <i class="fas fa-chart-pie mr-3 text-green-600"></i>
                                Pelanggaran Berdasarkan Tingkat Keparahan
                            </h3>
                            <div class="flex gap-2">
                                <button onclick="toggleChartType('severity', 'pie')" class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-sm font-medium hover:bg-green-200 transition-colors">
                                    <i class="fas fa-chart-pie mr-1"></i>Pie
                                </button>
                                <button onclick="toggleChartType('severity', 'bar')" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                                    <i class="fas fa-chart-bar mr-1"></i>Bar
                                </button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="severityChart"></canvas>
                            <div id="severityChartLoading" class="chart-loading hidden">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin text-2xl text-green-600 mb-2"></i>
                                    <p class="text-gray-600">Memuat diagram...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pelanggaran Berdasarkan Status -->
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-chart-donut mr-3 text-blue-600"></i>
                                Pelanggaran Berdasarkan Status
                            </h3>
                            <div class="flex gap-2">
                                <button onclick="toggleChartType('status', 'doughnut')" class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-sm font-medium hover:bg-blue-200 transition-colors">
                                    <i class="fas fa-chart-pie mr-1"></i>Doughnut
                                </button>
                                <button onclick="toggleChartType('status', 'bar')" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                                    <i class="fas fa-chart-bar mr-1"></i>Bar
                                </button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="statusChart"></canvas>
                            <div id="statusChartLoading" class="chart-loading hidden">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin text-2xl text-blue-600 mb-2"></i>
                                    <p class="text-gray-600">Memuat diagram...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Charts -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Trend Pelanggaran 7 Hari Terakhir -->
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-chart-line mr-3 text-purple-600"></i>
                            Trend Pelanggaran 7 Hari Terakhir
                        </h3>
                        <div class="chart-container">
                            <canvas id="trendChart"></canvas>
                        </div>
                    </div>

                    <!-- Distribusi Pelanggaran per Jam -->
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-clock mr-3 text-orange-600"></i>
                            Distribusi Pelanggaran per Jam
                        </h3>
                        <div class="chart-container">
                            <canvas id="hourlyChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Statistics Table -->
                <div class="bg-white rounded-2xl shadow-lg">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-table mr-3 text-green-600"></i>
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
                            <tbody id="statsTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Data will be loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Chart instances
        let severityChart = null;
        let statusChart = null;
        let trendChart = null;
        let hourlyChart = null;

        // Sample data (in real app, this would come from API)
        const violationData = {
            severity: {
                low: 15,
                medium: 8,
                high: 3
            },
            status: {
                pending: 12,
                acknowledged: 10,
                resolved: 4
            }
        };

        // Chart configurations
        const chartConfigs = {
            severity: {
                pie: {
                    type: 'pie',
                    data: {
                        labels: ['Rendah', 'Sedang', 'Tinggi'],
                        datasets: [{
                            data: [
                                violationData.severity.low,
                                violationData.severity.medium,
                                violationData.severity.high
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
                                violationData.severity.low,
                                violationData.severity.medium,
                                violationData.severity.high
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
                                violationData.status.pending,
                                violationData.status.acknowledged,
                                violationData.status.resolved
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
                                violationData.status.pending,
                                violationData.status.acknowledged,
                                violationData.status.resolved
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

                // Trend Chart
                initTrendChart();
                
                // Hourly Chart
                initHourlyChart();

                // Update summary cards
                updateSummaryCards();

                // Update statistics table
                updateStatsTable();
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

        // Initialize trend chart
        function initTrendChart() {
            const trendCanvas = document.getElementById('trendChart');
            if (!trendCanvas) return;
            
            const trendCtx = trendCanvas.getContext('2d');
            
            // Generate trend data for last 7 days
            const trendData = [];
            const trendLabels = [];
            for (let i = 6; i >= 0; i--) {
                const date = new Date();
                date.setDate(date.getDate() - i);
                trendLabels.push(date.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric' }));
                trendData.push(Math.floor(Math.random() * 10) + 2); // Random data between 2-12
            }

            trendChart = new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: trendLabels,
                    datasets: [{
                        label: 'Pelanggaran',
                        data: trendData,
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#8b5cf6',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6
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
                                stepSize: 2
                            }
                        }
                    }
                }
            });
        }

        // Initialize hourly chart
        function initHourlyChart() {
            const hourlyCanvas = document.getElementById('hourlyChart');
            if (!hourlyCanvas) return;
            
            const hourlyCtx = hourlyCanvas.getContext('2d');
            
            // Generate hourly data
            const hourlyData = [];
            const hourlyLabels = [];
            for (let i = 0; i < 24; i++) {
                hourlyLabels.push(`${i.toString().padStart(2, '0')}:00`);
                hourlyData.push(Math.floor(Math.random() * 8)); // Random data between 0-8
            }

            hourlyChart = new Chart(hourlyCtx, {
                type: 'bar',
                data: {
                    labels: hourlyLabels,
                    datasets: [{
                        label: 'Pelanggaran per Jam',
                        data: hourlyData,
                        backgroundColor: 'rgba(249, 115, 22, 0.8)',
                        borderColor: '#f97316',
                        borderWidth: 1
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
                        x: {
                            ticks: {
                                maxTicksLimit: 12
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 2
                            }
                        }
                    }
                }
            });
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
                        event.target.className = 'px-3 py-1 bg-green-100 text-green-700 rounded-lg text-sm font-medium hover:bg-green-200 transition-colors';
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
                        event.target.className = 'px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-sm font-medium hover:bg-blue-200 transition-colors';
                    }
                }
            } catch (error) {
                console.error('Error toggling chart type:', error);
            }
        }

        // Update summary cards
        function updateSummaryCards() {
            const total = violationData.severity.low + violationData.severity.medium + violationData.severity.high;
            
            document.getElementById('totalViolations').textContent = total;
            document.getElementById('lowViolations').textContent = violationData.severity.low;
            document.getElementById('mediumViolations').textContent = violationData.severity.medium;
            document.getElementById('highViolations').textContent = violationData.severity.high;
        }

        // Update statistics table
        function updateStatsTable() {
            const tbody = document.getElementById('statsTableBody');
            const total = violationData.severity.low + violationData.severity.medium + violationData.severity.high;
            const statusTotal = violationData.status.pending + violationData.status.acknowledged + violationData.status.resolved;

            tbody.innerHTML = `
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tingkat Keparahan - Rendah</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${violationData.severity.low}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${total > 0 ? ((violationData.severity.low / total) * 100).toFixed(1) : 0}%</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check mr-1"></i>Baik
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tingkat Keparahan - Sedang</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${violationData.severity.medium}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${total > 0 ? ((violationData.severity.medium / total) * 100).toFixed(1) : 0}%</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            <i class="fas fa-exclamation mr-1"></i>Waspada
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tingkat Keparahan - Tinggi</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${violationData.severity.high}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${total > 0 ? ((violationData.severity.high / total) * 100).toFixed(1) : 0}%</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <i class="fas fa-times mr-1"></i>Kritis
                        </span>
                    </td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Status - Pending</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${violationData.status.pending}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${statusTotal > 0 ? ((violationData.status.pending / statusTotal) * 100).toFixed(1) : 0}%</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock mr-1"></i>Menunggu
                        </span>
                    </td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Status - Diterima</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${violationData.status.acknowledged}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${statusTotal > 0 ? ((violationData.status.acknowledged / statusTotal) * 100).toFixed(1) : 0}%</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-check mr-1"></i>Diproses
                        </span>
                    </td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Status - Selesai</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${violationData.status.resolved}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${statusTotal > 0 ? ((violationData.status.resolved / statusTotal) * 100).toFixed(1) : 0}%</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-flag-checkered mr-1"></i>Selesai
                        </span>
                    </td>
                </tr>
            `;
        }

        // Global functions
        window.refreshReports = function() {
            // Simulate data refresh
            violationData.severity.low = Math.floor(Math.random() * 20) + 10;
            violationData.severity.medium = Math.floor(Math.random() * 15) + 5;
            violationData.severity.high = Math.floor(Math.random() * 8) + 1;
            
            violationData.status.pending = Math.floor(Math.random() * 15) + 5;
            violationData.status.acknowledged = Math.floor(Math.random() * 12) + 3;
            violationData.status.resolved = Math.floor(Math.random() * 10) + 2;

            // Update charts
            if (severityChart) {
                severityChart.data.datasets[0].data = [
                    violationData.severity.low,
                    violationData.severity.medium,
                    violationData.severity.high
                ];
                severityChart.update();
            }

            if (statusChart) {
                statusChart.data.datasets[0].data = [
                    violationData.status.pending,
                    violationData.status.acknowledged,
                    violationData.status.resolved
                ];
                statusChart.update();
            }

            // Update summary and table
            updateSummaryCards();
            updateStatsTable();
        };

        window.printReports = function() {
            window.print();
        };

        // Initialize charts when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Wait for all resources to load
            setTimeout(() => {
                try {
                    initCharts();
                } catch (error) {
                    console.error('Error initializing charts on page load:', error);
                }
            }, 1000);
        });

        // Also try to initialize when window loads
        window.addEventListener('load', function() {
            if (!severityChart || !statusChart) {
                setTimeout(() => {
                    try {
                        initCharts();
                    } catch (error) {
                        console.error('Error initializing charts on window load:', error);
                    }
                }, 500);
            }
        });
    </script>
</body>
</html>
