<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\CreateScheduleRequest;
use App\Http\Requests\Schedule\UpdateScheduleRequest;
use App\Http\Resources\Schedule\ScheduleResource;
use App\Models\Schedule;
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
     * Summary of index
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = $this->service->all();
        return $this->response(ScheduleResource::collection($data));
    }

    /**
     * Summary of show
     * @param \App\Models\Schedule $schedule
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function show(Schedule $schedule)
    {
        $data = $this->service->find($schedule->id);
        return $this->response(new ScheduleResource($data));
    }

    /**
     * Summary of create
     * @param \App\Http\Requests\Schedule\CreateScheduleRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function create(CreateScheduleRequest $request)
    {
        $data = $this->service->create($request->all());
        return $this->response(new ScheduleResource($data), statusCode: 201);
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\Schedule\UpdateScheduleRequest $request
     * @param \App\Models\Schedule $schedule
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function update(UpdateScheduleRequest $request, Schedule $schedule)
    {
        $data = $this->service->update($request->all(), $schedule->id);
        return $this->response(new ScheduleResource($data));
    }

    /**
     * Summary of destroy
     * @param \App\Models\Schedule $schedule
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function destroy(Schedule $schedule)
    {
        $this->service->delete($schedule->id);
        $data = [];
        return $this->response($data, statusCode: 204);
    }
}
