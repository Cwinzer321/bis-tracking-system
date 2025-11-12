<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
// Set halaman awal ke login
Route::get('/', [AuthController::class, 'showLogin'])->name('root');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes (protected - admin only)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // API endpoints untuk dashboard data (menggunakan session auth, bukan token)
    Route::get('/admin/api/dashboard', [AdminController::class, 'dashboard'])->name('admin.api.dashboard');
    Route::get('/admin/api/sopir-locations', [AdminController::class, 'getSopirLocations'])->name('admin.api.sopir-locations');
    Route::get('/admin/api/violations', [AdminController::class, 'getViolations'])->name('admin.api.violations');
    
    Route::get('/admin/vehicles', [AdminController::class, 'vehicles'])->name('admin.vehicles');
    Route::get('/admin/violations', [AdminController::class, 'violations'])->name('admin.violations');
    Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/admin/map', [AdminController::class, 'map'])->name('admin.map');
    Route::get('/admin/driver-monitoring', function () {
        return view('admin.driver-monitoring');
    })->name('admin.driver-monitoring');
    Route::get('/admin/tracking-data', function () {
        return view('admin.tracking-data');
    })->name('admin.tracking-data');
    Route::get('/admin/reports-fixed', function () {
        return view('admin.reports-fixed', [
            'violationStats' => collect([
                'low' => 15,
                'medium' => 8,
                'high' => 3
            ]),
            'statusStats' => collect([
                'pending' => 12,
                'acknowledged' => 10,
                'resolved' => 4
            ]),
            'recentActivity' => [
                'violations' => 26,
                'gps_updates' => 150,
                'active_tracking' => 5
            ]
        ]);
    })->name('admin.reports-fixed');
    Route::get('/admin/map', [AdminController::class, 'map'])->name('admin.map');
    Route::get('/admin/map-fixed', function () {
        return view('admin.map-fixed');
    })->name('admin.map-fixed');
    Route::get('/admin/map-cdn', function () {
        return view('admin.map-cdn');
    })->name('admin.map-cdn');
    Route::get('/admin/map-clean', function () {
        return view('admin.map-clean');
    })->name('admin.map-clean');
    Route::get('/admin/map-improved', function () {
        return view('admin.map-improved');
    })->name('admin.map-improved');
    Route::get('/admin/dashboard-cdn', function () {
        return view('admin.dashboard-cdn');
    })->name('admin.dashboard-cdn');
    Route::get('/admin/vehicles-cdn', function () {
        return view('admin.vehicles-cdn');
    })->name('admin.vehicles-cdn');
    Route::get('/admin/violations-cdn', function () {
        return view('admin.violations-cdn');
    })->name('admin.violations-cdn');
    Route::get('/admin/index-cdn', function () {
        return view('admin.index-cdn');
    })->name('admin.index-cdn');
    Route::get('/admin', function () {
        return view('admin.index');
    })->name('admin.index');
    Route::get('/admin/map-simple', function () {
        return view('admin.map-simple');
    })->name('admin.map-simple');
    
    // API routes for admin
    Route::get('/admin/violations/{id}', [AdminController::class, 'getViolationDetail']);
    Route::post('/admin/violations/{id}/status', [AdminController::class, 'updateViolationStatus']);
    Route::delete('/admin/violations/{id}', [AdminController::class, 'deleteViolation']);
    
    // WhatsApp messaging routes
    Route::get('/admin/api/sopir-list', [AdminController::class, 'getSopirList']);
    Route::post('/admin/api/send-whatsapp', [AdminController::class, 'sendWhatsAppMessage']);
});

// Test routes (no auth required)
Route::get('/test-styling', function () {
    return view('test-styling');
})->name('test.styling');

Route::get('/simple-test', function () {
    return view('simple-test');
})->name('simple.test');

Route::get('/map-test', function () {
    return view('admin.map-simple');
})->name('map.test');

Route::get('/map-standalone', function () {
    return view('map-standalone');
})->name('map.standalone');

Route::get('/map-free', function () {
    return view('map-free');
})->name('map.free');

Route::get('/reports-simple', function () {
    return view('reports-simple');
})->name('reports.simple');

Route::get('/reports-production', function () {
    return view('reports-production');
})->name('reports.production');

Route::get('/test-layout', function () {
    return view('test-layout');
})->name('test.layout');

Route::get('/test-simple-layout', function () {
    return view('test-simple-layout');
})->name('test.simple.layout');

Route::get('/test-css', function () {
    return view('test-css');
})->name('test.css');

Route::get('/debug-css', function () {
    return view('debug-css');
})->name('debug.css');

Route::get('/css-fix', function () {
    return view('css-fix');
})->name('css.fix');

Route::get('/css-hybrid', function () {
    return view('css-hybrid');
})->name('css.hybrid');