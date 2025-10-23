<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSS Fix - Sistem Bis</title>
    
    <!-- Multiple CSS loading methods -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css?v=' . time()) }}" rel="stylesheet">
    <link href="{{ url('css/app.css') }}" rel="stylesheet">
    <link href="{{ url('css/app.css?v=' . time()) }}" rel="stylesheet">
    
    <!-- Force reload CSS -->
    <script>
        // Force reload CSS
        function reloadCSS() {
            const links = document.querySelectorAll('link[href*="app.css"]');
            links.forEach(link => {
                const href = link.href.split('?')[0];
                link.href = href + '?v=' + Date.now();
            });
        }
        
        // Auto reload CSS on page load
        window.addEventListener('load', function() {
            setTimeout(reloadCSS, 100);
        });
    </script>
</head>
<body>
    <!-- Test with inline styles first -->
    <div style="background-color: #f0f0f0; padding: 20px; margin: 20px; border: 2px solid #333;">
        <h1 style="color: #333; font-size: 24px;">🔧 CSS Fix Test</h1>
        <p style="color: #666;">Jika Anda melihat styling ini, berarti inline CSS berfungsi.</p>
    </div>
    
    <!-- Test Tailwind CSS -->
    <div class="min-h-screen bg-gray-100 p-8">
        <div class="max-w-6xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">🎨 Tailwind CSS Test</h1>
                <p class="text-lg text-gray-600 mb-6">Jika styling di bawah ini terlihat dengan benar, maka Tailwind CSS berfungsi.</p>
                
                <!-- Test Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <div class="bg-blue-100 rounded-xl p-6 border-l-4 border-blue-500">
                        <h3 class="text-lg font-semibold text-blue-900 mb-2">🔵 Blue Card</h3>
                        <p class="text-blue-700">Background biru dengan border kiri</p>
                        <button class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            Blue Button
                        </button>
                    </div>
                    
                    <div class="bg-green-100 rounded-xl p-6 border-l-4 border-green-500">
                        <h3 class="text-lg font-semibold text-green-900 mb-2">🟢 Green Card</h3>
                        <p class="text-green-700">Background hijau dengan border kiri</p>
                        <button class="mt-4 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                            Green Button
                        </button>
                    </div>
                    
                    <div class="bg-yellow-100 rounded-xl p-6 border-l-4 border-yellow-500">
                        <h3 class="text-lg font-semibold text-yellow-900 mb-2">🟡 Yellow Card</h3>
                        <p class="text-yellow-700">Background kuning dengan border kiri</p>
                        <button class="mt-4 px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors duration-200">
                            Yellow Button
                        </button>
                    </div>
                </div>
                
                <!-- Test Gradient -->
                <div class="bg-gradient-to-r from-purple-500 via-pink-500 to-red-500 rounded-2xl p-8 text-white mb-8">
                    <h2 class="text-3xl font-bold mb-4">🌈 Gradient Test</h2>
                    <p class="text-purple-100 text-lg">Jika Anda melihat gradient ungu-pink-merah, Tailwind CSS berfungsi dengan baik.</p>
                </div>
                
                <!-- Test Flexbox -->
                <div class="flex flex-wrap gap-4 mb-8">
                    <div class="flex-1 min-w-48 bg-indigo-100 rounded-lg p-4">
                        <h3 class="font-semibold text-indigo-900">Flex Item 1</h3>
                        <p class="text-indigo-700 text-sm">Flexbox test</p>
                    </div>
                    <div class="flex-1 min-w-48 bg-pink-100 rounded-lg p-4">
                        <h3 class="font-semibold text-pink-900">Flex Item 2</h3>
                        <p class="text-pink-700 text-sm">Flexbox test</p>
                    </div>
                    <div class="flex-1 min-w-48 bg-teal-100 rounded-lg p-4">
                        <h3 class="font-semibold text-teal-900">Flex Item 3</h3>
                        <p class="text-teal-700 text-sm">Flexbox test</p>
                    </div>
                </div>
                
                <!-- Test Table -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">📊 Table Test</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Test Item 1</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                                            Active
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                        <button class="text-red-600 hover:text-red-900">Delete</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Test Item 2</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <div class="w-2 h-2 bg-yellow-400 rounded-full mr-2"></div>
                                            Warning
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                        <button class="text-red-600 hover:text-red-900">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Test Form -->
                <div class="bg-gray-50 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">📝 Form Test</h3>
                    <form class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Test Input</label>
                                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Enter test value">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Test Select</label>
                                <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                    <option>Option 1</option>
                                    <option>Option 2</option>
                                    <option>Option 3</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Test Textarea</label>
                            <textarea rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Enter test message"></textarea>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" onclick="testCSS()" class="px-6 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors duration-200">
                                Test CSS
                            </button>
                            <button type="button" onclick="reloadCSS()" class="px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors duration-200">
                                Reload CSS
                            </button>
                            <button type="button" onclick="location.reload()" class="px-6 py-3 bg-gray-600 text-white rounded-xl hover:bg-gray-700 transition-colors duration-200">
                                Reload Page
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        console.log('🔧 CSS Fix Page Loaded');
        console.log('CSS Paths:');
        console.log('- Asset:', '{{ asset('css/app.css') }}');
        console.log('- URL:', '{{ url('css/app.css') }}');
        console.log('- Environment:', '{{ app()->environment() }}');
        
        function testCSS() {
            const testElement = document.querySelector('.min-h-screen');
            if (testElement) {
                const computedStyle = window.getComputedStyle(testElement);
                console.log('CSS Test Results:');
                console.log('- Min-height:', computedStyle.minHeight);
                console.log('- Background:', computedStyle.backgroundColor);
                console.log('- Padding:', computedStyle.padding);
                console.log('- Display:', computedStyle.display);
                
                if (computedStyle.minHeight === '100vh') {
                    alert('✅ Tailwind CSS berfungsi dengan baik!\n\nMin-height: ' + computedStyle.minHeight + '\nBackground: ' + computedStyle.backgroundColor);
                } else {
                    alert('❌ Tailwind CSS tidak berfungsi.\n\nMin-height: ' + computedStyle.minHeight + '\nExpected: 100vh');
                }
            } else {
                alert('❌ Element test tidak ditemukan');
            }
        }
        
        // Auto test on load
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(testCSS, 2000);
        });
    </script>
</body>
</html>
