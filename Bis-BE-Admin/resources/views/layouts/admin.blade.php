<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>@yield('title', 'Admin Dashboard') - Sistem Tracking Bus</title>
    
    <!-- Tailwind CSS - Compiled -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        :root {
            --color-primary: #16A34A;
            --color-secondary: #FFFFFF;
        }
    </style>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
        .overlay-transition {
            transition: opacity 0.3s ease-in-out;
        }
        #sidebar-overlay {
            backdrop-filter: blur(2px);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Mobile Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden overlay-transition"></div>
        
        <!-- Sidebar -->
        <div id="sidebar" class="bg-gradient-to-br from-indigo-600 to-purple-700 text-white w-64 sidebar-transition transform -translate-x-full lg:translate-x-0 fixed lg:static h-full z-50">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-bus text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold">Sistem Tracking Bus</h1>
                            <p class="text-sm text-indigo-200">Admin Dashboard</p>
                        </div>
                    </div>
                    <!-- Close Button (Mobile Only) -->
                    <button id="sidebar-close" class="lg:hidden text-white hover:text-indigo-200 p-2 rounded-lg hover:bg-white hover:bg-opacity-10 transition-colors duration-200">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <nav class="mt-6 px-4">
                  <a href="{{ route('admin.map') }}" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1 {{ request()->routeIs('admin.map') ? 'bg-white bg-opacity-20 text-white shadow-lg' : '' }}">
                    <i class="fas fa-map-marked-alt mr-3"></i>
                    Peta Real-time
                  </a>
                  
                  <a href="{{ route('admin.driver-monitoring') }}" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1 {{ request()->routeIs('admin.driver-monitoring') ? 'bg-white bg-opacity-20 text-white shadow-lg' : '' }}">
                    <i class="fas fa-users-cog mr-3"></i>
                    Monitoring Driver
                  </a>
                  
                  <a href="{{ route('admin.tracking-data') }}" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1 {{ request()->routeIs('admin.tracking-data') ? 'bg-white bg-opacity-20 text-white shadow-lg' : '' }}">
                    <i class="fas fa-route mr-3"></i>
                    Data Tracking
                  </a>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1 {{ request()->routeIs('admin.dashboard') ? 'bg-white bg-opacity-20 text-white shadow-lg' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin.vehicles') }}" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1 {{ request()->routeIs('admin.vehicles') ? 'bg-white bg-opacity-20 text-white shadow-lg' : '' }}">
                    <i class="fas fa-bus mr-3"></i>
                    Kendaraan
                </a>
                <a href="{{ route('admin.violations') }}" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1 {{ request()->routeIs('admin.violations') ? 'bg-white bg-opacity-20 text-white shadow-lg' : '' }}">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    Pelanggaran
                </a>
                <a href="{{ route('admin.reports') }}" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1 {{ request()->routeIs('admin.reports') ? 'bg-white bg-opacity-20 text-white shadow-lg' : '' }}">
                    <i class="fas fa-chart-bar mr-3"></i>
                    Laporan
                </a>
              
            </nav>
            
            <div class="absolute bottom-0 w-full p-6">
                <div class="border-t border-indigo-400 border-opacity-30 pt-4">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-8 h-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-indigo-200">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <button onclick="confirmLogout()" class="w-full text-left px-4 py-2 text-sm text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden lg:ml-0">
            <!-- Header -->
            <header class="bg-white shadow-lg border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center space-x-4">
                        <button id="sidebar-toggle" class="lg:hidden text-gray-600 hover:text-gray-900 p-2 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h2>
                            <p class="text-sm text-gray-600">@yield('page-description', 'Pemantauan Real-time')</p>
                        </div>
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
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gradient-to-br from-gray-50 to-gray-100">
                <div class="p-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Sidebar toggle for mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }

        // Event listeners
        document.getElementById('sidebar-toggle').addEventListener('click', toggleSidebar);
        document.getElementById('sidebar-close').addEventListener('click', closeSidebar);
        document.getElementById('sidebar-overlay').addEventListener('click', closeSidebar);

        // Close sidebar when clicking on nav links (mobile only)
        document.querySelectorAll('#sidebar nav a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 1024) { // lg breakpoint
                    closeSidebar();
                }
            });
        });

        // Auto refresh every 30 seconds
        setInterval(function() {
            if (document.visibilityState === 'visible') {
                location.reload();
            }
        }, 30000);

        // Logout confirmation with SweetAlert
        function confirmLogout() {
            Swal.fire({
                title: 'Konfirmasi Logout',
                text: 'Apakah Anda yakin ingin keluar dari sistem admin?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-3xl',
                    title: 'text-xl font-bold text-gray-800',
                    text: 'text-gray-600',
                    confirmButton: 'px-6 py-2 rounded-xl font-semibold',
                    cancelButton: 'px-6 py-2 rounded-xl font-semibold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Logging out...',
                        text: 'Sedang keluar dari sistem admin',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'rounded-3xl'
                        }
                    });

                    // Create and submit logout form
                    setTimeout(() => {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '{{ route("logout") }}';
                        
                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';
                        
                        form.appendChild(csrfToken);
                        document.body.appendChild(form);
                        form.submit();
                    }, 1000);
                }
            });
        }
    </script>
    
    @yield('scripts')
</body>
</html>
