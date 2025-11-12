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
    private $phoneNumberId;

    public function __construct()
    {
        $this->apiUrl = config('whatsapp.api_url', 'https://graph.facebook.com/v17.0');
        $this->apiToken = config('whatsapp.api_token');
        $this->phoneNumberId = config('whatsapp.phone_number_id');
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
        $formattedNumber = $this->formatPhoneNumber($phoneNumber);
        
        if (!$formattedNumber) {
            return [
                'success' => false,
                'message' => 'Nomor WhatsApp tidak valid'
            ];
        }

        Log::info('WhatsApp sendMessage called', [
            'original_number' => $phoneNumber,
            'formatted_number' => $formattedNumber,
            'message_length' => strlen($message)
        ]);

        try {
            // Check if WhatsApp Business API is properly configured
            if ($this->apiToken && $this->phoneNumberId && $this->apiUrl) {
                // Detect API provider based on URL
                $isMetaApi = str_contains($this->apiUrl, 'graph.facebook.com') || str_contains($this->apiUrl, 'facebook.com');
                $isWati = str_contains($this->apiUrl, 'wati.io');
                $isChatAPI = str_contains($this->apiUrl, 'chatapi.com');
                $isWhapi = str_contains($this->apiUrl, 'whapi');
                
                // Try using WhatsApp Business API (Graph API) - Meta/Facebook
                if ($isMetaApi) {
                    try {
                        $endpoint = "{$this->apiUrl}/{$this->phoneNumberId}/messages";
                        
                        $payload = [
                            'messaging_product' => 'whatsapp',
                            'to' => $formattedNumber,
                            'type' => 'text',
                            'text' => [
                                'body' => $message
                            ]
                        ];

                        Log::info('Sending WhatsApp message via Meta API', [
                            'endpoint' => $endpoint,
                            'phone' => $formattedNumber
                        ]);

                        $response = Http::withHeaders([
                            'Authorization' => 'Bearer ' . $this->apiToken,
                            'Content-Type' => 'application/json',
                        ])->post($endpoint, $payload);

                        $responseData = $response->json();
                        
                        if ($response->successful()) {
                            Log::info('WhatsApp Meta API message sent successfully', [
                                'phone' => $formattedNumber,
                                'message_id' => $responseData['messages'][0]['id'] ?? null
                            ]);
                            return [
                                'success' => true,
                                'message' => 'Pesan berhasil dikirim ke sopir',
                                'message_id' => $responseData['messages'][0]['id'] ?? null,
                                'data' => $responseData
                            ];
                        } else {
                            $errorMessage = $responseData['error']['message'] ?? $response->body();
                            Log::error('WhatsApp Meta API failed', [
                                'status' => $response->status(),
                                'error' => $errorMessage
                            ]);
                            // Continue to fallback
                        }
                    } catch (\Exception $e) {
                        Log::error('WhatsApp Meta API exception', [
                            'error' => $e->getMessage()
                        ]);
                        // Continue to fallback
                    }
                }
                // Try using Wati.io API
                elseif ($isWati) {
                    try {
                        $endpoint = "{$this->apiUrl}/sendTemplateMessage";
                        
                        $payload = [
                            'phone' => $formattedNumber,
                            'messageText' => $message
                        ];

                        $response = Http::withHeaders([
                            'Authorization' => 'Bearer ' . $this->apiToken,
                            'Content-Type' => 'application/json',
                        ])->post($endpoint, $payload);

                        if ($response->successful()) {
                            return [
                                'success' => true,
                                'message' => 'Pesan berhasil dikirim ke sopir',
                                'data' => $response->json()
                            ];
                        }
                    } catch (\Exception $e) {
                        Log::error('WhatsApp Wati API exception', ['error' => $e->getMessage()]);
                    }
                }
                // Try using ChatAPI
                elseif ($isChatAPI) {
                    try {
                        $endpoint = "{$this->apiUrl}/sendMessage";
                        
                        $payload = [
                            'phone' => $formattedNumber,
                            'body' => $message
                        ];

                        $response = Http::withHeaders([
                            'X-Instance-Id' => $this->phoneNumberId,
                            'X-Token' => $this->apiToken,
                            'Content-Type' => 'application/json',
                        ])->post($endpoint, $payload);

                        if ($response->successful()) {
                            return [
                                'success' => true,
                                'message' => 'Pesan berhasil dikirim ke sopir',
                                'data' => $response->json()
                            ];
                        }
                    } catch (\Exception $e) {
                        Log::error('WhatsApp ChatAPI exception', ['error' => $e->getMessage()]);
                    }
                }
                // Try using Whapi
                elseif ($isWhapi) {
                    try {
                        $endpoint = "{$this->apiUrl}/messages";
                        
                        $payload = [
                            'to' => $formattedNumber,
                            'body' => $message
                        ];

                        $response = Http::withHeaders([
                            'Authorization' => 'Bearer ' . $this->apiToken,
                            'Content-Type' => 'application/json',
                        ])->post($endpoint, $payload);

                        if ($response->successful()) {
                            return [
                                'success' => true,
                                'message' => 'Pesan berhasil dikirim ke sopir',
                                'data' => $response->json()
                            ];
                        }
                    } catch (\Exception $e) {
                        Log::error('WhatsApp Whapi exception', ['error' => $e->getMessage()]);
                    }
                }
            } else {
                Log::info('WhatsApp API not configured, using Web link', [
                    'has_token' => !empty($this->apiToken),
                    'has_phone_id' => !empty($this->phoneNumberId),
                    'api_url' => $this->apiUrl
                ]);
            }

            // Fallback: Return WhatsApp Web link for manual sending
            // This is more reliable and doesn't require API setup
            $encodedMessage = urlencode($message);
            $whatsappUrl = "https://wa.me/{$formattedNumber}?text={$encodedMessage}";
            
            Log::info('WhatsApp link generated', [
                'url' => $whatsappUrl,
                'phone' => $formattedNumber
            ]);
            
            return [
                'success' => true,
                'message' => 'Link WhatsApp telah dibuat',
                'whatsapp_url' => $whatsappUrl,
                'phone_number' => $formattedNumber,
                'original_number' => $phoneNumber,
                'note' => 'Klik tombol untuk membuka WhatsApp dengan pesan terisi'
            ];

        } catch (\Exception $e) {
            Log::error('WhatsApp service error', [
                'error' => $e->getMessage(),
                'phone' => $phoneNumber
            ]);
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
        if (empty($phoneNumber)) {
            return null;
        }

        // Remove all non-numeric characters (keep only digits)
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        if (empty($phoneNumber)) {
            return null;
        }
        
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