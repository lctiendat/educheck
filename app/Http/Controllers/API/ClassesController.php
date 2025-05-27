<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Classes\AddStudentsRequest;
use App\Http\Requests\Classes\CreateClassesRequest;
use App\Http\Requests\Classes\SearchStudentsRequest;
use App\Http\Requests\Classes\UpdateClassesRequest;
use App\Http\Requests\SearchFilterRequest;
use App\Http\Resources\Classes\ClassesResource;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\Student\StudentResource;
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
        $this->authorize("index", Classes::class);
        $data = $this->service->all($request);
        return $this->response(new PaginationResource(ClassesResource::collection($data)));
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
        $this->authorize("show", Classes::class);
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
        $this->authorize("create", Classes::class);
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
        $this->authorize("update", $class);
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
        $this->authorize("destroy", $class);
        $this->service->delete($class->id);
        $data = [];
        return $this->response($data);
    }

    /**
     * Summary of getStudents
     * @param \App\Models\Classes $class
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/classes/{id}/students",
     *     tags={"Classes"},
     *     summary="Get students of a class",
     *     description="Returns a list of students enrolled in a specific class",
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
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                @OA\Items()
     *            )
     *        )
     *    )
     * )
     */
    public function getStudents(Classes $class)
    {
        $this->authorize("getStudents", Classes::class);
        $data = StudentResource::collection($class->students);
        return $this->response($data);
    }

    /**
     * Summary of searchStudents
     * @param \App\Http\Requests\Classes\SearchStudentsRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/classes/students/search",
     *     tags={"Classes"},
     *     summary="Search students not enrolled in any class",
     *     description="Searches for students who are not currently enrolled in any class",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="query",
     *         in="query",
     *         required=false,
     *         description="Search keyword",
     *         @OA\Schema(type="string", example="John")
     *     ),
     *     @OA\Response(
     *         response=200,    
     *        description="Success",
     *        @OA\JsonContent(
     *            @OA\Property(property="success", type="boolean", example=true),
     *           @OA\Property(property="message", type="string", example="Success"),
     *           @OA\Property(
     *               property="data",
     *              type="array",
     *              @OA\Items()
     *          )
     *       )
     *   )
     * )
     */
    public function searchStudents(SearchStudentsRequest $request)
    {
        $data = $this->service->searchStudents($request);
        return $this->response($data);
    }

    /**
     * Summary of addStudents
     * @param \App\Http\Requests\Classes\AddStudentsRequest $request
     * @param \App\Models\Classes $class
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *    path="/api/classes/{id}/students",
     *   tags={"Classes"},
     *   summary="Add students to a class",
     *  description="Adds one or more students to a specific class",
     *  security={{"bearerAuth":{}}},
     * @OA\Parameter(
     *       name="id",
     *      in="path",
     *     required=true,
     *     description="Class ID",
     *    @OA\Schema(type="integer")
     *   ),
     * @OA\RequestBody(
     *      required=true,
     *     @OA\JsonContent(
     *        required={"students"},
     *      @OA\Property(property="students", type="array", @OA\Items(type="integer", example=1)),
     *       )
     *  ),
     * @OA\Response(
     *      response=200,
     *     description="Success",
     *    @OA\JsonContent(
     *       @OA\Property(property="success", type="boolean", example=true),
     *      @OA\Property(property="message", type="string", example="Success"),
     *     @OA\Property(
     *        property="data",
     *      type="array",
     *     @OA\Items()
     *   )
     *  )
     *  )
     * )
     */
    public function addStudents(AddStudentsRequest $request, Classes $class)
    {
        $data = $this->service->addStudents($request, $class);
        return $this->response($data);
    }
}
