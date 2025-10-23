<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Map Test - Standalone</title>
    
    <!-- Tailwind CSS - Compiled CSS -->
    <link href="{{ asset('css/app.css?v=' . time()) }}" rel="stylesheet">
    <!-- Production CSS loaded -->
    <script>console.log('Using compiled Tailwind CSS');</script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <div class="bg-white shadow-lg border-b border-gray-200">
            <div class="px-6 py-4">
                <h1 class="text-2xl font-bold text-gray-900">Map Test - Standalone</h1>
                <p class="text-gray-600">Testing styling without admin layout</p>
            </div>
        </div>
        
        <!-- Content -->
        <div class="p-6">
            <div class="space-y-6">
                <!-- Header Actions -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex gap-3">
                        <button onclick="alert('Refresh clicked')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-200 flex items-center">
                            <i class="fas fa-sync-alt mr-2"></i>
                            Refresh
                        </button>
                        <button onclick="alert('Center clicked')" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center">
                            <i class="fas fa-crosshairs mr-2"></i>
                            Center Map
                        </button>
                    </div>
                </div>

                <!-- Test Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Test Card 1</h3>
                        <p class="text-gray-600">This card should have white background and shadow.</p>
                        <button class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-200">
                            Test Button
                        </button>
                    </div>
                    
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg">
                        <h3 class="text-lg font-semibold mb-4">Test Card 2</h3>
                        <p class="text-blue-100">This card should have a blue gradient background.</p>
                    </div>
                    
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Test Card 3</h3>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">Status: Active</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">Status: Warning</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Map Container -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-map mr-3 text-indigo-600"></i>
                            Peta Real-time Bus
                        </h3>
                    </div>
                    <div id="map" class="w-full h-[600px] rounded-2xl bg-gray-100 flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-map-marked-alt text-6xl text-gray-400 mb-4"></i>
                            <p class="text-xl text-gray-600 font-medium">Map will be loaded here</p>
                            <p class="text-sm text-gray-500 mt-2">Click the buttons above to test functionality</p>
                        </div>
                    </div>
                </div>

                <!-- Test Table -->
                <div class="bg-white rounded-2xl shadow-lg">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-list mr-3 text-indigo-600"></i>
                            Daftar Bus Aktif
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Bus</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Driver</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">B001</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">John Doe</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-circle text-green-400 mr-1" style="font-size: 6px;"></i>
                                            Aktif
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="alert('View clicked')" class="text-indigo-600 hover:text-indigo-900 mr-3">View</button>
                                        <button onclick="alert('Edit clicked')" class="text-green-600 hover:text-green-900">Edit</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">B002</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Jane Smith</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-circle text-yellow-400 mr-1" style="font-size: 6px;"></i>
                                            Idle
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="alert('View clicked')" class="text-indigo-600 hover:text-indigo-900 mr-3">View</button>
                                        <button onclick="alert('Edit clicked')" class="text-green-600 hover:text-green-900">Edit</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    console.log('Map standalone page loaded');
    console.log('Tailwind CSS should be working now');
    
    // Test if Tailwind classes are working
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded');
        
        // Test if buttons have proper styling
        const buttons = document.querySelectorAll('button');
        console.log('Found buttons:', buttons.length);
        
        // Test if cards have proper styling
        const cards = document.querySelectorAll('.bg-white');
        console.log('Found white cards:', cards.length);
        
        // Test if gradients are working
        const gradientCards = document.querySelectorAll('.bg-gradient-to-r');
        console.log('Found gradient cards:', gradientCards.length);
        
        // Test if table has proper styling
        const table = document.querySelector('table');
        if (table) {
            console.log('Table found with classes:', table.className);
        }
    });
    </script>
</body>
</html>
