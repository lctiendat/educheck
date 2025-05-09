<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Semester\CreateSemesterRequest;
use App\Http\Requests\Semester\UpdateSemesterRequest;
use App\Models\Semester;
use App\Services\SemesterService;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    protected $service;

    public function __construct(SemesterService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *     path="/api/semesters",
     *     tags={"Semesters"},
     *     summary="Get all semesters",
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
        return $this->response($data);
    }

    /**
     * @OA\Get(
     *     path="/api/semesters/{id}",
     *     tags={"Semesters"},
     *     summary="Get semester by ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="Semester ID"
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
    public function show(Semester $semester)
    {
        $data = $this->service->find($semester->id);
        return $this->response($data);
    }

    /**
     * @OA\Post(
     *     path="/api/semesters",
     *     tags={"Semesters"},
     *     summary="Create a new semester",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "start_date", "end_date"},
     *             @OA\Property(property="name", type="string", example="Fall 2025"),
     *             @OA\Property(property="start_date", type="string", format="date", example="2025-09-01"),
     *             @OA\Property(property="end_date", type="string", format="date", example="2025-12-31"),
     *             @OA\Property(property="batch_id", type="integer", example=2),
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Created"),
     *             @OA\Property(property="data", type="object", example="..."),
     *         )
     *     )
     * )
     */
    public function create(CreateSemesterRequest $request)
    {
        $data = $this->service->create($request->all());
        return $this->response($data, statusCode: 201);
    }

    /**
     * @OA\Put(
     *     path="/api/semesters/{id}",
     *     tags={"Semesters"},
     *     summary="Update a semester",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Semester ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Spring 2026"),
     *             @OA\Property(property="start_date", type="string", format="date", example="2026-01-10"),
     *             @OA\Property(property="end_date", type="string", format="date", example="2026-05-15"),
     *             @OA\Property(property="batch_id", type="integer", example=2),
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Updated"),
     *             @OA\Property(property="data", type="object", example="..."),
     *         )
     *     )
     * )
     */
    public function update(UpdateSemesterRequest $request, Semester $semester)
    {
        $data = $this->service->update($request->all(), $semester->id);
        return $this->response($data);
    }

    /**
     * @OA\Delete(
     *     path="/api/semesters/{id}",
     *     tags={"Semesters"},
     *     summary="Delete a semester",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Semester ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success"
     *     )
     * )
     */
    public function destroy(Semester $semester)
    {
        $this->service->delete($semester->id);
        $data = [];
        return $this->response($data);
    }
}
