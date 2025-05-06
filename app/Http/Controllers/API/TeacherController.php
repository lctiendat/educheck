<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\CreateTeacherRequest;
use App\Http\Requests\Teacher\UpdateTeacherRequest;
use App\Http\Resources\Teacher\TeacherResource;
use App\Models\Teacher;
use App\Services\TeacherService;
use App\Services\UserService;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    protected $service;
    protected $userService;
    public function __construct(TeacherService $service, UserService $userService)
    {
        $this->service = $service;
        $this->userService = $userService;
    }

    /**
     * Summary of index
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = $this->service->all();
        return $this->response(TeacherResource::collection($data));
    }

    /**
     * Summary of show
     * @param \App\Models\Teacher $teacher
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function show(Teacher $teacher)
    {
        $data = $this->service->find($teacher->id);
        return $this->response(new TeacherResource($data));
    }

    /**
     * Summary of create
     * @param \App\Http\Requests\Teacher\CreateTeacherRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function create(CreateTeacherRequest $request)
    {
        $data = $this->service->create($request->all());
        return $this->response($data, statusCode: 201);
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\Teacher\UpdateTeacherRequest $request
     * @param \App\Models\Teacher $teacher
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function update(UpdateTeacherRequest $request, Teacher $teacher)
    {
        $data = $this->service->update($request->all(), $teacher);
        return $this->response(new TeacherResource($data));
    }

    /**
     * Summary of destroy
     * @param \App\Models\Teacher $teacher
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function destroy(Teacher $teacher)
    {
        $this->service->delete($teacher->id);
        $this->userService->delete($teacher->user_id);
        $data = [];
        return $this->response($data, statusCode: 204);
    }
}
