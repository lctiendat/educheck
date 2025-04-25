<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Batch\BatchResource;
use App\Http\Requests\BatchRequest;
use App\Models\Batch;
use App\Services\BatchService;

class BatchController extends Controller
{
    protected $service;
    public function __construct(BatchService $service)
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
        return $this->response(BatchResource::collection($data));
    }

    /**
     * Summary of create
     * @param \App\Http\Requests\BatchRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function create(BatchRequest $request)
    {
        $data = $this->service->create($request->all());
        return $this->response(new BatchResource($data), statusCode: 201);
    }

    /**
     * Summary of show
     * @param \App\Models\Batch $batch
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function show(Batch $batch)
    {
        $data = $this->service->find($batch->id);
        return $this->response(new BatchResource($data));
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\BatchRequest $request
     * @param \App\Models\Batch $batch
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function update(BatchRequest $request, Batch $batch)
    {
        $data = $this->service->update($request->all(), $batch->id);
        return $this->response(new BatchResource($data));
    }

    /**
     * Summary of destroy
     * @param \App\Models\Batch $batch
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function destroy(Batch $batch)
    {
        $this->service->delete($batch->id);
        $data = [];
        return $this->response($data, statusCode: 204);
    }
}
