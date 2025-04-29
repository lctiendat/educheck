<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Subject\CreateSubjectRequest;
use App\Http\Requests\Subject\UpdateSubjectRequest;
use App\Http\Resources\Subject\SubjectResource;
use App\Services\SubjectService;

class SubjectController extends Controller
{
    protected $service;
    public function __construct(SubjectService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $data = $this->service->all();
        return $this->response( SubjectResource::collection($data));
    }

    public function create(CreateSubjectRequest $request)
    {
        $data = $this->service->create($request->all());
        return $this->response(new SubjectResource($data), statusCode: 201);
    }

    public function show($id)
    {
        $data = $this->service->find($id);
        return $this->response(new SubjectResource($data));
    }
    public function update(UpdateSubjectRequest $request, $id)
    {
        $data = $this->service->update($request->all(), $id);
        return $this->response(new SubjectResource($data));
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        $data = [];
        return $this->response($data, statusCode: 204);
    }
}
