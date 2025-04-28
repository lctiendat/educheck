<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentRequest;
use App\Http\Resources\Department\DepartmentResource;
use App\Models\Department;
use App\Services\DepartmentService;

class DepartmentController extends Controller
{
    protected $service;
    public function __construct(DepartmentService $service)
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
        return $this->response(DepartmentResource::collection($data));
    }

    /**
     * Summary of store
     * @param \App\Http\Requests\DepartmentRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function create(DepartmentRequest $request)
    {
        $data = $this->service->create($request->all());
        return $this->response(new DepartmentResource($data), statusCode: 201);
    }

    /**
     * Summary of show
     * @param \App\Models\Department $department
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function show(Department $department)
    {
        $data = $this->service->find($department->id);
        return $this->response(new DepartmentResource($data));
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\DepartmentRequest $request
     * @param \App\Models\Department $department
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function update(DepartmentRequest $request, Department $department)
    {
        $data = $this->service->update($request->all(), $department->id);
        return $this->response(new DepartmentResource($data));
    }

    /**
     * Summary of destroy
     * @param \App\Models\Department $department
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function destroy(Department $department)
    {
        $this->service->delete($department->id);
        $data = [];
        return $this->response($data, statusCode: 204);
    }
}
