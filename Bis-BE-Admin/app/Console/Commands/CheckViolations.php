<?php

namespace App\Console\Commands;

use App\Services\ViolationDetectionService;
use App\Services\WhatsAppService;
use App\Models\Violation;
use Illuminate\Console\Command;

class CheckViolations extends Command
{
    protected $signature = 'violations:check';
    protected $description = 'Check for violations and send WhatsApp warnings';

    private $violationService;
    private $whatsappService;

    public function __construct(ViolationDetectionService $violationService, WhatsAppService $whatsappService)
    {
        parent::__construct();
        $this->violationService = $violationService;
        $this->whatsappService = $whatsappService;
    }

    public function handle()
    {
        $this->info('Checking for violations...');

        // Check for new violations
        $this->violationService->checkViolations();

        // Send WhatsApp warnings for pending violations
        $pendingViolations = Violation::where('status', 'pending')
            ->where('sent_to_whatsapp', false)
            ->get();

        $sentCount = 0;
        foreach ($pendingViolations as $violation) {
            if ($this->whatsappService->sendViolationWarning($violation)) {
                $sentCount++;
                $this->info("Warning sent to {$violation->sopir->nama_sopir}");
            } else {
                $this->error("Failed to send warning to {$violation->sopir->nama_sopir}");
            }
        }

        $this->info("Violation check completed. Sent {$sentCount} warnings.");
    }
}
