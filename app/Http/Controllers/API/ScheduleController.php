<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\CreateScheduleRequest;
use App\Http\Requests\Schedule\UpdateScheduleRequest;
use App\Http\Resources\Schedule\ScheduleResource;
use App\Models\Schedule;
use App\Models\SubjectOffer;
use App\Services\ScheduleService;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    protected $service;

    public function __construct(ScheduleService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *     path="/api/schedules",
     *     tags={"Schedules"},
     *     summary="Get list of schedules",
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
        return $this->response(ScheduleResource::collection($data));
    }

    /**
     * @OA\Get(
     *     path="/api/schedules/{id}",
     *     tags={"Schedules"},
     *     summary="Get a schedule by ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the schedule",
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
    public function show(Schedule $schedule)
    {
        $data = $this->service->find($schedule->id);
        return $this->response(new ScheduleResource($data));
    }

    /**
     * @OA\Post(
     *     path="/api/subject-offers/{subjectOffer}/schedules",
     *     tags={"Schedules"},
     *     summary="Create a new schedule for a subject offer",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="subjectOffer",
     *         in="path",
     *         required=true,
     *         description="ID of the subject offer",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="room_id", type="integer", example=1),
     *             @OA\Property(property="from_period", type="integer", example=2),
     *             @OA\Property(property="to_period", type="integer", example=4),
     *             @OA\Property(property="start_date", type="string", format="date", example="2025-09-01"),
     *             @OA\Property(property="end_date", type="string", format="date", example="2025-12-01"),
     *             @OA\Property(property="weekday", type="integer", example=1),
     *             @OA\Property(property="repeat", type="integer", example=1),
     *             @OA\Property(property="date", type="string", format="date", example="2025-09-08")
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
    public function create(CreateScheduleRequest $request, SubjectOffer $subjectOffer)
    {
        $data = $this->service->createSchedule($request, $subjectOffer);
        return $this->response($data, statusCode: 201);
    }

    /**
     * @OA\Put(
     *     path="/api/schedules/{id}",
     *     tags={"Schedules"},
     *     summary="Update a schedule",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the schedule",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="room_id", type="integer", example=1),
     *             @OA\Property(property="from_period", type="integer", example=2),
     *             @OA\Property(property="to_period", type="integer", example=4),
     *             @OA\Property(property="date", type="string", format="date", example="2025-09-08")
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
    public function update(UpdateScheduleRequest $request, Schedule $schedule)
    {
        $data = $this->service->update($request->all(), $schedule);
        return $this->response($data);
    }

    /**
     * @OA\Delete(
     *     path="/api/schedules/{id}",
     *     tags={"Schedules"},
     *     summary="Delete a schedule",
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
     *             @OA\Property(property="data", type="object", example="[]")
     *         )
     *     )
     * )
     */
    public function destroy(Schedule $schedule)
    {
        $this->service->delete($schedule->id);
        return $this->response([], statusCode: 204);
    }
}
