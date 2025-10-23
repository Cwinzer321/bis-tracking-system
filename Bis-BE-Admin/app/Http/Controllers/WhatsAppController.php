<?php

namespace App\Http\Controllers;

use App\Models\Tracking;
use App\Models\Sopir;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class WhatsAppController extends Controller
{
    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    /**
     * Handle incoming WhatsApp webhook
     */
    public function webhook(Request $request): JsonResponse
    {
        try {
            $data = $request->all();
            
            // Check if message contains location
            if (isset($data['message']['location'])) {
                $this->handleLocationMessage($data);
            }
            
            // Check if message contains text commands
            if (isset($data['message']['text'])) {
                $this->handleTextMessage($data);
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            \Log::error('WhatsApp Webhook Error: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }

    /**
     * Handle location message from WhatsApp
     */
    private function handleLocationMessage($data)
    {
        $location = $data['message']['location'];
        $from = $data['message']['from'];
        
        // Find sopir by phone number
        $sopir = Sopir::where('phone', $from)->first();
        
        if (!$sopir) {
            // Send error message
            $this->whatsappService->sendMessage($from, 
                "❌ Nomor HP tidak terdaftar sebagai sopir. Hubungi admin untuk registrasi."
            );
            return;
        }

        // Save GPS data
        $tracking = Tracking::create([
            'sopir_id' => $sopir->id,
            'bus_id' => $sopir->bus_id ?? 1,
            'latitude' => $location['latitude'],
            'longitude' => $location['longitude'],
            'speed' => 0, // WhatsApp doesn't provide speed
            'heading' => 0,
            'status' => 'beroperasi',
            'timestamp' => now(),
            'keterangan' => 'GPS via WhatsApp'
        ]);

        // Send confirmation
        $this->whatsappService->sendMessage($from, 
            "✅ Lokasi berhasil dikirim!\n" .
            "📍 Koordinat: " . $location['latitude'] . ", " . $location['longitude'] . "\n" .
            "⏰ Waktu: " . now()->format('H:i:s') . "\n" .
            "🚌 Bus: " . ($sopir->bus->no_polisi ?? 'N/A')
        );

        // Broadcast to admin dashboard
        $this->broadcastLocationUpdate($tracking);
    }

    /**
     * Handle text commands
     */
    private function handleTextMessage($data)
    {
        $text = strtolower($data['message']['text']['body']);
        $from = $data['message']['from'];
        
        $sopir = Sopir::where('phone', $from)->first();
        
        if (!$sopir) {
            $this->whatsappService->sendMessage($from, 
                "❌ Nomor HP tidak terdaftar sebagai sopir."
            );
            return;
        }

        switch ($text) {
            case 'status':
                $this->sendStatusMessage($sopir, $from);
                break;
            case 'help':
                $this->sendHelpMessage($from);
                break;
            case 'start':
                $this->sendWelcomeMessage($sopir, $from);
                break;
            default:
                $this->sendHelpMessage($from);
        }
    }

    /**
     * Send status message
     */
    private function sendStatusMessage($sopir, $phone)
    {
        $lastLocation = Tracking::where('sopir_id', $sopir->id)
            ->orderBy('timestamp', 'desc')
            ->first();

        $message = "📊 Status Sopir\n";
        $message .= "👤 Nama: " . $sopir->nama . "\n";
        $message .= "🚌 Bus: " . ($sopir->bus->no_polisi ?? 'Belum ditugaskan') . "\n";
        $message .= "📱 Status: " . ($sopir->status_kerja ?? 'Tidak diketahui') . "\n";
        
        if ($lastLocation) {
            $message .= "📍 Lokasi Terakhir:\n";
            $message .= "   • Koordinat: " . $lastLocation->latitude . ", " . $lastLocation->longitude . "\n";
            $message .= "   • Waktu: " . $lastLocation->timestamp->format('H:i:s') . "\n";
        } else {
            $message .= "📍 Belum ada data lokasi\n";
        }

        $this->whatsappService->sendMessage($phone, $message);
    }

    /**
     * Send help message
     */
    private function sendHelpMessage($phone)
    {
        $message = "🤖 Bot GPS Tracking\n\n";
        $message .= "📋 Perintah yang tersedia:\n";
        $message .= "• Kirim lokasi → Update GPS otomatis\n";
        $message .= "• ketik 'status' → Lihat status sopir\n";
        $message .= "• ketik 'help' → Tampilkan bantuan\n";
        $message .= "• ketik 'start' → Mulai tracking\n\n";
        $message .= "📍 Cara kirim lokasi:\n";
        $message .= "1. Tap tombol 📎 (attachment)\n";
        $message .= "2. Pilih 'Lokasi'\n";
        $message .= "3. Pilih lokasi saat ini\n";
        $message .= "4. Kirim pesan\n\n";
        $message .= "✅ Data akan otomatis terkirim ke admin!";

        $this->whatsappService->sendMessage($phone, $message);
    }

    /**
     * Send welcome message
     */
    private function sendWelcomeMessage($sopir, $phone)
    {
        $message = "🎉 Selamat datang di GPS Tracking!\n\n";
        $message .= "👤 Sopir: " . $sopir->nama . "\n";
        $message .= "🚌 Bus: " . ($sopir->bus->no_polisi ?? 'Belum ditugaskan') . "\n\n";
        $message .= "📱 Cara menggunakan:\n";
        $message .= "1. Kirim lokasi via WhatsApp\n";
        $message .= "2. Data otomatis terkirim ke admin\n";
        $message .= "3. Ketik 'status' untuk cek kondisi\n\n";
        $message .= "✅ Mulai kirim lokasi sekarang!";

        $this->whatsappService->sendMessage($phone, $message);
    }

    /**
     * Broadcast location update to admin dashboard
     */
    private function broadcastLocationUpdate($tracking)
    {
        // This would typically use WebSocket or Server-Sent Events
        // to push real-time updates to admin dashboard
        event(new \App\Events\GpsUpdate([
            'driver_id' => $tracking->sopir->id_pegawai,
            'latitude' => $tracking->latitude,
            'longitude' => $tracking->longitude,
            'speed' => $tracking->speed,
            'heading' => $tracking->heading,
            'timestamp' => $tracking->waktu_mulai,
            'is_moving' => $tracking->speed > 5,
            'zone_name' => 'Normal',
            'is_restricted_zone' => false
        ]));
    }

    /**
     * Send notification to admin about new location
     */
    public function notifyAdmin($tracking)
    {
        $adminPhone = config('whatsapp.admin_phone');
        
        $message = "🚨 Update Lokasi Sopir\n\n";
        $message .= "👤 Sopir: " . $tracking->sopir->nama . "\n";
        $message .= "🚌 Bus: " . ($tracking->sopir->bus->no_polisi ?? 'N/A') . "\n";
        $message .= "📍 Lokasi: " . $tracking->latitude . ", " . $tracking->longitude . "\n";
        $message .= "⏰ Waktu: " . $tracking->timestamp->format('H:i:s') . "\n";
        $message .= "🔗 Lihat di dashboard: " . config('app.url') . "/admin";

        $this->whatsappService->sendMessage($adminPhone, $message);
    }
}