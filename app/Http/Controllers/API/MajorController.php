<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateMajorRequest;
use App\Http\Requests\Major\CreateMajorRequest as MajorCreateMajorRequest;
use App\Http\Requests\Major\UpdateMajorRequest;
use App\Http\Resources\Major\MajorResource;
use App\Models\Major;
use App\Services\MajorService;

class MajorController extends Controller
{
    protected $service;
    public function __construct(MajorService $service)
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
        return $this->response(MajorResource::collection($data));
    }

    /**
     * Summary of create
     * @param \App\Http\Requests\Major\CreateMajorRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function create(MajorCreateMajorRequest $request)
    {
        $data = $this->service->create($request->all());
        return $this->response(new MajorResource($data), statusCode: 201);
    }

    /**
     * Summary of show
     * @param \App\Models\Major $major
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function show(Major $major)
    {
        $data = $this->service->find($major->id);
        return $this->response(new MajorResource($data));
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\Major\UpdateMajorRequest $request
     * @param \App\Models\Major $major
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function update(UpdateMajorRequest $request, Major $major)
    {
        $data = $this->service->update($request->all(), $major->id);
        return $this->response(new MajorResource($data));
    }

    /**
     * Summary of destroy
     * @param \App\Models\Major $major
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function destroy(Major $major)
    {
        $this->service->delete($major->id);
        $data = [];
        return $this->response($data, statusCode: 204);
    }
}
