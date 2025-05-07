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
     * @OA\Get(
     *     path="/api/batches",
     *     tags={"Batches"},
     *     summary="Get all batches",
     *     description="Get all batches",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(),
     *             )
     *         )
     *     )
     * )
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
     * @OA\Post(
     *     path="/api/batches",
     *     tags={"Batches"},
     *     summary="Create a new batch",
     *     description="Create a new batch",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Batch 1")
     *             )
     *         ),
     *     @OA\Response(
     *         response=201,
     *         description="Created",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example="...")
     *             )
     *             )
     *         )
     * )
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
     * @OA\Get(
     *     path="/api/batches/{id}",
     *     tags={"Batches"},
     *     summary="Get a batch by ID",
     *     description="Get a batch by ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Batch ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example="...")
     *         )
     *     )
     * )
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
     * @OA\Put(
     *     path="/api/batches/{id}",
     *     tags={"Batches"},
     *     summary="Update a batch",
     *     description="Update a batch",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Batch ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Batch 1")
     *             )
     *         ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example="...")
     *         )
     *)
     *)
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
     * @OA\Delete(
     *     path="/api/batches/{id}",
     *     tags={"Batches"},
     *     summary="Delete a batch",
     *     description="Delete a batch",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Batch ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="No Content",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example="...")
     *         )
     *     )
     * )
     */
    public function destroy(Batch $batch)
    {
        $this->service->delete($batch->id);
        $data = [];
        return $this->response($data);
    }
}
