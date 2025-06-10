<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchFilterRequest;
use App\Http\Requests\SubjectOffer\CreateSubjectOfferRequest;
use App\Http\Requests\SubjectOffer\UpdateSubjectOfferRequest;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\Schedule\ScheduleResource;
use App\Http\Resources\Student\StudentResource;
use App\Http\Resources\Student\StudentScoreResource;
use App\Http\Resources\Student\StudentScoreResourceCollection;
use App\Http\Resources\SubjectOffer\SubjectOfferResource;
use App\Models\SubjectOffer;
use App\Services\SubjectOfferService;
use Illuminate\Http\Request;

class SubjectOfferController extends Controller
{
    protected $service;
    public function __construct(SubjectOfferService $service)
    {
        $this->service = $service;
    }

    /**
     * Summary of index
     * @return mixed|\Illuminate\Http\JsonResponse
     * * @OA\Get(
     *     path="/api/subject-offers",
     *     tags={"Subject Offers"},
     *     summary="Get list of subject offers",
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
        $this->authorize("index", SubjectOffer::class);
        $data = $this->service->all($request);
        return $this->response(new PaginationResource(SubjectOfferResource::collection($data)));
    }

    /**
     * Summary of show
     * @param \App\Models\SubjectOffer $subjectOffer
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/subject-offers/{id}",
     *     tags={"Subject Offers"},
     *     summary="Get a subject offer by ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the subject offer",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object",example="...")
     *         )
     *     )
     * )
     */
    public function show(SubjectOffer $subjectOffer)
    {
        $this->authorize("show", SubjectOffer::class);
        $data = $this->service->find($subjectOffer->id);
        return $this->response(new SubjectOfferResource($data));
    }

    /**
     * Summary of create
     * @param \App\Http\Requests\SubjectOffer\CreateSubjectOfferRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/subject-offers",
     *     tags={"Subject Offers"},
     *     summary="Create a new subject offer",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         *         @OA\JsonContent(
     *     @OA\Property(property="subject_id", type="integer", example=1),
     *     @OA\Property(property="classes_id", type="integer", example=2),
     *     @OA\Property(property="semester_id", type="integer", example=3),
     *     @OA\Property(property="teacher_id", type="integer", example=4),
     *     @OA\Property(property="start_date", type="string", format="date", example="2025-09-01"),
     *     @OA\Property(property="end_date", type="string", format="date", example="2026-01-15")
     *     ),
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
    public function create(CreateSubjectOfferRequest $request)
    {
        $this->authorize("create", SubjectOffer::class);
        $data = $this->service->create($request->all());
        return $this->response(new SubjectOfferResource($data), statusCode: 201);
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\SubjectOffer\UpdateSubjectOfferRequest $request
     * @param \App\Models\SubjectOffer $subjectOffer
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Put(
     *     path="/api/subject-offers/{id}",
     *     tags={"Subject Offers"},
     *     summary="Update a subject offer",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the subject offer",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *     @OA\Property(property="subject_id", type="integer", example=1),
     *     @OA\Property(property="classes_id", type="integer", example=2),
     *     @OA\Property(property="semester_id", type="integer", example=3),
     *     @OA\Property(property="teacher_id", type="integer", example=4),
     *     @OA\Property(property="start_date", type="string", format="date", example="2025-09-01"),
     *     @OA\Property(property="end_date", type="string", format="date", example="2026-01-15")
     *     ),
     *    ),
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
    public function update(UpdateSubjectOfferRequest $request, SubjectOffer $subjectOffer)
    {
        $this->authorize("update", $subjectOffer);
        $data = $this->service->update($request->all(), $subjectOffer->id);
        return $this->response(new SubjectOfferResource($data));
    }

    /**
     * Summary of destroy
     * @param \App\Models\SubjectOffer $subjectOffer
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Delete(
     *     path="/api/subject-offers/{id}",
     *     tags={"Subject Offers"},
     *     summary="Delete a subject offer",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the subject offer",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example="[]")
     *         )
     *     )
     * )
     */
    public function destroy(SubjectOffer $subjectOffer)
    {
        $this->authorize("destroy", $subjectOffer);
        $this->service->delete($subjectOffer->id);
        $data = [];
        return $this->response($data);
    }

    /**
     * Summary of schedules
     * @param \App\Models\SubjectOffer $subjectOffer
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/subject-offers/{id}/schedules",
     *     tags={"Subject Offers"},
     *     summary="Get schedules for a subject offer",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the subject offer",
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
    public function schedules(SubjectOffer $subjectOffer)
    {
        $this->authorize("showSchedulesBySubjectOffer", SubjectOffer::class);
        $data = ScheduleResource::collection($subjectOffer->schedules);
        return $this->response($data);
    }

    /**
     * Summary of students
     * @param \App\Models\SubjectOffer $subjectOffer
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/subject-offers/{id}/students",
     *     tags={"Subject Offers"},
     *     summary="Get students for a subject offer",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the subject offer",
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
    public function students(SubjectOffer $subjectOffer)
    {
        // $this->authorize("showStudentsBySubjectOffer", SubjectOffer::class);
        $students = $subjectOffer->classes?->students ?? collect();
        $data = new StudentScoreResourceCollection($students, $subjectOffer);
        return $this->response($data);
    }
}
