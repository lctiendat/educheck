<?php

namespace App\Services;

use App\Http\Resources\Teacher\TeacherResource;
use App\Repositories\TeacherRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherService extends BaseService
{
    protected $repository;
    protected $userRepository;

    public function __construct(TeacherRepository $repository, UserRepository $userRepository)
    {
        $this->repository = $repository;
        $this->userRepository = $userRepository;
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
}
