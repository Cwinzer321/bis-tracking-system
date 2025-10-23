<?php

namespace App\Services;

use App\Models\Violation;
use App\Models\Sopir;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private $apiUrl;
    private $apiToken;

    public function __construct()
    {
        $this->apiUrl = config('whatsapp.api_url', 'https://api.whatsapp.com/send');
        $this->apiToken = config('whatsapp.api_token');
    }

    public function sendViolationWarning(Violation $violation)
    {
        $sopir = $violation->sopir;
        $message = $this->formatViolationMessage($violation);

        try {
            $response = $this->sendMessage($sopir->no_wa, $message);
            
            if ($response['success']) {
                $violation->update([
                    'sent_to_whatsapp' => true,
                    'status' => 'dikirim'
                ]);

                Log::info("WhatsApp violation warning sent to {$sopir->nama_sopir} ({$sopir->no_wa})");
                return true;
            }

            Log::error("Failed to send WhatsApp message: " . $response['message']);
            return false;

        } catch (\Exception $e) {
            Log::error("WhatsApp service error: " . $e->getMessage());
            return false;
        }
    }

    public function sendMessage($phoneNumber, $message)
    {
        // Format phone number (remove + and add 62 for Indonesia)
        $phoneNumber = $this->formatPhoneNumber($phoneNumber);

        try {
            // Using WhatsApp Business API or third-party service
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl . '/messages', [
                'to' => $phoneNumber,
                'type' => 'text',
                'text' => [
                    'body' => $message
                ]
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => 'Message sent successfully',
                    'data' => $response->json()
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to send message: ' . $response->body()
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Service error: ' . $e->getMessage()
            ];
        }
    }

    private function formatViolationMessage(Violation $violation)
    {
        $sopir = $violation->sopir;
        $duration = $violation->getFormattedDuration();
        
        $message = "🚨 *PERINGATAN PELANGGARAN* 🚨\n\n";
        $message .= "Halo {$sopir->nama_sopir},\n\n";
        $message .= "Kami mendeteksi bahwa Anda telah berhenti di satu tempat selama *{$duration}*.\n\n";
        $message .= "📋 *Detail Pelanggaran:*\n";
        $message .= "• Nama: {$sopir->nama_sopir}\n";
        $message .= "• ID Driver: {$sopir->id_driver}\n";
        $message .= "• Plat Nomor: {$sopir->plat_nomor_bus}\n";
        $message .= "• Durasi Berhenti: {$duration}\n";
        $message .= "• Waktu: " . now()->format('d/m/Y H:i:s') . "\n\n";
        
        if ($violation->admin_message) {
            $message .= "💬 *Pesan Admin:*\n";
            $message .= "{$violation->admin_message}\n\n";
        }
        
        $message .= "⚠️ *Tindakan yang diperlukan:*\n";
        $message .= "• Segera lanjutkan perjalanan Anda\n";
        $message .= "• Hindari berhenti terlalu lama di satu tempat\n";
        $message .= "• Patuhi aturan lalu lintas\n\n";
        $message .= "Terima kasih atas perhatiannya.\n";
        $message .= "Sistem Monitoring Bus PT";

        return $message;
    }

    private function formatPhoneNumber($phoneNumber)
    {
        // Remove all non-numeric characters
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Remove leading 0 and add 62 for Indonesia
        if (substr($phoneNumber, 0, 1) === '0') {
            $phoneNumber = '62' . substr($phoneNumber, 1);
        }
        
        // Add 62 if it doesn't start with country code
        if (!str_starts_with($phoneNumber, '62')) {
            $phoneNumber = '62' . $phoneNumber;
        }
        
        return $phoneNumber;
    }

    public function sendTestMessage($phoneNumber, $message = null)
    {
        if (!$message) {
            $message = "🧪 *TEST MESSAGE*\n\n";
            $message .= "Ini adalah pesan test dari sistem monitoring bus PT.\n";
            $message .= "Waktu: " . now()->format('d/m/Y H:i:s') . "\n\n";
            $message .= "Jika Anda menerima pesan ini, integrasi WhatsApp berfungsi dengan baik.";
        }

        return $this->sendMessage($phoneNumber, $message);
    }

    public function getDeliveryStatus($messageId)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Content-Type' => 'application/json',
            ])->get($this->apiUrl . '/messages/' . $messageId);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'success' => false,
                'message' => 'Failed to get delivery status'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Service error: ' . $e->getMessage()
            ];
        }
    }
}