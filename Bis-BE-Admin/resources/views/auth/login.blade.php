<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin - Sistem Tracking BIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes slide-in {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }
        body {
            overflow: hidden;
        }
        @media (max-height: 700px) {
            .compact-mode {
                transform: scale(0.9);
            }
        }
    </style>
</head>
<body class="gradient-bg min-h-screen overflow-hidden">
    <div class="h-screen flex items-center justify-center py-2 px-4 sm:px-6 overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute top-3 left-3 w-16 h-16 bg-green-200 rounded-full opacity-20 float-animation"></div>
        <div class="absolute bottom-3 right-3 w-20 h-20 bg-green-300 rounded-full opacity-20 float-animation" style="animation-delay: 2s;"></div>

        <div class="max-w-md w-full space-y-3 relative z-10 compact-mode">
            <!-- Logo and Header -->
            <div class="text-center">
                <div class="mx-auto w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg mb-2">
                    <span class="text-white text-2xl">🚌</span>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-1">
                    Sistem Tracking BIS
                </h2>
                <p class="text-sm text-gray-600">Login Admin</p>
            </div>

            <!-- Login Form Card -->
            <div class="glass-effect rounded-xl shadow-xl p-5 border border-green-100">
                <form method="POST" action="{{ route('login.post') }}" class="space-y-4" id="loginForm">
                    @csrf
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf-token">
                    
                    @if (session('success'))
                        <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <p class="text-green-700 text-sm font-medium">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif
                    
                    @if ($errors->any())
                        <div id="error-message" class="bg-red-50 border-l-4 border-red-500 rounded-lg p-3 mb-3 animate-pulse shadow-md">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                <div class="flex-1">
                                    <h3 class="text-red-800 font-bold text-xs mb-1">⚠️ Login Gagal!</h3>
                                    @foreach ($errors->all() as $error)
                                        <p class="text-red-700 text-xs font-medium">• {{ $error }}</p>
                                    @endforeach
                                </div>
                                <button onclick="document.getElementById('error-message').remove()" class="text-red-400 hover:text-red-600 ml-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <script>
                            // Scroll to error message and add attention
                            document.addEventListener('DOMContentLoaded', function() {
                                const errorMsg = document.getElementById('error-message');
                                if (errorMsg) {
                                    // Scroll to error
                                    errorMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                    
                                    // Add shake animation
                                    errorMsg.style.animation = 'shake 0.5s ease-in-out';
                                    
                                    // Flash animation
                                    setTimeout(() => {
                                        errorMsg.classList.remove('animate-pulse');
                                    }, 2000);
                                    
                                    // Vibrate if supported (mobile)
                                    if (navigator.vibrate) {
                                        navigator.vibrate([200, 100, 200]);
                                    }
                                    
                                    // Focus on first input field
                                    const usernameInput = document.getElementById('username');
                                    if (usernameInput) {
                                        setTimeout(() => usernameInput.focus(), 500);
                                    }
                                }
                            });
                        </script>
                        <style>
                            @keyframes shake {
                                0%, 100% { transform: translateX(0); }
                                10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                                20%, 40%, 60%, 80% { transform: translateX(5px); }
                            }
                        </style>
                    @endif
                    
                    <div>
                        <label for="username" class="block text-xs font-semibold text-gray-700 mb-1">
                            Nama Pengguna
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <input
                                id="username"
                                name="username"
                                type="text"
                                required
                                value="{{ old('username') }}"
                                class="block w-full pl-9 pr-3 py-2 text-sm border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors text-gray-900 placeholder-gray-400"
                                placeholder="Masukkan nama pengguna"
                                oninput="validateUsername(this)"
                            />
                        </div>
                        <div id="username-error" class="mt-1 text-xs text-red-600 hidden"></div>
                        <div id="username-hint" class="mt-0.5 text-xs text-gray-500">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Minimal 1 huruf besar
                            </span>
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-gray-700 mb-1">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                class="block w-full pl-9 pr-3 py-2 text-sm border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors text-gray-900 placeholder-gray-400"
                                placeholder="Masukkan kata sandi"
                                oninput="validatePassword(this)"
                            />
                        </div>
                        <div id="password-error" class="mt-1 text-xs text-red-600 hidden"></div>
                        <div id="password-requirements" class="mt-1.5 text-xs text-gray-600">
                            <p class="font-semibold mb-1 text-xs">Kriteria:</p>
                            <div class="grid grid-cols-2 gap-x-2 gap-y-0.5">
                                <div id="req-length" class="flex items-center">
                                    <span class="req-icon mr-1 text-xs">○</span>
                                    <span class="text-xs">8+ karakter</span>
                                </div>
                                <div id="req-uppercase" class="flex items-center">
                                    <span class="req-icon mr-1 text-xs">○</span>
                                    <span class="text-xs">Huruf besar</span>
                                </div>
                                <div id="req-lowercase" class="flex items-center">
                                    <span class="req-icon mr-1 text-xs">○</span>
                                    <span class="text-xs">Huruf kecil</span>
                                </div>
                                <div id="req-number" class="flex items-center">
                                    <span class="req-icon mr-1 text-xs">○</span>
                                    <span class="text-xs">Angka</span>
                                </div>
                                <div id="req-special" class="flex items-center col-span-2">
                                    <span class="req-icon mr-1 text-xs">○</span>
                                    <span class="text-xs">Karakter khusus</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-2.5 px-4 rounded-lg hover:from-green-600 hover:to-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all font-semibold text-sm shadow-md hover:shadow-lg"
                    >
                        <span class="flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            Masuk
                        </span>
                    </button>
                </form>
            </div>

            <!-- Info Card -->
            <div class="glass-effect rounded-lg shadow-md p-3 border border-green-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-green-600 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-xs font-semibold text-gray-700">Demo:</p>
                    </div>
                    <p class="text-xs text-gray-600">
                        <span class="font-semibold text-green-600">Admin</span> / 
                        <span class="font-semibold text-green-600">Admin123!</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Validasi Username
        function validateUsername(input) {
            const username = input.value;
            const errorDiv = document.getElementById('username-error');
            const hintDiv = document.getElementById('username-hint');
            
            if (username.length === 0) {
                errorDiv.classList.add('hidden');
                return true;
            }
            
            const hasUppercase = /[A-Z]/.test(username);
            
            if (!hasUppercase) {
                input.classList.remove('border-green-500');
                input.classList.add('border-red-500');
                errorDiv.textContent = 'Username harus mengandung minimal satu huruf besar.';
                errorDiv.classList.remove('hidden');
                hintDiv.classList.add('text-red-500');
                return false;
            } else {
                input.classList.remove('border-red-500');
                input.classList.add('border-green-500');
                errorDiv.classList.add('hidden');
                hintDiv.classList.remove('text-red-500');
                hintDiv.classList.add('text-green-600');
                return true;
            }
        }
        
        // Validasi Password
        function validatePassword(input) {
            const password = input.value;
            const errorDiv = document.getElementById('password-error');
            
            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /[0-9]/.test(password),
                special: /[^A-Za-z0-9]/.test(password)
            };
            
            // Update visual indicators
            updateRequirement('req-length', requirements.length);
            updateRequirement('req-uppercase', requirements.uppercase);
            updateRequirement('req-lowercase', requirements.lowercase);
            updateRequirement('req-number', requirements.number);
            updateRequirement('req-special', requirements.special);
            
            const allMet = Object.values(requirements).every(req => req === true);
            
            if (password.length === 0) {
                input.classList.remove('border-red-500', 'border-green-500');
                errorDiv.classList.add('hidden');
                return true;
            }
            
            if (!allMet) {
                input.classList.remove('border-green-500');
                input.classList.add('border-red-500');
                const missing = [];
                if (!requirements.length) missing.push('minimal 8 karakter');
                if (!requirements.uppercase) missing.push('minimal satu huruf besar');
                if (!requirements.lowercase) missing.push('minimal satu huruf kecil');
                if (!requirements.number) missing.push('minimal satu angka');
                if (!requirements.special) missing.push('minimal satu karakter khusus');
                errorDiv.textContent = 'Password harus mengandung: ' + missing.join(', ') + '.';
                errorDiv.classList.remove('hidden');
                return false;
            } else {
                input.classList.remove('border-red-500');
                input.classList.add('border-green-500');
                errorDiv.classList.add('hidden');
                return true;
            }
        }
        
        function updateRequirement(id, met) {
            const element = document.getElementById(id);
            const icon = element.querySelector('.req-icon');
            if (met) {
                icon.textContent = '✓';
                icon.classList.add('text-green-600', 'font-bold');
                icon.classList.remove('text-gray-400');
                element.classList.add('text-green-600');
                element.classList.remove('text-gray-600');
            } else {
                icon.textContent = '○';
                icon.classList.remove('text-green-600', 'font-bold');
                icon.classList.add('text-gray-400');
                element.classList.remove('text-green-600');
                element.classList.add('text-gray-600');
            }
        }
        
        // Show error notification function
        function showErrorNotification(message) {
            // Remove existing notification if any
            const existing = document.getElementById('client-error-notification');
            if (existing) {
                existing.remove();
            }
            
            // Create error notification
            const errorDiv = document.createElement('div');
            errorDiv.id = 'client-error-notification';
            errorDiv.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-4 rounded-lg shadow-2xl z-50 animate-slide-in';
            errorDiv.innerHTML = `
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold">${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-red-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            `;
            
            document.body.appendChild(errorDiv);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (errorDiv.parentElement) {
                    errorDiv.style.transition = 'opacity 0.5s';
                    errorDiv.style.opacity = '0';
                    setTimeout(() => errorDiv.remove(), 500);
                }
            }, 5000);
            
            // Scroll to top to see notification
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        // Validasi form sebelum submit
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('loginForm');
            const metaToken = document.querySelector('meta[name="csrf-token"]');
            const tokenInput = document.getElementById('csrf-token');
            
            if (metaToken && tokenInput) {
                // Update token value
                tokenInput.value = metaToken.getAttribute('content');
                console.log('CSRF token updated:', tokenInput.value.substring(0, 10) + '...');
            }
            
            // Form validation and submission
            if (form) {
                form.addEventListener('submit', function(e) {
                    const usernameInput = document.getElementById('username');
                    const passwordInput = document.getElementById('password');
                    
                    // Validate client-side first
                    const usernameValid = validateUsername(usernameInput);
                    const passwordValid = validatePassword(passwordInput);
                    
                    if (!usernameValid || !passwordValid) {
                        e.preventDefault();
                        showErrorNotification('Mohon perbaiki kesalahan pada form sebelum melanjutkan.');
                        // Scroll to first error
                        if (!usernameValid) {
                            usernameInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            usernameInput.focus();
                        } else if (!passwordValid) {
                            passwordInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            passwordInput.focus();
                        }
                        return false;
                    }
                    
                    // Get fresh token just before submit
                    const freshMetaToken = document.querySelector('meta[name="csrf-token"]');
                    if (freshMetaToken && tokenInput) {
                        tokenInput.value = freshMetaToken.getAttribute('content');
                    }
                    
                    // Validate token exists
                    if (!tokenInput || !tokenInput.value) {
                        e.preventDefault();
                        showErrorNotification('CSRF token tidak ditemukan. Silakan refresh halaman dan coba lagi.');
                        setTimeout(() => window.location.reload(true), 2000);
                        return false;
                    }
                    
                    console.log('Submitting form with token:', tokenInput.value.substring(0, 10) + '...');
                });
            }
            
            // Auto-refresh token every 30 seconds to prevent expiration
            setInterval(function() {
                fetch('/login', {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newToken = doc.querySelector('meta[name="csrf-token"]');
                    if (newToken && tokenInput) {
                        tokenInput.value = newToken.getAttribute('content');
                        console.log('CSRF token auto-refreshed');
                    }
                })
                .catch(err => console.log('Token refresh failed:', err));
            }, 30000);
        });
    </script>
</body>
</html>
