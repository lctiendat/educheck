<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Batch\CreateBatchRequest;
use App\Http\Requests\Batch\UpdateBatchRequest;
use App\Http\Resources\Batch\BatchResource;
use App\Http\Requests\BatchRequest;
use App\Http\Requests\SearchFilterRequest;
use App\Http\Resources\PaginationResource;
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
     *     @OA\Parameter(
     *         name="query",
     *         in="query",
     *         required=false,
     *         description="Search keyword",
     *         @OA\Schema(type="string", example="math")
     *     ),
     *     @OA\Parameter(
     *         name="filters",
     *         in="query",
     *         required=false,
     *         description="Dynamic filter object. Example: filters[name]=1&filters[weekday]=2",
     *         style="deepObject",
     *         explode=true,
     *         @OA\Schema(
     *             type="object",
     *             additionalProperties={
     *                 "type"="string"
     *             },
     *             example={"name": "1", "weekday": "2"}
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="sort_by",
     *         in="query",
     *         required=false,
     *         description="Field to sort by",
     *         @OA\Schema(type="string", example="created_at")
     *     ),
     *     @OA\Parameter(
     *         name="sort_order",
     *         in="query",
     *         required=false,
     *         description="Sort order: asc or desc",
     *         @OA\Schema(type="string", enum={"asc", "desc"}, example="desc")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         required=false,
     *         description="Items per page (default 10, max 100)",
     *         @OA\Schema(type="integer", minimum=1, maximum=100, example=10)
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         required=false,
     *         description="Page number",
     *         @OA\Schema(type="integer", minimum=1, example=1)
     *     ),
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

    public function index(SearchFilterRequest $request)
    {
        $this->authorize("index", Batch::class);
        $data = $this->service->all($request);
        return $this->response(new PaginationResource(BatchResource::collection($data)));
    }

    /**
     * Summary of create
     * @param \App\Http\Requests\Batch\CreateBatchRequest $request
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
    public function create(CreateBatchRequest $request)
    {
        $this->authorize("create", Batch::class);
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
        $this->authorize("show", Batch::class);
        $data = $this->service->find($batch->id);
        return $this->response(new BatchResource($data));
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\Batch\UpdateBatchRequest $request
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
    public function update(UpdateBatchRequest $request, Batch $batch)
    {
        $this->authorize("update", $batch);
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
     *         description="Success",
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
        $this->authorize("destroy", $batch);
        $this->service->delete($batch->id);
        $data = [];
        return $this->response($data);
    }
}
