<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Sopir;
use App\Models\AdminLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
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

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Only allow admin login
            if ($user->role !== 'admin') {
                Auth::logout();
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Akses ditolak. Hanya admin yang dapat login.'
                    ], 403);
                }
                return back()->withErrors(['username' => 'Akses ditolak. Hanya admin yang dapat login.'])->withInput();
            }
            
            if (!$user->isActive()) {
                Auth::logout();
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Akun tidak aktif'
                    ], 401);
                }
                return back()->withErrors(['username' => 'Akun tidak aktif'])->withInput();
            }

            $user->update(['last_login_at' => now()]);
            
            // Log admin activity
            AdminLog::create([
                'admin_id' => $user->id,
                'action' => 'login',
                'description' => 'Admin login ke sistem'
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Login berhasil',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'username' => $user->username,
                        'role' => $user->role,
                        'status' => $user->status,
                    ],
                    'token' => $token,
                ]);
            }

            // Debug: Check if user is authenticated
            if (Auth::check()) {
                return redirect()->route('admin.dashboard');
            } else {
                return back()->withErrors(['username' => 'Authentication failed'])->withInput();
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah'
            ], 401);
        }

        return back()->withErrors(['username' => 'Username atau password salah'])->withInput();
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

        return response()->json([
            'success' => true,
            'message' => 'Registrasi sopir berhasil',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'role' => $user->role,
            ],
            'sopir' => $sopir
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'role' => $user->role,
                'status' => $user->status,
                'no_wa' => $user->no_wa,
            ],
            'sopir_data' => $user->isSupir() ? $user->sopir : null
        ]);
    }

    public function showLogin()
    {
        return view('auth.login');
    }
}