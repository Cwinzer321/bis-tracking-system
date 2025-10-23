<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Sistem Tracking Bus</title>
    
    <!-- Tailwind CSS - Compiled CSS -->
    <link href="{{ asset('css/app.css?v=' . time()) }}" rel="stylesheet">
    <!-- Production CSS loaded -->
    <script>console.log('Using compiled Tailwind CSS');</script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div id="sidebar" class="bg-indigo-900 text-white w-64 min-h-screen">
            <div class="p-6">
                <h2 class="text-xl font-bold">Admin Dashboard</h2>
            </div>
            <nav class="mt-6 px-6">
                <a href="/admin" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1">
                    <i class="fas fa-home mr-3"></i>
                    Dashboard
                </a>
                <a href="/admin/vehicles" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1">
                    <i class="fas fa-bus mr-3"></i>
                    Kendaraan
                </a>
                <a href="/admin/violations" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    Pelanggaran
                </a>
                <a href="/admin/reports" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1">
                    <i class="fas fa-chart-bar mr-3"></i>
                    Laporan
                </a>
                <a href="/admin/map" class="flex items-center px-4 py-3 text-indigo-200 hover:bg-white hover:bg-opacity-10 hover:text-white rounded-xl transition-all duration-200 mb-1">
                    <i class="fas fa-map mr-3"></i>
                    Peta
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-lg border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <button id="sidebar-toggle" class="text-gray-500 hover:text-gray-700 lg:hidden">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="text-2xl font-bold text-gray-900 ml-4">@yield('page-title', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">Welcome, Admin</span>
                        <button onclick="confirmLogout()" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-sign-out-alt text-xl"></i>
                        </button>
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

    <script>
        console.log('Admin simple layout loaded');
        console.log('Tailwind CSS should be working');
        
        // Sidebar toggle for mobile
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        });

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
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Create and submit logout form
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/logout';
                    
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    
                    form.appendChild(csrfToken);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
    
    @stack('scripts')
</body>
</html>
