<?php

namespace App\Services;

use App\Events\GpsUpdate;
use App\Events\ViolationAlert;
use App\Events\DriverWarning;
use App\Events\SystemStatus;
use App\Services\WhatsAppService;
use App\Services\ChatBotService;
use Illuminate\Support\Facades\Log;

class BroadcastingService
{
    protected $whatsAppService;
    protected $chatBotService;

    public function __construct(WhatsAppService $whatsAppService, ChatBotService $chatBotService)
    {
        $this->whatsAppService = $whatsAppService;
        $this->chatBotService = $chatBotService;
    }

    /**
     * Broadcast GPS update to admin clients.
     */
    public function broadcastGpsUpdate(array $location)
    {
        try {
            broadcast(new GpsUpdate($location));
            Log::info('GPS update broadcasted', ['driver_id' => $location['driver_id']]);
        } catch (\Exception $e) {
            Log::error('Failed to broadcast GPS update', [
                'driver_id' => $location['driver_id'],
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Broadcast violation alert to admin clients.
     */
    public function broadcastViolationAlert(array $violation)
    {
        try {
            broadcast(new ViolationAlert($violation));

            // Send WhatsApp notification for violations
            $this->sendWhatsAppViolationAlert($violation);

            Log::info('Violation alert broadcasted', ['violation_id' => $violation['id']]);
        } catch (\Exception $e) {
            Log::error('Failed to broadcast violation alert', [
                'violation_id' => $violation['id'],
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Send warning to specific driver.
     */
    public function sendDriverWarning(string $driverId, array $warning)
    {
        try {
            broadcast(new DriverWarning($driverId, $warning));
            Log::info('Driver warning sent', ['driver_id' => $driverId]);
        } catch (\Exception $e) {
            Log::error('Failed to send driver warning', [
                'driver_id' => $driverId,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Broadcast system status to all clients.
     */
    public function broadcastSystemStatus(array $status)
    {
        try {
            broadcast(new SystemStatus($status));
            Log::info('System status broadcasted', ['status' => $status['status']]);
        } catch (\Exception $e) {
            Log::error('Failed to broadcast system status', [
                'status' => $status['status'],
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Send WhatsApp violation alert.
     */
    private function sendWhatsAppViolationAlert(array $violation)
    {
        try {
            // List of admin phone numbers to notify
            $adminNumbers = config('whatsapp.admin_numbers', [
                '+6281234567890',
                '+6281234567891',
            ]);

            foreach ($adminNumbers as $phoneNumber) {
                // Try using chatbot service first, fallback to direct WhatsApp service
                $chatbotResult = $this->chatBotService->sendViolationAlert($phoneNumber, $violation);
                if (!$chatbotResult) {
                    $this->whatsAppService->sendViolationAlert($phoneNumber, $violation);
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp violation alert', [
                'violation_id' => $violation['id'],
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Send WhatsApp message.
     */
    public function sendWhatsAppMessage(string $phoneNumber, string $message)
    {
        return $this->whatsAppService->sendMessage($phoneNumber, $message);
    }

    /**
     * Send WhatsApp location update.
     */
    public function sendWhatsAppLocationUpdate(string $phoneNumber, array $location)
    {
        return $this->whatsAppService->sendLocationUpdate($phoneNumber, $location);
    }

    /**
     * Get WhatsApp status.
     */
    public function getWhatsAppStatus()
    {
        return $this->whatsAppService->getStatus();
    }

    /**
     * Broadcast vehicle statuses to admin clients.
     */
    public function broadcastVehicleStatuses(array $statuses)
    {
        try {
            broadcast(new \App\Events\VehicleStatuses($statuses));
            Log::info('Vehicle statuses broadcasted', ['count' => count($statuses)]);
        } catch (\Exception $e) {
            Log::error('Failed to broadcast vehicle statuses', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Broadcast violations to admin clients.
     */
    public function broadcastViolations(array $violations)
    {
        try {
            broadcast(new \App\Events\Violations($violations));
            Log::info('Violations broadcasted', ['count' => count($violations)]);
        } catch (\Exception $e) {
            Log::error('Failed to broadcast violations', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
