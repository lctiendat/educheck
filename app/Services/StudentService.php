<?php

namespace App\Services;

use App\Events\RefreshQrCode;
use App\Http\Resources\Student\StudentResource;
use App\Repositories\AttendanceRepository;
use App\Repositories\QrCodeRepository;
use App\Repositories\StudentRepository;
use App\Repositories\SubjectOfferRepository;
use App\Repositories\UserRepository;
use App\Traits\DateTrait;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class StudentService extends BaseService
{
    use DateTrait;
    protected $repository;
    protected $userRepository;
    protected $qrCodeRepository;
    protected $subjectOfferRepository;
    protected $attendanceRepository;

    public function __construct(
        StudentRepository $repository,
        UserRepository $userRepository,
        QrCodeRepository $qrCodeRepository,
        SubjectOfferRepository $subjectOfferRepository,
        AttendanceRepository $attendanceRepository
    ) {
        parent::__construct($repository);
        $this->repository = $repository;
        $this->userRepository = $userRepository;
        $this->qrCodeRepository = $qrCodeRepository;
        $this->subjectOfferRepository = $subjectOfferRepository;
        $this->attendanceRepository = $attendanceRepository;
    }

    /**
     * Summary of create
     * @param mixed $data
     * @return StudentResource
     */
    public function create($data)
    {
        try {
            DB::beginTransaction();
            $user = $this->userRepository->create($data);
            $data['user_id'] = $user->id;
            $student = $this->repository->create($data);
            DB::commit();
            $data = new StudentResource($student);
            return $data;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    /**
     * Summary of update
     * @param mixed $data
     * @param mixed $student
     * @return StudentResource
     */
    public function update($data, $student)
    {
        try {
            DB::beginTransaction();
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }
            $this->userRepository->update($data, $student->user->id);
            $student = $this->repository->update($data, $student->id);
            DB::commit();

            $data = new StudentResource($student);
            return $data;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    /**
     * Summary of attendance
     * @param mixed $data
     * @throws \Symfony\Component\HttpKernel\Exception\BadRequestHttpException
     * @return array
     */
    public function attendance($data)
    {
        try {
            DB::beginTransaction();
            $student = $data->user()->student;
            $scheduleId = Crypt::decrypt($data->code);
            $qrCode = $this->qrCodeRepository->getQrCodeByCode($data->code);
            if (!$qrCode) {
                throw new BadRequestHttpException(INVALID_QR_CODE_MESSAGE);
            }
            $studentExist = $this->subjectOfferRepository->checkStudentOfSubjectOffer($student->id, $scheduleId);
            if (!$studentExist) {
                throw new BadRequestHttpException(STUDENT_NOT_IN_CLASS_MESSAGE);
            }
            $checkAlreadyAttendance = $this->attendanceRepository->checkAlreadyAttendance($student->id, $qrCode->id);
            if ($checkAlreadyAttendance) {
                throw new BadRequestHttpException(ALREADY_ATTENDANCE_MESSAGE);
            }
            $this->attendanceRepository->create([
                'student_id' => $student->id,
                'qr_code_id' => $qrCode->id,
                'check_in_at' => $this->getCurrentDateTime(),
            ]);
            // event(new RefreshQrCode($scheduleId));
            DB::commit();
            $data = [];
            return $data;
        } catch (BadRequestHttpException $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function all($data)
    {
        $filters = $data->filters();
        $sort = $data->sort();
        $sort['sort_by'] = $sort['sort_by'] ?? 'name';
        $sort['sort_order'] = $sort['sort_order'] ?? 'asc';
        $pagination = $data->pagination();
        $data = array_merge($filters, $sort, $pagination);
        return $this->repository->all($data);
    }
}
