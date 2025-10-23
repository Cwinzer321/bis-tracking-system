<?php

namespace App\Http\Controllers;

use App\Models\Sopir;
use App\Models\Tracking;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class DriverMonitoringController extends Controller
{
    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    /**
     * Get all drivers with their online status
     */
    public function getDriversStatus(): JsonResponse
    {
        try {
            $drivers = Sopir::with(['trackings' => function($query) {
                $query->where('status', 'active')
                      ->orderBy('waktu_mulai', 'desc')
                      ->limit(1);
            }])
            ->select([
                'id_sopir',
                'nama',
                'nomor_telepon',
                'is_online',
                'last_login',
                'status_kerja'
            ])
            ->get()
            ->map(function($driver) {
                $lastTracking = $driver->trackings->first();
                $lastUpdate = $lastTracking ? $lastTracking->waktu_mulai : $driver->last_login;
                
                // Check if driver is considered offline (no activity for 15 minutes)
                $isOffline = false;
                $offlineDuration = null;
                
                if ($lastUpdate) {
                    $lastUpdateTime = Carbon::parse($lastUpdate);
                    $offlineDuration = $lastUpdateTime->diffInMinutes(now());
                    $isOffline = $offlineDuration > 15; // 15 minutes threshold
                } else {
                    $isOffline = true;
                    $offlineDuration = 'Unknown';
                }

                return [
                    'id' => $driver->id_sopir,
                    'name' => $driver->nama,
                    'phone' => $driver->nomor_telepon,
                    'is_online' => $driver->is_online,
                    'is_offline' => $isOffline,
                    'last_update' => $lastUpdate,
                    'offline_duration' => $offlineDuration,
                    'work_status' => $driver->status_kerja,
                    'last_tracking' => $lastTracking ? [
                        'id' => $lastTracking->id_tracking,
                        'route' => $lastTracking->rute,
                        'status' => $lastTracking->status
                    ] : null
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $drivers,
                'message' => 'Driver status fetched successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch driver status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send WhatsApp notification to offline drivers
     */
    public function sendOfflineNotification(Request $request): JsonResponse
    {
        try {
            $driverId = $request->input('driver_id');
            $message = $request->input('message', 'Anda belum melakukan tracking GPS. Silakan login dan mulai tracking untuk melanjutkan perjalanan.');

            $driver = Sopir::findOrFail($driverId);

            if (!$driver->nomor_telepon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver tidak memiliki nomor WhatsApp'
                ], 400);
            }

            // Format phone number for WhatsApp
            $phoneNumber = $this->formatPhoneNumber($driver->nomor_telepon);
            
            // Send WhatsApp message
            $result = $this->whatsappService->sendMessage($phoneNumber, $message);

            if ($result['success']) {
                // Log the notification
                \Log::info("WhatsApp notification sent to driver {$driver->nama} ({$phoneNumber})", [
                    'driver_id' => $driverId,
                    'message' => $message,
                    'timestamp' => now()
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Notifikasi WhatsApp berhasil dikirim',
                    'data' => [
                        'driver_name' => $driver->nama,
                        'phone' => $phoneNumber,
                        'message' => $message
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengirim notifikasi WhatsApp: ' . $result['message']
                ], 500);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send notification: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send bulk notifications to all offline drivers
     */
    public function sendBulkOfflineNotification(Request $request): JsonResponse
    {
        try {
            $message = $request->input('message', 'Anda belum melakukan tracking GPS. Silakan login dan mulai tracking untuk melanjutkan perjalanan.');
            $results = [];
            $successCount = 0;
            $failCount = 0;

            // Get all offline drivers
            $offlineDrivers = Sopir::where('is_online', false)
                ->orWhere('last_login', '<', now()->subMinutes(15))
                ->whereNotNull('nomor_telepon')
                ->get();

            foreach ($offlineDrivers as $driver) {
                try {
                    $phoneNumber = $this->formatPhoneNumber($driver->nomor_telepon);
                    $result = $this->whatsappService->sendMessage($phoneNumber, $message);

                    if ($result['success']) {
                        $successCount++;
                        $results[] = [
                            'driver_name' => $driver->nama,
                            'phone' => $phoneNumber,
                            'status' => 'success'
                        ];
                    } else {
                        $failCount++;
                        $results[] = [
                            'driver_name' => $driver->nama,
                            'phone' => $phoneNumber,
                            'status' => 'failed',
                            'error' => $result['message']
                        ];
                    }
                } catch (\Exception $e) {
                    $failCount++;
                    $results[] = [
                        'driver_name' => $driver->nama,
                        'phone' => $driver->nomor_telepon,
                        'status' => 'failed',
                        'error' => $e->getMessage()
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Bulk notification completed. Success: {$successCount}, Failed: {$failCount}",
                'data' => [
                    'total_drivers' => $offlineDrivers->count(),
                    'success_count' => $successCount,
                    'fail_count' => $failCount,
                    'results' => $results
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send bulk notifications: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get offline drivers for monitoring
     */
    public function getOfflineDrivers(): JsonResponse
    {
        try {
            $offlineDrivers = Sopir::with(['trackings' => function($query) {
                $query->where('status', 'active')
                      ->orderBy('waktu_mulai', 'desc')
                      ->limit(1);
            }])
            ->where(function($query) {
                $query->where('is_online', false)
                      ->orWhere('last_login', '<', now()->subMinutes(15));
            })
            ->whereNotNull('nomor_telepon')
            ->get()
            ->map(function($driver) {
                $lastTracking = $driver->trackings->first();
                $lastUpdate = $lastTracking ? $lastTracking->waktu_mulai : $driver->last_login;
                
                $offlineDuration = null;
                if ($lastUpdate) {
                    $lastUpdateTime = Carbon::parse($lastUpdate);
                    $offlineDuration = $lastUpdateTime->diffInMinutes(now());
                }

                return [
                    'id' => $driver->id_sopir,
                    'name' => $driver->nama,
                    'phone' => $driver->nomor_telepon,
                    'formatted_phone' => $this->formatPhoneNumber($driver->nomor_telepon),
                    'last_update' => $lastUpdate,
                    'offline_duration' => $offlineDuration,
                    'work_status' => $driver->status_kerja,
                    'whatsapp_url' => 'https://wa.me/' . $this->formatPhoneNumber($driver->nomor_telepon)
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $offlineDrivers,
                'count' => $offlineDrivers->count(),
                'message' => 'Offline drivers fetched successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch offline drivers: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Format phone number for WhatsApp
     */
    private function formatPhoneNumber($phoneNumber): string
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Add country code if not present
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        } elseif (substr($phone, 0, 2) !== '62') {
            $phone = '62' . $phone;
        }
        
        return $phone;
    }
}
