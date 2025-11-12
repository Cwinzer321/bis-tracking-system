<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Sopir;
use App\Models\AdminLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Log CSRF token info for debugging
        \Log::info('Login attempt', [
            'session_id' => $request->session()->getId(),
            'has_token' => $request->has('_token'),
            'token_match' => hash_equals($request->session()->token(), $request->input('_token') ?? ''),
        ]);
        
        $validator = Validator::make($request->all(), [
            'username' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/[A-Z]/', $value)) {
                        $fail('Username harus mengandung minimal satu huruf besar.');
                    }
                },
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                function ($attribute, $value, $fail) {
                    $errors = [];
                    if (!preg_match('/[A-Z]/', $value)) {
                        $errors[] = 'minimal satu huruf besar';
                    }
                    if (!preg_match('/[a-z]/', $value)) {
                        $errors[] = 'minimal satu huruf kecil';
                    }
                    if (!preg_match('/[0-9]/', $value)) {
                        $errors[] = 'minimal satu angka';
                    }
                    if (!preg_match('/[^A-Za-z0-9]/', $value)) {
                        $errors[] = 'minimal satu karakter khusus';
                    }
                    if (!empty($errors)) {
                        $fail('Password harus mengandung ' . implode(', ', $errors) . '.');
                    }
                },
            ],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 8 karakter.',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        // Find user by username
        $user = User::where('username', $request->username)->first();
        
        if (!$user) {
            \Log::warning('Login failed: User not found', ['username' => $request->username]);
            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Username atau password salah.'
                ], 401);
            }
            return back()
                ->withErrors(['login' => '❌ Username atau password salah. Silakan periksa kembali username dan password Anda.'])
                ->withInput();
        }

        // Check password
        if (!Hash::check($request->password, $user->password)) {
            \Log::warning('Login failed: Invalid password', ['username' => $request->username, 'user_id' => $user->id]);
            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Username atau password salah.'
                ], 401);
            }
            return back()
                ->withErrors(['login' => '❌ Username atau password salah. Silakan periksa kembali username dan password Anda.'])
                ->withInput();
        }

        // Load sopir relationship
        $user->load('sopir');
        
        // Allow admin and sopir/supir login
        $allowedRoles = ['admin', 'sopir', 'supir'];
        if (!in_array($user->role, $allowedRoles)) {
            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Role tidak diizinkan.'
                ], 403);
            }
            return back()
                ->withErrors(['login' => '❌ Akses ditolak. Role akun Anda tidak diizinkan untuk login.'])
                ->withInput();
        }
        
        if (!$user->isActive()) {
            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun tidak aktif'
                ], 401);
            }
            return back()
                ->withErrors(['login' => '❌ Akun Anda tidak aktif. Silakan hubungi administrator.'])
                ->withInput();
        }

        // Manually login user for session
        Auth::login($user);
        
        $user->update(['last_login_at' => now()]);
        
        // Log admin activity (only for admin)
        if ($user->role === 'admin') {
            AdminLog::create([
                'admin_id' => $user->id,
                'action' => 'login',
                'description' => 'Admin login ke sistem'
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        if ($request->wantsJson() || $request->expectsJson()) {
            $response = [
                'success' => true,
                'message' => 'Login berhasil',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'username' => $user->username,
                        'email' => $user->email ?? '',
                        'role' => $user->role,
                        'status' => $user->status,
                        'no_wa' => $user->no_wa ?? '',
                    ],
                    'token' => $token,
                ],
            ];
            
            // Include sopir data if user is sopir
            if (in_array($user->role, ['sopir', 'supir']) && $user->sopir) {
                $response['data']['sopir'] = $user->sopir;
            }
            
            \Log::info('Login successful', ['user_id' => $user->id, 'username' => $user->username, 'role' => $user->role]);
            return response()->json($response);
        }

        // For web requests, regenerate session to prevent CSRF issues
        // IMPORTANT: regenerate BEFORE redirect to ensure new session is saved
        $request->session()->regenerate();
        $request->session()->save();
        
        // Redirect to dashboard
        if (Auth::check()) {
            \Log::info('Redirecting to dashboard', [
                'user_id' => $user->id,
                'session_id' => $request->session()->getId(),
                'authenticated' => Auth::check()
            ]);
            return redirect()->route('admin.dashboard')
                ->with('success', 'Login berhasil!');
        } else {
            \Log::error('Auth check failed after login', ['user_id' => $user->id]);
            return back()->withErrors(['username' => 'Authentication failed'])->withInput();
        }
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        
        // Log admin activity
        if ($user && $user->isAdmin()) {
            AdminLog::create([
                'admin_id' => $user->id,
                'action' => 'logout',
                'description' => 'Admin logout dari sistem'
            ]);
        }

        // Handle web logout (session-based)
        if ($request->is('web/*') || !$request->wantsJson()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('login')->with('success', 'Logout berhasil');
        }

        // Handle API logout (token-based)
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }

    public function registerSupir(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6',
            'no_wa' => 'required|string|max:20',
            'nama_sopir' => 'required|string|max:100',
            'id_driver' => 'required|string|max:50|unique:sopir',
            'plat_nomor_bus' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Create user
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'supir',
            'status' => 'active',
            'no_wa' => $request->no_wa,
        ]);

        // Create sopir data
        $sopir = Sopir::create([
            'user_id' => $user->id,
            'nama_sopir' => $request->nama_sopir,
            'id_driver' => $request->id_driver,
            'plat_nomor_bus' => $request->plat_nomor_bus,
            'no_wa' => $request->no_wa,
        ]);

        // Load sopir relationship
        $user->load('sopir');

        // Create token for immediate login
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi sopir berhasil',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'email' => $user->email ?? '',
                    'role' => $user->role,
                    'status' => $user->status,
                    'no_wa' => $user->no_wa ?? '',
                ],
                'token' => $token,
                'sopir' => $sopir
            ]
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user()->load('sopir');
        
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email ?? '',
                'role' => $user->role,
                'status' => $user->status,
                'no_wa' => $user->no_wa ?? '',
            ],
            'sopir_data' => $user->isSupir() ? $user->sopir : null
        ]);
    }

    public function showLogin()
    {
        return view('auth.login');
    }
}