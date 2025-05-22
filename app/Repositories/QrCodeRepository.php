<?php

namespace App\Repositories;

use App\Enums\StatusQrCodeEnum;
use App\Models\QrCode;
use App\Traits\DateTrait;
use Carbon\Carbon;

class QrCodeRepository extends BaseRepository
{
    use DateTrait;
    public function __construct(QrCode $model)
    {
        parent::__construct($model);
    }

    /**
     * Summary of checkExistByDate
     * @param mixed $subjectOfferId
     * @param mixed $date
     */
    public function getQrCodeByDate($scheduleId, $date)
    {
        return $this->model::where('schedule_id', $scheduleId)
            ->where('date', $date)
            ->where('status', StatusQrCodeEnum::OPEN->value)
            ->first();
    }

    /**
     * Summary of getQrCodeByCode
     * @param mixed $code
     */
    public function getQrCodeByCode($code)
    {
        $expiredAt = $this->getCurrentDateTime();
        return $this->model::where('code', $code)
            ->where('status', StatusQrCodeEnum::OPEN->value)
            ->where('expired_at', '>=', $expiredAt)
            ->first();
    }
}
