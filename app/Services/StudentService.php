<?php

namespace App\Services;

use App\Http\Resources\Student\StudentResource;
use App\Repositories\StudentRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentService extends BaseService
{
    protected $repository;
    protected $userRepository;

    public function __construct(StudentRepository $repository, UserRepository $userRepository)
    {
        $this->repository = $repository;
        $this->userRepository = $userRepository;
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
}
