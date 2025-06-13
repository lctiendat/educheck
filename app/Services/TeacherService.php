<?php

namespace App\Services;

use App\Helpers\DateHelper;
use App\Http\Resources\Score\ScoreResource;
use App\Http\Resources\Teacher\TeacherResource;
use App\Repositories\AttendanceRepository;
use App\Repositories\ScoreRepository;
use App\Repositories\SubjectOfferRepository;
use App\Repositories\TeacherRepository;
use App\Repositories\UserRepository;
use App\Traits\DateTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class TeacherService extends BaseService
{
    use DateTrait;
    protected $repository;
    protected $userRepository;
    protected $subjectOfferRepository;
    protected $attendanceRepository;
    protected $scoreRepository;

    public function __construct(
        TeacherRepository $repository,
        UserRepository $userRepository,
        SubjectOfferRepository $subjectOfferRepository,
        AttendanceRepository $attendanceRepository,
        ScoreRepository $scoreRepository
    ) {
        $this->repository = $repository;
        $this->userRepository = $userRepository;
        $this->subjectOfferRepository = $subjectOfferRepository;
        $this->attendanceRepository = $attendanceRepository;
        $this->scoreRepository = $scoreRepository;
    }

    /**
     * Summary of create
     * @param mixed $data
     * @return TeacherResource
     */
    public function create($data)
    {
        try {
            DB::beginTransaction();
            $user = $this->userRepository->create($data);
            $data['user_id'] = $user->id;
            $teacher = $this->repository->create($data);
            DB::commit();
            $data = new TeacherResource($teacher);
            return $data;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    /**
     * Summary of update
     * @param mixed $data
     * @param mixed $teacher
     * @return TeacherResource
     */
    public function update($data, $teacher)
    {
        try {
            DB::beginTransaction();
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }
            $this->userRepository->update($data, $teacher->user->id);
            $teacher = $this->repository->update($data, $teacher->id);
            DB::commit();

            $data = new TeacherResource($teacher);
            return $data;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    /**
     * Summary of attendanceStudent
     * @param mixed $schedule
     * @param mixed $student
     * @throws \Symfony\Component\HttpKernel\Exception\BadRequestHttpException
     * @return array
     */
    public function attendanceStudent($schedule, $student)
    {
        try {
            DB::beginTransaction();
            $startTime = $schedule->start_time;
            $endTime = $schedule->end_time;
            $scheduleId = $schedule->id;
            $availableTime = DateHelper::checkAvailableTimeRanger($startTime, $endTime);
            // if (!$availableTime) {
            //     throw new BadRequestHttpException(TIME_NOT_AVAILABLE_MESSAGE);
            // }
            $studentExist = $this->subjectOfferRepository->checkStudentOfScheduleSubjectOffer($student->id, $scheduleId);
            if (!$studentExist) {
                throw new BadRequestHttpException(STUDENT_NOT_IN_CLASS_MESSAGE);
            }
            $checkAlreadyAttendance = $this->attendanceRepository->checkAlreadyAttendanceByDate($student->id, $scheduleId);
            if ($checkAlreadyAttendance) {
                throw new BadRequestHttpException(ALREADY_ATTENDANCE_MESSAGE);
            }
            $this->attendanceRepository->create([
                'student_id' => $student->id,
                'schedule_id' => $scheduleId,
                'check_in_at' => $this->getCurrentDateTime(),
            ]);
            $this->scoreRepository->firstOrCreate([
                'student_id' => $student->id,
                'subject_offer_id' => $schedule->subjectOffer->id
            ]);
            DB::commit();
            $data = [];
            return $data;
        } catch (BadRequestHttpException $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Summary of giveScore
     * @param mixed $data
     * @param mixed $subjectOffer
     * @param mixed $student
     * @throws \Symfony\Component\HttpKernel\Exception\BadRequestHttpException
     * @return array
     */
    public function giveScore($data, $subjectOffer, $student)
    {
        $studentExist = $this->subjectOfferRepository->checkStudentOfSubjectOffer($student->id, $subjectOffer->id);
        if (!$studentExist) {
            throw new BadRequestHttpException(STUDENT_NOT_IN_CLASS_MESSAGE);
        }
        $data = [
            ...$data->all(),
            'student_id' => $student->id,
            'subject_offer_id' => $subjectOffer->id,
        ];
        $score = $this->scoreRepository->getScoreByStudentAndSubjectOffer($student->id, $subjectOffer->id);
        $this->scoreRepository->createOrUpdate($data, $score->id ?? null);
        $data = [];
        return $data;
    }
}
