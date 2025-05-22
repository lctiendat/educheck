<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchFilterRequest;
use App\Http\Requests\Subject\CreateSubjectRequest;
use App\Http\Requests\Subject\UpdateSubjectRequest;
use App\Http\Resources\PaginationResource;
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
     ** @OA\Get(
     *     path="/api/subjects",
     *     tags={"Subjects"},
     *     summary="Get all subjects",
     *     description="Retrieve a list of all subjects",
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
        $this->authorize("index", Subject::class);
        $data = $this->service->all($request);
        return $this->response(new PaginationResource(SubjectResource::collection($data)));
    }

    /**
     * Summary of create
     * @param \App\Http\Requests\Subject\CreateSubjectRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/subjects",
     *     tags={"Subjects"},
     *     summary="Create a new subject",
     *     description="Create a new subject",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "credit", "major_id"},
     *             @OA\Property(property="name", type="string", example="Intro to AI"),
     *             @OA\Property(property="credit", type="integer", example=3),
     *             @OA\Property(property="major_id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Created",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example="...")
     *         )
     *     )
     * )
     */
    public function create(CreateSubjectRequest $request)
    {
        $this->authorize("create", Subject::class);
        $data = $this->service->create($request->all());
        return $this->response(new SubjectResource($data), statusCode: 201);
    }

    /**
     * Summary of show
     * @param \App\Models\Subject $subject
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/subjects/{id}",
     *     tags={"Subjects"},
     *     summary="Get a subject by ID",
     *     description="Retrieve a specific subject by its ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Schedule ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example="...")
     * )
     *  )
     * )
     */
    public function show(Subject $subject)
    {
        $this->authorize("show", Subject::class);
        $data = $this->service->find($subject->id);
        return $this->response(new SubjectResource($data));
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\Subject\UpdateSubjectRequest $request
     * @param \App\Models\Subject $subject
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Put(
     *     path="/api/subjects/{id}",
     *     tags={"Subjects"},
     *     summary="Update a subject",
     *     description="Update a specific subject",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Schedule ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "credit", "major_id"},
     *             @OA\Property(property="name", type="string", example="Advanced Math"),
     *             @OA\Property(property="credit", type="integer", example=4),
     *             @OA\Property(property="major_id", type="integer", example=2)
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
    public function update(UpdateSubjectRequest $request, Subject $subject)
    {
        $this->authorize("update", $subject);
        $data = $this->service->update($request->all(), $subject->id);
        return $this->response(new SubjectResource($data));
    }

    /**
     * Summary of destroy
     * @param \App\Models\Subject $subject
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Delete(
     *     path="/api/subjects/{id}",
     *     tags={"Subjects"},
     *     summary="Delete a subject",
     *     description="Delete a specific subject",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Schedule ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *     )
     * )
     */
    public function destroy(Subject $subject)
    {
        $this->authorize("destroy", $subject);
        $this->service->delete($subject->id);
        $data = [];
        return $this->response($data);
    }
}
