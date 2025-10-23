<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test CSS Loading - Sistem Bis</title>
    
    <!-- Test multiple CSS loading methods -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css?v=' . time()) }}" rel="stylesheet">
    
    <!-- Fallback CSS -->
    <style>
        .test-fallback {
            background-color: #f0f0f0;
            padding: 20px;
            border: 2px solid #333;
            margin: 10px 0;
        }
        .test-fallback h1 {
            color: #333;
            font-size: 24px;
        }
    </style>
</head>
<body>
    <!-- Fallback styling -->
    <div class="test-fallback">
        <h1>🔧 CSS Test Page</h1>
        <p>Jika Anda melihat styling ini, berarti CSS tidak ter-load dengan benar.</p>
    </div>
    
    <!-- Tailwind CSS Test -->
    <div class="min-h-screen bg-gray-100 p-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">🧪 CSS Loading Test</h1>
                <p class="text-lg text-gray-600 mb-6">Halaman ini untuk memverifikasi apakah Tailwind CSS ter-load dengan benar.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-blue-100 rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-blue-900 mb-2">Test Card 1</h3>
                        <p class="text-blue-700">Jika card ini memiliki background biru dan styling yang benar, CSS berfungsi.</p>
                    </div>
                    
                    <div class="bg-green-100 rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-green-900 mb-2">Test Card 2</h3>
                        <p class="text-green-700">Card ini seharusnya memiliki background hijau.</p>
                    </div>
                    
                    <div class="bg-yellow-100 rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-yellow-900 mb-2">Test Card 3</h3>
                        <p class="text-yellow-700">Card ini seharusnya memiliki background kuning.</p>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl p-8 text-white mb-8">
                    <h2 class="text-2xl font-bold mb-4">Gradient Test</h2>
                    <p class="text-purple-100">Jika Anda melihat gradient ungu ke pink, Tailwind CSS berfungsi dengan baik.</p>
                </div>
                
                <div class="space-y-4">
                    <button class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        Test Button 1
                    </button>
                    <button class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 ml-4">
                        Test Button 2
                    </button>
                    <button class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 ml-4">
                        Test Button 3
                    </button>
                </div>
                
                <div class="mt-8 p-6 bg-gray-50 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Debug Information:</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <p><strong>CSS Path:</strong> {{ asset('css/app.css') }}</p>
                        <p><strong>CSS Path with Cache:</strong> {{ asset('css/app.css?v=' . time()) }}</p>
                        <p><strong>Environment:</strong> {{ app()->environment() }}</p>
                        <p><strong>App URL:</strong> {{ config('app.url') }}</p>
                        <p><strong>Asset URL:</strong> {{ config('app.asset_url') ?: 'Not set' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        console.log('🧪 CSS Test Page Loaded');
        console.log('CSS Path:', '{{ asset('css/app.css') }}');
        console.log('Environment:', '{{ app()->environment() }}');
        
        // Test if Tailwind classes are working
        document.addEventListener('DOMContentLoaded', function() {
            const testElement = document.querySelector('.min-h-screen');
            if (testElement) {
                const computedStyle = window.getComputedStyle(testElement);
                console.log('Min-height applied:', computedStyle.minHeight);
                console.log('Background color:', computedStyle.backgroundColor);
            }
        });
    </script>
</body>
</html>
