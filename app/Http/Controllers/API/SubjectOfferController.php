<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubjectOffer\CreateSubjectOfferRequest;
use App\Http\Requests\SubjectOffer\UpdateSubjectOfferRequest;
use App\Http\Resources\Schedule\ScheduleResource;
use App\Http\Resources\SubjectOffer\ScheduleSubjectOfferResource;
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
        return $this->response(SubjectOfferResource::collection($data));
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
        $data = ScheduleResource::collection($subjectOffer->schedules);
        return $this->response($data);
    }
}
