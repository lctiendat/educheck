<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Classes\CreateClassesRequest;
use App\Http\Requests\Classes\UpdateClassesRequest;
use App\Http\Resources\Classes\ClassesResource;
use App\Models\Classes;
use App\Services\ClassesService;
use Illuminate\Http\Request;

class ClassesController extends Controller
{
    protected $service;

    public function __construct(ClassesService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *     path="/api/classes",
     *     tags={"Classes"},
     *     summary="Get all classes",
     *     description="Returns list of all classes",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="array", @OA\Items())
     *         )
     *     )
     * )
     */
    public function index()
    {
        $data = $this->service->all();
        return $this->response(ClassesResource::collection($data));
    }

    /**
     * @OA\Get(
     *     path="/api/classes/{id}",
     *     tags={"Classes"},
     *     summary="Get a class by ID",
     *     description="Returns a single class by ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Class ID",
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
    public function show(Classes $class)
    {
        $data = $this->service->find($class->id);
        return $this->response(new ClassesResource($data));
    }

    /**
     * @OA\Post(
     *     path="/api/classes",
     *     tags={"Classes"},
     *     summary="Create a new class",
     *     description="Creates a new class record",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "major_id", "batch_id"},
     *             @OA\Property(property="name", type="string", example="Class 12A"),
     *             @OA\Property(property="major_id", type="integer", example=1),
     *             @OA\Property(property="batch_id", type="integer", example=2)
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
    public function create(CreateClassesRequest $request)
    {
        $data = $this->service->create($request->all());
        return $this->response(new ClassesResource($data), statusCode: 201);
    }

    /**
     * @OA\Put(
     *     path="/api/classes/{id}",
     *     tags={"Classes"},
     *     summary="Update an existing class",
     *     description="Update class information by ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Class ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Updated Class Name"),
     *             @OA\Property(property="major_id", type="integer", example=1),
     *             @OA\Property(property="batch_id", type="integer", example=2)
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
    public function update(UpdateClassesRequest $request, Classes $class)
    {
        $data = $this->service->update($request->all(), $class->id);
        return $this->response(new ClassesResource($data));
    }

    /**
     * @OA\Delete(
     *     path="/api/classes/{id}",
     *     tags={"Classes"},
     *     summary="Delete a class",
     *     description="Deletes a class record",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Class ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Success"
     *     )
     * )
     */
    public function destroy(Classes $class)
    {
        $this->service->delete($class->id);
        $data = [];
        return $this->response($data);
    }
}
