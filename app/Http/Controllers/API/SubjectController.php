<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Subject\CreateSubjectRequest;
use App\Http\Requests\Subject\UpdateSubjectRequest;
use App\Http\Resources\Subject\SubjectResource;
use App\Models\Subject;
use App\Services\SubjectService;

class SubjectController extends Controller
{
    protected $service;
    public function __construct(SubjectService $service)
    {
        $this->service = $service;
    }

    /**
     * Summary of index
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = $this->service->all();
        return $this->response(SubjectResource::collection($data));
    }

    /**
     * Summary of create
     * @param \App\Http\Requests\Subject\CreateSubjectRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function create(CreateSubjectRequest $request)
    {
        $data = $this->service->create($request->all());
        return $this->response(new SubjectResource($data), statusCode: 201);
    }

    /**
     * Summary of show
     * @param \App\Models\Subject $subject
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function show(Subject $subject)
    {
        $data = $this->service->find($subject->id);
        return $this->response(new SubjectResource($data));
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\Subject\UpdateSubjectRequest $request
     * @param \App\Models\Subject $subject
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function update(UpdateSubjectRequest $request, Subject $subject)
    {
        $data = $this->service->update($request->all(), $subject->id);
        return $this->response(new SubjectResource($data));
    }

    /**
     * Summary of destroy
     * @param \App\Models\Subject $subject
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function destroy(Subject $subject)
    {
        $this->service->delete($subject->id);
        $data = [];
        return $this->response($data, statusCode: 204);
    }
}
