<?php

namespace App\Jobs;

use App\Events\RefreshQrCode;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DispatchEventWhenQrCodeExpiry implements ShouldQueue
{
    use Queueable;
    protected $scheduleId;

    /**
     * Create a new job instance.
     */
    public function __construct($scheduleId)
    {
        $this->scheduleId = $scheduleId;;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        event(new RefreshQrCode($this->scheduleId));
    }
}
