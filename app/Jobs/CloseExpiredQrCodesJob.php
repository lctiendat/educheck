<?php

namespace App\Jobs;

use App\Enums\StatusQrCodeEnum;
use App\Models\QrCode;
use App\Services\QrCodeService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CloseExpiredQrCodesJob implements ShouldQueue
{
    use Queueable;
    protected $qrCodeId;

    /**
     * Create a new job instance.
     */
    public function __construct($qrCodeId)
    {
        $this->qrCodeId = $qrCodeId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $qrCode = QrCode::find($this->qrCodeId);
        if ($qrCode) {
            $qrCode->update([
                'status' => StatusQrCodeEnum::CLOSE->value,
            ]);
        }
    }
}
