<?php

namespace App\Services;

use App\Http\Resources\Student\StudentResource;
use App\Repositories\ClassesRepository;
use App\Repositories\StudentRepository;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class ClassesService extends BaseService
{
    protected $repository;
    protected $studentRepository;

    public function __construct(ClassesRepository $repository, StudentRepository $studentRepository)
    {
        $this->repository = $repository;
        $this->studentRepository = $studentRepository;
    }

    /**
     * Summary of searchStudents
     * @param mixed $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function searchStudents($request)
    {
        $query = $request->query;
        $students = $this->repository->searchStudents($query);
        $data = StudentResource::collection($students);
        return $data;
    }

    public function addStudents($request, $classes)
    {
        try {
            DB::beginTransaction();
            $students = $request->students;
            foreach ($students as $studentId) {
                $student = $this->studentRepository->find($studentId);
                if ($student && is_null($student->classes_id)) {
                    $student->classes_id = $classes->id;
                    $student->save();
                }
            }
            DB::commit();
            $classes->load('students');
            $data = StudentResource::collection($classes->students);
            return $data;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
