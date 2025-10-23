<?php

namespace App\Services;

use App\Models\ChatBotSession;
use App\Models\Bus;
use App\Models\Sopir;
use App\Models\Tracking;
use App\Models\Violation;
use App\Models\StopReason;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;

class ChatBotService
{
    private $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    /**
     * Process incoming message
     */
    public function processMessage($phoneNumber, $message)
    {
        try {
            $session = $this->getOrCreateSession($phoneNumber);
            $message = trim($message);
            $command = strtoupper($message);

            $session->update(['last_activity' => now()]);

            switch ($command) {
                case 'MENU':
                case 'HELP':
                    return $this->showMainMenu($session);
                case 'STATUS':
                    return $this->showBusStatus($session);
                case 'TRACK':
                    return $this->showTrackMenu($session);
                case 'PELANGGARAN':
                    return $this->showViolations($session);
                case 'ALASAN':
                    return $this->showStopReasons($session);
                default:
                    return $this->showMainMenu($session);
            }
        } catch (\Exception $e) {
            Log::error('ChatBot Error: ' . $e->getMessage());
            return $this->sendErrorMessage($phoneNumber);
        }
    }

    private function getOrCreateSession($phoneNumber)
    {
        $session = ChatBotSession::where('phone_number', $phoneNumber)
            ->where('is_active', true)
            ->first();

        if (!$session || $session->isExpired()) {
            $session = ChatBotSession::create([
                'phone_number' => $phoneNumber,
                'session_id' => uniqid('chatbot_'),
                'current_state' => 'menu_utama',
                'context' => [],
                'last_activity' => now(),
                'is_active' => true
            ]);
        }

        return $session;
    }

    private function showMainMenu($session)
    {
        $message = "🚌 *SELAMAT DATANG DI BIS CHATBOT*\n\n";
        $message .= "Silakan pilih menu:\n\n";
        $message .= "1️⃣ *STATUS* - Cek status bus\n";
        $message .= "2️⃣ *TRACK* - Lacak posisi bus\n";
        $message .= "3️⃣ *PELANGGARAN* - Lihat pelanggaran\n";
        $message .= "4️⃣ *ALASAN* - Daftar alasan berhenti\n\n";
        $message .= "Ketik *MENU* untuk kembali ke menu utama.";

        $this->sendMessage($session->phone_number, $message);
        return $message;
    }

    private function showBusStatus($session)
    {
        $activeBuses = Bus::with(['trackings' => function($query) {
            $query->where('timestamp', '>=', now()->subMinutes(5))
                  ->orderBy('timestamp', 'desc');
        }])->get();

        $message = "🚌 *STATUS BUS SAAT INI*\n\n";
        $message .= "Total Bus: " . $activeBuses->count() . "\n";
        $message .= "Bus Aktif: " . $activeBuses->where('status', 'aktif')->count() . "\n\n";

        foreach ($activeBuses as $bus) {
            $latestTracking = $bus->trackings->first();
            if ($latestTracking) {
                $status = $latestTracking->status_label;
                $message .= "• *{$bus->nomor_bus}* - {$status}\n";
            }
        }

        $message .= "\nKetik *MENU* untuk kembali ke menu utama.";
        $this->sendMessage($session->phone_number, $message);
        return $message;
    }

    private function showTrackMenu($session)
    {
        $message = "📍 *LACAK POSISI BUS*\n\n";
        $message .= "Silakan pilih bus yang ingin dilacak:\n\n";

        $buses = Bus::aktif()->get();
        foreach ($buses as $index => $bus) {
            $message .= ($index + 1) . "️⃣ *{$bus->nomor_bus}* - {$bus->plat_nomor}\n";
        }

        $message .= "\nKetik nomor bus (1, 2, 3, dst) untuk melacak posisi.";
        $this->sendMessage($session->phone_number, $message);
        return $message;
    }

    private function showViolations($session)
    {
        $violations = Violation::with(['bus', 'sopir'])
            ->where('waktu_kejadian', '>=', now()->subDays(7))
            ->orderBy('waktu_kejadian', 'desc')
            ->limit(5)
            ->get();

        $message = "🚨 *PELANGGARAN TERBARU*\n\n";

        if ($violations->count() === 0) {
            $message .= "✅ Tidak ada pelanggaran dalam 7 hari terakhir.\n";
        } else {
            foreach ($violations as $violation) {
                $message .= "• *{$violation->jenis_pelanggaran}*\n";
                $message .= "  Bus: {$violation->bus->nomor_bus}\n";
                $message .= "  Waktu: " . $violation->waktu_kejadian->format('d/m/Y H:i') . "\n\n";
            }
        }

        $message .= "Ketik *MENU* untuk kembali ke menu utama.";
        $this->sendMessage($session->phone_number, $message);
        return $message;
    }

    private function showStopReasons($session)
    {
        $reasons = StopReason::aktif()
            ->orderBy('kategori')
            ->orderBy('nama_alasan')
            ->get()
            ->groupBy('kategori');

        $message = "📋 *DAFTAR ALASAN BERHENTI LAMA*\n\n";

        foreach ($reasons as $kategori => $items) {
            $message .= "🔹 *" . strtoupper($kategori) . "*\n";
            foreach ($items as $reason) {
                $message .= "• {$reason->nama_alasan}\n";
            }
            $message .= "\n";
        }

        $message .= "Ketik *MENU* untuk kembali ke menu utama.";
        $this->sendMessage($session->phone_number, $message);
        return $message;
    }

    private function sendErrorMessage($phoneNumber)
    {
        $message = "❌ *TERJADI KESALAHAN*\n\n";
        $message .= "Maaf, terjadi kesalahan dalam sistem.\n";
        $message .= "Silakan coba lagi nanti.\n\n";
        $message .= "Ketik *MENU* untuk kembali ke menu utama.";

        $this->sendMessage($phoneNumber, $message);
        return $message;
    }

    private function sendMessage($phoneNumber, $message)
    {
        try {
            $this->whatsappService->sendMessageToDriver(
                Sopir::where('no_hp', $phoneNumber)->first()?->id ?? 0,
                $message
            );
        } catch (\Exception $e) {
            Log::error('ChatBot Send Message Error: ' . $e->getMessage());
        }
    }
}