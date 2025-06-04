<?php

namespace App\Services;

use App\Enums\LesssonPeriodEnum;
use App\Enums\RepeatEnum;
use App\Enums\RoleEnum;
use App\Enums\WeekDayEnum;
use App\Helpers\DateHelper;
use App\Http\Resources\Schedule\ScheduleAvailableResource;
use App\Http\Resources\Schedule\ScheduleDetailResource;
use App\Http\Resources\Student\StudentResource;
use App\Http\Resources\Student\StudentScheduleResource;
use App\Http\Resources\SubjectOffer\ScheduleSubjectOfferResource;
use App\Repositories\QrCodeRepository;
use App\Repositories\RoomRepository;
use App\Repositories\ScheduleRepository;
use App\Traits\DateTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class ScheduleService extends BaseService
{
    use DateTrait;
    protected $repository;
    protected $qrCodeRepository;
    protected $roomRepository;

    public function __construct(
        ScheduleRepository $repository,
        QrCodeRepository $qrCodeRepository,
        RoomRepository $roomRepository
    ) {
        $this->repository = $repository;
        $this->qrCodeRepository = $qrCodeRepository;
        $this->roomRepository = $roomRepository;
    }

    /**
     * Summary of createSchedule
     * @param mixed $data
     * @param mixed $subjectOffer
     * @return ScheduleSubjectOfferResource
     */
    public function createSchedule($data, $subjectOffer)
    {
        if ($data->repeat == RepeatEnum::NONE->value) {
            $this->createASchedule($data, $subjectOffer);
        } else if ($data->repeat == RepeatEnum::DAILY->value) {
            $this->createDailySchedule($data, $subjectOffer);
        } else if ($data->repeat == RepeatEnum::WEEKLY->value) {
            $this->createWeeklySchedule($data, $subjectOffer);
        }
        $data = new ScheduleSubjectOfferResource($subjectOffer);
        return $data;
    }

    /**
     * Summary of checkExistingSchedule
     * @param mixed $data
     * @throws \Symfony\Component\HttpKernel\Exception\BadRequestHttpException
     * @return void
     */
    public function checkExistingSchedule($data, $excludeScheduleId = null)
    {
        $room = $this->roomRepository->find($data->room_id);
        $existingSchedule = $this->repository->checkExistingSchedule($data, $excludeScheduleId);
        if ($existingSchedule) {
            throw new BadRequestHttpException(__('messages.schedule.conflict', [
                'room' => $room->name,
                'date' => Carbon::parse($data->date)->format('Y-m-d'),
                'from_period' => LesssonPeriodEnum::from($data->from_period)->timeRange()[0],
                'to_period' => LesssonPeriodEnum::from($data->to_period)->timeRange()[1],
            ]));
        }
    }

    /**
     * Summary of createASchedule
     * @param mixed $data
     * @param mixed $subjectOffer
     */
    public function createASchedule($data, $subjectOffer)
    {
        $this->checkExistingSchedule($data);
        $startTime = Carbon::createFromFormat('H:i', LesssonPeriodEnum::from($data->from_period)->timeRange()[0]);
        $endTime = Carbon::createFromFormat('H:i', LesssonPeriodEnum::from($data->to_period)->timeRange()[1]);
        $scheduleData = [
            "room_id" => $data->room_id,
            "start_time" => $startTime,
            "end_time" => $endTime,
            "date" => $data->date,
            "subject_offer_id" => $subjectOffer->id,
        ];
        $schedule = $this->create($scheduleData);
        return $schedule;
    }

    /**
     * Summary of createDailySchedule
     * @param mixed $data
     * @param mixed $subjectOffer
     * @throws \Symfony\Component\HttpKernel\Exception\BadRequestHttpException
     * @return array
     */
    public function createDailySchedule($data, $subjectOffer)
    {
        $startDate = $data->start_date ?? $subjectOffer->start_date;
        $endDate = $data->end_date ?? $subjectOffer->end_date;
        $days = $this->getDateExcludeSunday($startDate, $endDate);
        $schedules = [];
        try {
            DB::beginTransaction();
            foreach ($days as $day) {
                $data['date'] = $day;
                $schedules[] = $this->createASchedule($data, $subjectOffer);
            }
            DB::commit();
            return $schedules;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new BadRequestHttpException($e->getMessage());
        }
    }

    /**
     * Summary of createWeeklySchedule
     * @param mixed $data
     * @param mixed $subjectOffer
     * @throws \Symfony\Component\HttpKernel\Exception\BadRequestHttpException
     * @return array
     */
    function createWeeklySchedule($data, $subjectOffer)
    {
        $startDate = !isset($data->start_date) || $data->start_date < $subjectOffer->start_date ? $subjectOffer->start_date : $data->start_date;
        $endDate =  !isset($data->end_date) || $data->end_date > $subjectOffer->end_date ? $subjectOffer->end_date : $data->end_date;
        $weekday = WeekDayEnum::from($data->weekday)->value;
        $days = $this->getSpecificWeekdaysBetween($startDate, $endDate, $weekday);
        $schedules = [];
        try {
            DB::beginTransaction();
            foreach ($days as $day) {
                $data['date'] = $day;
                $schedules[] = $this->createASchedule($data, $subjectOffer);
            }
            DB::commit();
            return $schedules;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new BadRequestHttpException($e->getMessage());
        }
    }

    /**
     * Summary of update
     * @param mixed $data
     * @param mixed $schedule
     * @return ScheduleSubjectOfferResource
     */
    public function update($data, $schedule)
    {
        $this->checkExistingSchedule($data, $schedule->id);
        $startTime = Carbon::createFromFormat('H:i', LesssonPeriodEnum::from($data->from_period)->timeRange()[0]);
        $endTime = Carbon::createFromFormat('H:i', LesssonPeriodEnum::from($data->to_period)->timeRange()[1]);
        $scheduleData = [
            "room_id" => $data->room_id,
            "start_time" => $startTime,
            "end_time" => $endTime,
            "date" => $data->date,
        ];
        $this->repository->update($scheduleData, $schedule->id);
        $data = new ScheduleSubjectOfferResource($schedule->subjectOffer);
        return $data;
    }

    /**
     * Summary of getScheduleOfMe
     * @param mixed $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getScheduleOfMe($request)
    {
        $user = $request->user();
        $fromDate = $request->from_date();
        $toDate = $request->to_date();
        $role = $user->role;
        $schedules = [];
        switch ($role) {
            case RoleEnum::TEACHER:
                $schedules = $this->repository->getScheduleOfTeacher($user->teacher->id, $fromDate, $toDate);
                break;
            case RoleEnum::STUDENT:
                $schedules = $this->repository->getScheduleOfStudent($user->student->id, $fromDate, $toDate);
                break;
            default:
                $schedules;
        }
        $data = ScheduleDetailResource::collection($schedules);
        return $data;
    }

    /**
     * Summary of createQrCode
     * @param mixed $subjectOffer
     * @return string
     */
    public function createQrCode($schedule)
    {
        $now = $this->getCurrentDate();
        $expiredAt = Carbon::now()->addSeconds((int)config('app.qr_code.expire'))->format('Y-m-d H:i:s');
        $code = Crypt::encrypt($schedule->id);
        $qrCode = [
            'schedule_id' => $schedule->id,
            'date' => $now,
            'code' => $code,
            'expired_at' => $expiredAt
        ];
        $oldQrCode = $this->qrCodeRepository->getQrCodeByDate($schedule->id, $now);
        if ($oldQrCode) {
            $this->qrCodeRepository->update($qrCode, $oldQrCode->id);
        } else {
            $this->qrCodeRepository->create($qrCode);
        }
        $data = $code;
        return $data;
    }

    /**
     * Summary of checkAvailable
     * @param mixed $request
     * @return array
     */
    public function checkAvailable($request)
    {
        $this->checkExistingSchedule($request);
        $data = [];
        return $data;
    }

    /**
     * Summary of getPeriodsAvailable
     * @param mixed $request
     * @return array
     */
    public function getPeriodsAvailable($request)
    {
        $occupiedPeriods = [];
        $schedules = $this->repository->getPeriodAvailable($request->room_id, $request->date)->toArray();
        foreach ($schedules as $schedule) {
            $occupiedPeriods[] = DateHelper::getPeriodsFromTimeRange($schedule['start_time'], $schedule['end_time']);
        }
        $allPeriods = array_map(fn($period) => $period->value, LesssonPeriodEnum::cases());
        $mergedOccupiedPeriods = !empty($occupiedPeriods)
            ? array_merge(...$occupiedPeriods)
            : [];

        $data = array_values(array_diff($allPeriods, $mergedOccupiedPeriods));
        return $data;
    }

    /**
     * Summary of getTeachingToday
     * @param mixed $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getTeachingToday($request)
    {
        $user = $request->user();
        $teacherId = $user->teacher?->id;
        $schedules = $this->repository->getTeachingToday($teacherId);
        $data = ScheduleAvailableResource::collection($schedules);
        return $data;
    }

    /**
     * Summary of getStudents
     * @param mixed $schedule
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getStudents($schedule)
    {
        $students = $schedule->subjectOffer->classes?->students;
        $students->each(function ($student) use ($schedule) {
            $student->has_attended = $student->hasAttendedSchedule($schedule);
        });
        $data = StudentScheduleResource::collection($students);
        return $data;
    }
}
