<?php

namespace App\Http\Controllers;

use App\Models\Sopir;
use App\Models\Tracking;
use App\Models\DriverLocation;
use App\Models\Violation;
use App\Models\AdminLog;
use App\Models\Bus;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        // Prepare statistics data (will be used for both API and view)
        // Total sopir - hitung dari user yang punya role sopir/supir (lebih akurat karena register langsung buat user)
        $totalSopirFromTable = Sopir::count();
        $totalSopirFromUser = \App\Models\User::whereIn('role', ['sopir', 'supir'])->count();
        $totalSopir = max($totalSopirFromTable, $totalSopirFromUser);
        
        // Online sopir - hanya sopir yang sudah mengaktifkan GPS (gps_active = true)
        $onlineSopir = Sopir::where('gps_active', true)
            ->whereIn('status_kerja', ['online', 'jalan', 'berhenti'])
            ->count();
        
        // Bus berjalan - sopir yang status_kerja = 'jalan'
        $movingBus = Sopir::where('status_kerja', 'jalan')->count();
        
        // Pelanggaran berhenti sembarangan - violations dengan status pending
        $pendingViolations = Violation::where('status', 'pending')->count();

        // Recent violations untuk ditampilkan
        $recentViolations = Violation::with(['sopir'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Active sopir untuk status real-time
        $activeSopir = Sopir::with(['user', 'driverLocations' => function($query) {
                $query->latest('timestamp')->limit(1);
            }])
            ->where(function($query) {
                $query->where('status_kerja', 'online')
                      ->orWhere('status_kerja', 'jalan');
            })
            ->where('gps_active', true)
            ->orderBy('last_active_at', 'desc')
            ->get();

        // Check if request wants JSON (API call) - check multiple conditions
        $wantsJson = $request->wantsJson() 
            || $request->expectsJson() 
            || $request->is('api/*') 
            || $request->ajax() 
            || $request->header('Accept') === 'application/json'
            || $request->header('X-Requested-With') === 'XMLHttpRequest';
            
        if ($wantsJson) {
            return response()->json([
                'success' => true,
                'statistics' => [
                    'total_sopir' => (int)$totalSopir,
                    'online_sopir' => (int)$onlineSopir,
                    'moving_bus' => (int)$movingBus,
                    'pending_violations' => (int)$pendingViolations,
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
        $sopirLocations = Sopir::with(['user', 'driverLocations' => function($query) {
                $query->latest('timestamp')->limit(1);
            }])
            ->where(function($query) {
                $query->where('status_kerja', 'online')
                      ->orWhere('status_kerja', 'jalan')
                      ->orWhere('status_kerja', 'berhenti');
            })
            ->where('gps_active', true)
            ->orderBy('last_active_at', 'desc')
            ->get()
            ->map(function ($sopir) {
                // Get latest location from eager loaded relationship
                $location = $sopir->driverLocations->first();
                
                // Ensure coordinates are properly cast to float
                $latitude = $location ? (float)$location->latitude : null;
                $longitude = $location ? (float)$location->longitude : null;
                
                return [
                    'id_sopir' => $sopir->id_sopir,
                    'nama_sopir' => $sopir->nama_sopir,
                    'id_driver' => $sopir->id_driver,
                    'plat_nomor_bus' => $sopir->plat_nomor_bus,
                    'status_kerja' => $sopir->status_kerja,
                    'gps_active' => $sopir->gps_active,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'address' => $location ? $location->address : null,
                    'is_moving' => $location ? $location->is_moving : false,
                    'last_update' => $location ? $location->timestamp : $sopir->last_active_at,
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

        $query = Violation::with(['sopir']);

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

    public function getViolationDetail($id)
    {
        $violation = Violation::with(['sopir'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'violation' => $violation
        ]);
    }

    public function updateViolationStatus(Request $request, $id)
    {
        $validator = \Validator::make($request->all(), [
            'status' => 'required|in:pending,dikirim,diperbaiki,resolved',
            'message' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $violation = Violation::findOrFail($id);
        
        $updateData = [
            'status' => $request->status,
        ];

        if ($request->has('message') && $request->message) {
            $updateData['admin_message'] = $request->message;
            $updateData['sent_to_whatsapp'] = true;
        }

        $violation->update($updateData);

        // Log admin activity
        AdminLog::create([
            'admin_id' => Auth::id(),
            'action' => 'update_violation_status',
            'target_id' => $violation->id_violation,
            'description' => "Mengupdate status pelanggaran menjadi: {$request->status}"
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status pelanggaran berhasil diupdate',
            'violation' => $violation
        ]);
    }

    public function deleteViolation($id)
    {
        $violation = Violation::findOrFail($id);
        
        // Log admin activity
        AdminLog::create([
            'admin_id' => Auth::id(),
            'action' => 'delete_violation',
            'target_id' => $violation->id_violation,
            'description' => "Menghapus pelanggaran"
        ]);

        $violation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pelanggaran berhasil dihapus'
        ]);
    }

    public function sendWhatsAppMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sopir_id' => 'required|exists:sopir,id_sopir',
            'message' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $sopir = Sopir::findOrFail($request->sopir_id);
            
            if (!$sopir->no_wa) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor WhatsApp sopir tidak tersedia'
                ], 400);
            }

            $whatsappService = new WhatsAppService();
            $result = $whatsappService->sendMessage($sopir->no_wa, $request->message);

            if ($result['success']) {
                // Log admin activity
                AdminLog::create([
                    'admin_id' => Auth::id(),
                    'action' => 'send_whatsapp_message',
                    'target_id' => $sopir->id_sopir,
                    'description' => "Mengirim pesan WhatsApp ke {$sopir->nama_sopir} ({$sopir->no_wa})"
                ]);

                // If WhatsApp URL is returned, include it in response
                if (isset($result['whatsapp_url'])) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Link WhatsApp telah dibuat. Klik untuk membuka WhatsApp.',
                        'whatsapp_url' => $result['whatsapp_url'],
                        'phone_number' => $result['phone_number']
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Pesan WhatsApp berhasil dikirim ke ' . $sopir->nama_sopir
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengirim pesan: ' . $result['message']
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getSopirList()
    {
        $sopirList = Sopir::select('id_sopir', 'nama_sopir', 'id_driver', 'plat_nomor_bus', 'no_wa', 'status_kerja', 'gps_active')
            ->orderBy('nama_sopir')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $sopirList
        ]);
    }
}