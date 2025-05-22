<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Major\CreateMajorRequest;
use App\Http\Requests\Major\UpdateMajorRequest;
use App\Http\Requests\SearchFilterRequest;
use App\Http\Resources\Major\MajorResource;
use App\Http\Resources\PaginationResource;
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
     * @OA\Get(
     *     path="/api/majors",
     *     tags={"Majors"},
     *     summary="Get all majors",
     *     description="Get all majors",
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
        $this->authorize("index", Major::class);
        $data = $this->service->all($request);
        return $this->response(new PaginationResource(MajorResource::collection($data)));
    }

    /**
     * Summary of create
     * @param \App\Http\Requests\Major\CreateMajorRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/majors",
     *     tags={"Majors"},
     *     summary="Create a new major",
     *     description="Create a new major",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Information Technology"),
     *             @OA\Property(property="department_id", type="integer", example="1")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example="...")
     *         )
     *     )
     * )
     */
    public function create(CreateMajorRequest $request)
    {
        $this->authorize("create", Major::class);
        $data = $this->service->create($request->all());
        return $this->response(new MajorResource($data), statusCode: 201);
    }

    /**
     * Summary of show
     * @param \App\Models\Major $major
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/majors/{id}",
     *     tags={"Majors"},
     *     summary="Get a major by ID",
     *     description="Get a major by ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Major ID",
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
    public function show(Major $major)
    {
        $this->authorize("show", Major::class);
        $data = $this->service->find($major->id);
        return $this->response(new MajorResource($data));
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\Major\UpdateMajorRequest $request
     * @param \App\Models\Major $major
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Put(
     *     path="/api/majors/{id}",
     *     tags={"Majors"},
     *     summary="Update a major",
     *     description="Update a major",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Major ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Software Engineering"),
     *             @OA\Property(property="department_id", type="integer", example="1")
     *         )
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
    public function update(UpdateMajorRequest $request, Major $major)
    {
        $this->authorize("update", $major);
        $data = $this->service->update($request->all(), $major->id);
        return $this->response(new MajorResource($data));
    }

    /**
     * Summary of destroy
     * @param \App\Models\Major $major
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Delete(
     *     path="/api/majors/{id}",
     *     tags={"Majors"},
     *     summary="Delete a major",
     *     description="Delete a major",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Major ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Deleted successfully"),
     *             @OA\Property(property="data", type="object", example="{}")
     *         )
     *     )
     * )
     */
    public function destroy(Major $major)
    {
        $this->authorize("destroy", $major);
        $this->service->delete($major->id);
        $data = [];
        return $this->response($data);
    }
}
