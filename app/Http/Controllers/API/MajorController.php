<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Major\CreateMajorRequest;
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
     * @OA\Get(
     *     path="/api/majors",
     *     tags={"Majors"},
     *     summary="Get all majors",
     *     description="Get all majors",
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
     *                 @OA\Items()
     *             )
     *         )
     *     )
     * )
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
        $this->service->delete($major->id);
        $data = [];
        return $this->response($data);
    }
}
