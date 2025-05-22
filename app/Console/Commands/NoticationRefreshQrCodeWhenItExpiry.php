<?php

namespace App\Console\Commands;

use App\Enums\StatusQrCodeEnum;
use App\Jobs\DispatchEventWhenQrCodeExpiry;
use App\Models\QrCode;
use App\Traits\DateTrait;
use Illuminate\Console\Command;

class NoticationRefreshQrCodeWhenItExpiry extends Command
{
    use DateTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notication-refresh-qr-code-when-it-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notication refresh qr code when it expiry';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $qrCodesEnable = QrCode::where('status', StatusQrCodeEnum::OPEN->value)
            ->where('expired_at', '<=', $this->getCurrentDateTime())
            ->where('date', $this->getCurrentDate())
            ->whereHas('schedule', function ($query) {
                $query->where('start_time', '<=', $this->getCurrentTime())
                    ->where('end_time', '>=', $this->getCurrentTime());
            })
            ->get();
        if ($qrCodesEnable->isNotEmpty()) {
            foreach ($qrCodesEnable as $qrCode) {
                DispatchEventWhenQrCodeExpiry::dispatch($qrCode->schedule->id);
            }
        }
    }
}
