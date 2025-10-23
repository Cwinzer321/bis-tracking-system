<?php

namespace App\Http\Controllers;

use App\Models\Sopir;
use App\Models\Tracking;
use App\Models\DriverLocation;
use App\Models\Violation;
use App\Models\AdminLog;
use App\Models\Bus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        // Check if request wants JSON (API call)
        if ($request->wantsJson() || $request->is('api/*')) {
            $totalSopir = Sopir::count();
            $onlineSopir = Sopir::where('status_kerja', 'online')->count();
            $movingBus = Sopir::where('status_kerja', 'jalan')->count();
            $pendingViolations = Violation::where('status', 'pending')->count();

            $recentViolations = Violation::with(['sopir', 'tracking'])
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            $activeSopir = Sopir::with(['user', 'activeTracking', 'latestLocation'])
                ->where('status_kerja', 'online')
                ->get();

            return response()->json([
                'success' => true,
                'statistics' => [
                    'total_sopir' => $totalSopir,
                    'online_sopir' => $onlineSopir,
                    'moving_bus' => $movingBus,
                    'pending_violations' => $pendingViolations,
                ],
                'recent_violations' => $recentViolations,
                'active_sopir' => $activeSopir
            ]);
        }

        // Return view for web requests
        return view('admin.dashboard');
    }

    public function map(Request $request)
    {
        return view('admin.map');
    }

    public function vehicles(Request $request)
    {
        return view('admin.vehicles');
    }

    public function violations(Request $request)
    {
        return view('admin.violations');
    }

    public function reports(Request $request)
    {
        return view('admin.reports');
    }

    public function getSopirLocations()
    {
        $sopirLocations = Sopir::with(['user', 'activeTracking', 'latestLocation'])
            ->where('gps_active', true)
            ->where('status_kerja', '!=', 'offline')
            ->get()
            ->map(function ($sopir) {
                $location = $sopir->latestLocation;
                return [
                    'id_sopir' => $sopir->id_sopir,
                    'nama_sopir' => $sopir->nama_sopir,
                    'id_driver' => $sopir->id_driver,
                    'plat_nomor_bus' => $sopir->plat_nomor_bus,
                    'status_kerja' => $sopir->status_kerja,
                    'latitude' => $location ? $location->latitude : null,
                    'longitude' => $location ? $location->longitude : null,
                    'address' => $location ? $location->address : null,
                    'is_moving' => $location ? $location->is_moving : false,
                    'last_update' => $location ? $location->timestamp : null,
                ];
            });

        return response()->json([
            'success' => true,
            'sopir_locations' => $sopirLocations
        ]);
    }

    public function getViolations(Request $request)
    {
        $status = $request->get('status', 'all');
        $limit = $request->get('limit', 20);

        $query = Violation::with(['sopir', 'tracking']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $violations = $query->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'violations' => $violations
        ]);
    }

    public function sendViolationWarning(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'violation_id' => 'required|exists:violations,id_violation',
            'message' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $violation = Violation::findOrFail($request->violation_id);
        
        // Update violation status
        $violation->update([
            'status' => 'dikirim',
            'admin_message' => $request->message,
            'sent_to_whatsapp' => true,
        ]);

        // Log admin activity
        AdminLog::create([
            'admin_id' => Auth::id(),
            'action' => 'send_violation_warning',
            'target_id' => $violation->id_violation,
            'description' => "Mengirim peringatan pelanggaran ke {$violation->sopir->nama_sopir}"
        ]);

        // TODO: Send WhatsApp message
        // $this->sendWhatsAppMessage($violation->sopir->no_wa, $request->message);

        return response()->json([
            'success' => true,
            'message' => 'Peringatan berhasil dikirim',
            'violation' => $violation
        ]);
    }

    public function resolveViolation(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'violation_id' => 'required|exists:violations,id_violation',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $violation = Violation::findOrFail($request->violation_id);
        
        // Update violation status
        $violation->update([
            'status' => 'diperbaiki',
        ]);

        // Log admin activity
        AdminLog::create([
            'admin_id' => Auth::id(),
            'action' => 'resolve_violation',
            'target_id' => $violation->id_violation,
            'description' => "Menyelesaikan pelanggaran {$violation->sopir->nama_sopir}"
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pelanggaran berhasil diselesaikan',
            'violation' => $violation
        ]);
    }

    public function getAdminLogs(Request $request)
    {
        $limit = $request->get('limit', 50);
        
        $logs = AdminLog::with('admin')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'logs' => $logs
        ]);
    }

    public function getSopirDetails($id)
    {
        $sopir = Sopir::with(['user', 'trackings', 'violations', 'driverLocations'])
            ->findOrFail($id);

        $recentLocations = $sopir->driverLocations()
            ->orderBy('timestamp', 'desc')
            ->limit(20)
            ->get();

        $recentViolations = $sopir->violations()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'sopir' => $sopir,
            'recent_locations' => $recentLocations,
            'recent_violations' => $recentViolations
        ]);
    }
}