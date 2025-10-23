<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIS Tracking System - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-xl shadow-2xl">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">
                    🚌 BIS Tracking System
                </h2>
                <p class="text-gray-600">Admin Dashboard</p>
            </div>

            <div class="space-y-6">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">API Endpoints</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Frontend:</span>
                            <a href="http://localhost:3000" class="text-blue-600 hover:underline">http://localhost:3000</a>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">API Base:</span>
                            <span class="text-gray-900">http://localhost:8000/api</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Quick Actions</h3>
                    <div class="space-y-2">
                        <a href="/login" class="block w-full bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                            🔐 Login Admin
                        </a>
                        <a href="/api/supir/status" class="block w-full bg-purple-600 text-white text-center py-2 px-4 rounded-lg hover:bg-purple-700 transition-colors">
                            📊 Cek Status Sopir
                        </a>
                        <a href="/api/admin/dashboard" class="block w-full bg-green-600 text-white text-center py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                            📈 Dashboard Admin
                        </a>
                    </div>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">System Status</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Backend:</span>
                            <span class="text-green-600 font-semibold">✅ Running</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Database:</span>
                            <span class="text-green-600 font-semibold">✅ Connected</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">API:</span>
                            <span class="text-green-600 font-semibold">✅ Active</span>
                        </div>
                    </div>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <h4 class="font-semibold text-yellow-800 mb-2">ℹ️ Informasi Akses</h4>
                    <ul class="text-sm text-yellow-700 space-y-1">
                        <li>• <strong>Admin:</strong> Login ke /login (admin/admin123)</li>
                        <li>• <strong>API:</strong> Public endpoints tersedia</li>
                        <li>• <strong>Monitoring:</strong> Dashboard admin untuk tracking sopir</li>
                    </ul>
                </div>

                <div class="text-center text-sm text-gray-500">
                    <p>Backend Laravel API Server</p>
                    <p>Port: 8000 | Environment: {{ app()->environment() }}</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>