<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug CSS Loading - Sistem Bis</title>
    
    <!-- Inline CSS untuk fallback -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .debug-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .debug-section {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .success { background-color: #d4edda; border-color: #c3e6cb; }
        .error { background-color: #f8d7da; border-color: #f5c6cb; }
        .warning { background-color: #fff3cd; border-color: #ffeaa7; }
        .info { background-color: #d1ecf1; border-color: #bee5eb; }
        .test-button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }
        .test-button:hover {
            background-color: #0056b3;
        }
    </style>
    
    <!-- Try to load Tailwind CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" onerror="console.error('Failed to load app.css')">
    <link href="{{ asset('css/app.css?v=' . time()) }}" rel="stylesheet" onerror="console.error('Failed to load app.css with cache buster')">
</head>
<body>
    <div class="debug-container">
        <h1>🔧 Debug CSS Loading</h1>
        
        <div class="debug-section info">
            <h2>📋 System Information</h2>
            <ul>
                <li><strong>Environment:</strong> {{ app()->environment() }}</li>
                <li><strong>App URL:</strong> {{ config('app.url') }}</li>
                <li><strong>Asset URL:</strong> {{ config('app.asset_url') ?: 'Not set' }}</li>
                <li><strong>Current URL:</strong> {{ request()->url() }}</li>
                <li><strong>Base URL:</strong> {{ url('/') }}</li>
            </ul>
        </div>
        
        <div class="debug-section info">
            <h2>📁 CSS File Information</h2>
            <ul>
                <li><strong>CSS Path (asset):</strong> {{ asset('css/app.css') }}</li>
                <li><strong>CSS Path (public_path):</strong> {{ public_path('css/app.css') }}</li>
                <li><strong>CSS Exists:</strong> {{ file_exists(public_path('css/app.css')) ? 'Yes' : 'No' }}</li>
                <li><strong>CSS Size:</strong> {{ file_exists(public_path('css/app.css')) ? filesize(public_path('css/app.css')) . ' bytes' : 'File not found' }}</li>
                <li><strong>CSS Modified:</strong> {{ file_exists(public_path('css/app.css')) ? date('Y-m-d H:i:s', filemtime(public_path('css/app.css'))) : 'File not found' }}</li>
            </ul>
        </div>
        
        <div class="debug-section warning">
            <h2>🧪 CSS Loading Test</h2>
            <p>Jika styling di bawah ini terlihat dengan benar, maka Tailwind CSS berfungsi:</p>
            
            <!-- Test Tailwind classes -->
            <div class="min-h-screen bg-gray-100 p-8">
                <div class="max-w-4xl mx-auto">
                    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
                        <h1 class="text-4xl font-bold text-gray-900 mb-4">Tailwind CSS Test</h1>
                        <p class="text-lg text-gray-600 mb-6">Jika Anda melihat styling yang benar di sini, CSS berfungsi.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-blue-100 rounded-xl p-6">
                                <h3 class="text-lg font-semibold text-blue-900 mb-2">Blue Card</h3>
                                <p class="text-blue-700">Background biru dengan border radius</p>
                            </div>
                            
                            <div class="bg-green-100 rounded-xl p-6">
                                <h3 class="text-lg font-semibold text-green-900 mb-2">Green Card</h3>
                                <p class="text-green-700">Background hijau dengan border radius</p>
                            </div>
                            
                            <div class="bg-yellow-100 rounded-xl p-6">
                                <h3 class="text-lg font-semibold text-yellow-900 mb-2">Yellow Card</h3>
                                <p class="text-yellow-700">Background kuning dengan border radius</p>
                            </div>
                        </div>
                        
                        <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl p-8 text-white mb-8">
                            <h2 class="text-2xl font-bold mb-4">Gradient Test</h2>
                            <p class="text-purple-100">Gradient ungu ke pink</p>
                        </div>
                        
                        <div class="space-y-4">
                            <button class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                Blue Button
                            </button>
                            <button class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 ml-4">
                                Green Button
                            </button>
                            <button class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 ml-4">
                                Red Button
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="debug-section success">
            <h2>✅ Fallback Styling</h2>
            <p>Jika Anda melihat styling ini dengan benar, berarti fallback CSS berfungsi.</p>
            <button class="test-button" onclick="testCSS()">Test CSS Loading</button>
            <button class="test-button" onclick="reloadPage()">Reload Page</button>
        </div>
        
        <div class="debug-section error">
            <h2>❌ Troubleshooting Steps</h2>
            <ol>
                <li>Periksa apakah file <code>public/css/app.css</code> ada</li>
                <li>Periksa apakah file CSS dapat diakses via browser</li>
                <li>Periksa console browser untuk error</li>
                <li>Periksa network tab untuk request CSS</li>
                <li>Jalankan <code>npm run production</code> untuk rebuild CSS</li>
            </ol>
        </div>
    </div>
    
    <script>
        console.log('🔧 Debug CSS Page Loaded');
        console.log('CSS Path:', '{{ asset('css/app.css') }}');
        console.log('Environment:', '{{ app()->environment() }}');
        
        function testCSS() {
            // Test if Tailwind classes are working
            const testElement = document.querySelector('.min-h-screen');
            if (testElement) {
                const computedStyle = window.getComputedStyle(testElement);
                console.log('Min-height:', computedStyle.minHeight);
                console.log('Background:', computedStyle.backgroundColor);
                console.log('Padding:', computedStyle.padding);
                
                if (computedStyle.minHeight === '100vh') {
                    alert('✅ Tailwind CSS berfungsi dengan baik!');
                } else {
                    alert('❌ Tailwind CSS tidak berfungsi. Min-height: ' + computedStyle.minHeight);
                }
            } else {
                alert('❌ Element test tidak ditemukan');
            }
        }
        
        function reloadPage() {
            location.reload();
        }
        
        // Auto test on load
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(testCSS, 1000);
        });
    </script>
</body>
</html>
