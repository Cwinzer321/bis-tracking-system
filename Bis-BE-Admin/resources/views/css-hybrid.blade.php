<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSS Hybrid - Sistem Bis</title>
    
    <!-- Try compiled CSS first -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" onerror="loadCDN()">
    
    <!-- Fallback CDN -->
    <script>
        function loadCDN() {
            console.log('Compiled CSS failed, loading CDN fallback');
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = 'https://cdn.tailwindcss.com/3.4.0';
            document.head.appendChild(link);
            
            // Add Tailwind config
            const script = document.createElement('script');
            script.textContent = `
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
            `;
            document.head.appendChild(script);
        }
        
        // Test if compiled CSS loaded
        window.addEventListener('load', function() {
            setTimeout(function() {
                const testElement = document.querySelector('.min-h-screen');
                if (testElement) {
                    const computedStyle = window.getComputedStyle(testElement);
                    if (computedStyle.minHeight !== '100vh') {
                        console.log('Compiled CSS not working, loading CDN');
                        loadCDN();
                    } else {
                        console.log('Compiled CSS working correctly');
                    }
                }
            }, 1000);
        });
    </script>
</head>
<body>
    <div class="min-h-screen bg-gray-100 p-8">
        <div class="max-w-6xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">🎨 CSS Hybrid Test</h1>
                <p class="text-lg text-gray-600 mb-6">Halaman ini menggunakan compiled CSS dengan fallback CDN jika diperlukan.</p>
                
                <!-- Status Indicator -->
                <div id="cssStatus" class="mb-6 p-4 rounded-lg">
                    <p class="text-sm">🔄 Checking CSS status...</p>
                </div>
                
                <!-- Test Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-blue-100 rounded-xl p-6 border-l-4 border-blue-500">
                        <h3 class="text-lg font-semibold text-blue-900 mb-2">🔵 Blue Card</h3>
                        <p class="text-blue-700">Test card dengan background biru</p>
                        <button class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            Blue Button
                        </button>
                    </div>
                    
                    <div class="bg-green-100 rounded-xl p-6 border-l-4 border-green-500">
                        <h3 class="text-lg font-semibold text-green-900 mb-2">🟢 Green Card</h3>
                        <p class="text-green-700">Test card dengan background hijau</p>
                        <button class="mt-4 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                            Green Button
                        </button>
                    </div>
                    
                    <div class="bg-yellow-100 rounded-xl p-6 border-l-4 border-yellow-500">
                        <h3 class="text-lg font-semibold text-yellow-900 mb-2">🟡 Yellow Card</h3>
                        <p class="text-yellow-700">Test card dengan background kuning</p>
                        <button class="mt-4 px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors duration-200">
                            Yellow Button
                        </button>
                    </div>
                </div>
                
                <!-- Test Gradient -->
                <div class="bg-gradient-to-r from-purple-500 via-pink-500 to-red-500 rounded-2xl p-8 text-white mb-8">
                    <h2 class="text-3xl font-bold mb-4">🌈 Gradient Test</h2>
                    <p class="text-purple-100 text-lg">Gradient ungu-pink-merah untuk test Tailwind CSS</p>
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
        function testCSS() {
            const testElement = document.querySelector('.min-h-screen');
            if (testElement) {
                const computedStyle = window.getComputedStyle(testElement);
                console.log('CSS Test Results:');
                console.log('- Min-height:', computedStyle.minHeight);
                console.log('- Background:', computedStyle.backgroundColor);
                console.log('- Padding:', computedStyle.padding);
                
                const statusElement = document.getElementById('cssStatus');
                if (computedStyle.minHeight === '100vh') {
                    statusElement.className = 'mb-6 p-4 rounded-lg bg-green-100 border border-green-300';
                    statusElement.innerHTML = '<p class="text-sm text-green-800">✅ Tailwind CSS berfungsi dengan baik! (Min-height: ' + computedStyle.minHeight + ')</p>';
                    alert('✅ Tailwind CSS berfungsi dengan baik!');
                } else {
                    statusElement.className = 'mb-6 p-4 rounded-lg bg-red-100 border border-red-300';
                    statusElement.innerHTML = '<p class="text-sm text-red-800">❌ Tailwind CSS tidak berfungsi. (Min-height: ' + computedStyle.minHeight + ', Expected: 100vh)</p>';
                    alert('❌ Tailwind CSS tidak berfungsi.\n\nMin-height: ' + computedStyle.minHeight + '\nExpected: 100vh');
                }
            } else {
                alert('❌ Element test tidak ditemukan');
            }
        }
        
        // Auto test on load
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const testElement = document.querySelector('.min-h-screen');
                if (testElement) {
                    const computedStyle = window.getComputedStyle(testElement);
                    const statusElement = document.getElementById('cssStatus');
                    
                    if (computedStyle.minHeight === '100vh') {
                        statusElement.className = 'mb-6 p-4 rounded-lg bg-green-100 border border-green-300';
                        statusElement.innerHTML = '<p class="text-sm text-green-800">✅ Compiled CSS berfungsi dengan baik!</p>';
                    } else {
                        statusElement.className = 'mb-6 p-4 rounded-lg bg-yellow-100 border border-yellow-300';
                        statusElement.innerHTML = '<p class="text-sm text-yellow-800">⚠️ Compiled CSS tidak berfungsi, mencoba CDN fallback...</p>';
                    }
                }
            }, 2000);
        });
    </script>
</body>
</html>
