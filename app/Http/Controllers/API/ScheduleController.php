<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\CreateScheduleRequest;
use App\Http\Requests\Schedule\GetPeriodsAvailableRequest;
use App\Http\Requests\Schedule\ScheduleFilterRequest;
use App\Http\Requests\Schedule\UpdateScheduleRequest;
use App\Http\Resources\Schedule\ScheduleResource;
use App\Http\Resources\Student\StudentResource;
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
        $this->authorize("show", Schedule::class);
        $data = $this->service->find($schedule->id);
        return $this->response(new ScheduleResource($data));
    }

    /**
     * @OA\Post(
     *     path="/api/schedules/{subjectOffer}",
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
        $this->authorize("create", Schedule::class);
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
        $this->authorize("update", $schedule);
        $data = $this->service->update($request, $schedule);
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
        $this->authorize("destroy", $schedule);
        $this->service->delete($schedule->id);
        return $this->response([]);
    }

    /**
     * Summary of getScheduleOfMe
     * @param \App\Http\Requests\Schedule\ScheduleFilterRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/schedules/me",
     *     tags={"Schedules"},
     *     summary="Get teacher's an student's schedule for a date range",
     *     description="Retrieve the authenticated teacher's schedule between from_date and to_date (defaults to current week)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="from_date",
     *         in="query",
     *         required=false,
     *         description="Start date in Y-m-d format (default: start of current week)",
     *         @OA\Schema(type="string", format="date", example="2025-05-12")
     *     ),
     *     @OA\Parameter(
     *         name="to_date",
     *         in="query",
     *         required=false,
     *         description="End date in Y-m-d format (default: end of current week)",
     *         @OA\Schema(type="string", format="date", example="2025-05-18")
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
     *                 @OA\Items()
     *             )
     *         )
     *     ),
     * )
     */
    public function getScheduleOfMe(ScheduleFilterRequest $request)
    {
        $this->authorize('getScheduleOfMe', Schedule::class);
        $data = $this->service->getScheduleOfMe($request);
        return $this->response($data);
    }

    /**
     * Summary of createQrCode
     * @param \App\Models\Schedule $schedule
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/schedules/{id}/qr-code",
     *     tags={"Schedules"},
     *     summary="Create a QR code for a schedule",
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
    public function createQrCode(Schedule $schedule)
    {
        $this->authorize("createQrCode", $schedule);
        $data = $this->service->createQrCode($schedule);
        return $this->response($data);
    }

    /**
     * Summary of getStudents
     * @param \App\Models\SubjectOffer $subjectOffer
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/schedules/{id}/students",
     *     tags={"Subject Offers"},
     *     summary="Get students of a schedules",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the schedules",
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
    public function getStudents(SubjectOffer $subjectOffer)
    {
        $this->authorize("getStudents", $subjectOffer);
        $data = StudentResource::collection($subjectOffer?->classes?->students);
        return $this->response($data);
    }

    /**
     * Summary of checkAvailable
     * @param \App\Http\Requests\Schedule\CreateScheduleRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *    path="/api/schedules/check-available",
     *   tags={"Schedules"},
     *   summary="Check if a schedule is available",
     *  security={{"bearerAuth":{}}},
     * @OA\RequestBody(
     *    required=true,
     *   @OA\JsonContent(
     *       @OA\Property(property="room_id", type="integer", example=1),
     *      @OA\Property(property="from_period", type="integer", example=2),
     *     @OA\Property(property="to_period", type="integer", example=4),
     *     @OA\Property(property="date", type="string", format="date", example="2025-09-01")
     * )
     * ),
     * @OA\Response(
     *   response=200,
     *  description="Success",
     * @OA\JsonContent(
     *      @OA\Property(property="success", type="boolean", example=true),
     *     @OA\Property(property="message", type="string", example="Success"),
     *    @OA\Property(property="data", type="object", example="...")
     *  )
     * )
     * )
     */
    public function checkAvailable(CreateScheduleRequest $request)
    {
        $this->authorize("checkAvailable", Schedule::class);
        $data = $this->service->checkAvailable($request);
        return $this->response($data);
    }

    /**
     * Summary of getPeriodsAvailable
     * @param \App\Http\Requests\Schedule\GetPeriodsAvailableRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *   path="/api/schedules/periods-available",
     *  tags={"Schedules"},
     * summary="Get available periods for a room on a specific date",
     * security={{"bearerAuth":{}}},
     * @OA\Parameter(
     *     name="room_id",
     *     in="query",
     *     required=true,
     *     description="ID of the room",
     *     @OA\Schema(type="integer")
     * ),
     * @OA\Parameter(
     *     name="date",
     *     in="query",
     *     required=true,
     *     description="Date in Y-m-d format",
     *     @OA\Schema(type="string", format="date", example="2025-09-01")
     * ),
     * @OA\Response(
     *     response=200,
     *     description="Success",
     *     @OA\JsonContent(
     *         @OA\Property(property="success", type="boolean", example=true),
     *         @OA\Property(property="message", type="string", example="Success"),
     *         @OA\Property(property="data", type="object", example="...")
     *     )
     * )
     * )
     * )
     */
    public function getPeriodsAvailable(GetPeriodsAvailableRequest $request)
    {
        $this->authorize("getPeriodsAvailable", Schedule::class);
        $data = $this->service->getPeriodsAvailable($request);
        return $this->response($data);
    }

    /**
     * Summary of getTeachingToday
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/schedules/teaching-today",
     *     tags={"Schedules"},
     *     summary="Get today's teaching schedule for the authenticated teacher",
     *     security={{"bearerAuth":{}}},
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
     * )
     */
    public function getTeachingToday(Request $request)
    {
        $this->authorize("getTeachingToday", Schedule::class);
        $data = $this->service->getTeachingToday($request);
        return $this->response($data);
    }
}
