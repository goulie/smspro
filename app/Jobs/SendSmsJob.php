<?php

namespace App\Jobs;

use App\Models\ContactMessage;
use App\Services\OrangeServices;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $contactMessage;
    protected $fullMessage;

    public function __construct(ContactMessage $contactMessage, string $fullMessage)
    {
        $this->contactMessage = $contactMessage;
        $this->fullMessage = $fullMessage;
    }

    public function handle()
    {
        try {
            $service = new OrangeServices();
            $service->sendSMS($this->fullMessage, $this->contactMessage->phone_number, $this->contactMessage);

            $this->contactMessage->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Marquer comme échoué
            $this->contactMessage->update([
                'status' => 'failed',
            ]);
            \Log::error("Erreur SMS: " . $e->getMessage());
        }
    }
}
