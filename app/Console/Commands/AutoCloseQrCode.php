<?php

namespace App\Console\Commands;

use App\Enums\StatusQrCodeEnum;
use App\Jobs\CloseExpiredQrCodesJob;
use App\Models\QrCode;
use App\Traits\DateTrait;
use Illuminate\Console\Command;

class AutoCloseQrCode extends Command
{
    use DateTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:auto-close-qr-code';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto close qr code when timeout of schedule';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $qrCodesEnable = QrCode::where('status', StatusQrCodeEnum::OPEN->value)
            ->where('date', $this->getCurrentDate())
            ->whereHas('schedule', function ($query) {
                $query->where('end_time', '<', $this->getCurrentTime());
            })
            ->get();
        if ($qrCodesEnable->isNotEmpty()) {
            foreach ($qrCodesEnable as $qrCode) {
                CloseExpiredQrCodesJob::dispatch($qrCode->id);
            }
        }
    }
}
