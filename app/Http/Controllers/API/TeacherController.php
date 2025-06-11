<?php

namespace App\Http\Controllers\API;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\SearchFilterRequest;
use App\Http\Requests\Teacher\CreateTeacherRequest;
use App\Http\Requests\Teacher\GiveScoreRequest;
use App\Http\Requests\Teacher\UpdateTeacherRequest;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\SubjectOffer\SubjectOfferResource;
use App\Http\Resources\Teacher\TeacherResource;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\SubjectOffer;
use App\Models\Teacher;
use App\Services\TeacherService;
use App\Services\UserService;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    protected $service;
    protected $userService;
    public function __construct(TeacherService $service, UserService $userService)
    {
        $this->service = $service;
        $this->userService = $userService;
    }

    /**
     * Summary of index
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/teachers",
     *     tags={"Teachers"},
     *     summary="Get all teachers",
     *     description="Retrieve a list of all teachers",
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
        $this->authorize("index", Teacher::class);
        $data = $this->service->all($request);
        return $this->response(new PaginationResource(TeacherResource::collection($data)));
    }

    /**
     * Summary of show
     * @param \App\Models\Teacher $teacher
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/teachers/{id}",
     *     tags={"Teachers"},
     *     summary="Get a teacher by ID",
     *     description="Retrieve a specific teacher by ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Teacher ID",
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
     *                 type="object",
     *                 example="...",)
     * )
     * )
     * )
     */
    public function show(Teacher $teacher)
    {
        $this->authorize("show", Teacher::class);
        $data = $this->service->find($teacher->id);
        return $this->response(new TeacherResource($data));
    }

    /**
     * Summary of create
     * @param \App\Http\Requests\Teacher\CreateTeacherRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/teachers",
     *     tags={"Teachers"},
     *     summary="Create a new teacher",
     *     description="Create a new teacher with user account",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"first_name", "last_name", "email", "gender", "date_of_birth", "department_id", "start_working_date"},
     *             @OA\Property(property="first_name", type="string", example="John"),
     *             @OA\Property(property="last_name", type="string", example="Doe"),
     *             @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
     *             @OA\Property(property="gender", type="integer", enum={0,1,2}, example=1),
     *             @OA\Property(property="date_of_birth", type="string", format="date", example="1985-06-15"),
     *             @OA\Property(property="address", type="string", example="123 Main St"),
     *             @OA\Property(property="phone_number", type="string", example="0909123456"),
     *             @OA\Property(property="department_id", type="integer", example=2),
     *             @OA\Property(property="start_working_date", type="string", format="date", example="2023-09-01")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Teacher created successfully",
     *        @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 example="...",)
     * )
     *     )
     * )
     */
    public function create(CreateTeacherRequest $request)
    {
        $this->authorize("create", Teacher::class);
        $data = $this->service->create($request->all());
        return $this->response($data, statusCode: 201);
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\Teacher\UpdateTeacherRequest $request
     * @param \App\Models\Teacher $teacher
     * @return mixed|\Illuminate\Http\JsonResponse
     * * @OA\Put(
     *     path="/api/teachers/{id}",
     *     tags={"Teachers"},
     *     summary="Update a teacher",
     *     description="Update existing teacher's information",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Teacher ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="first_name", type="string", example="Jane"),
     *             @OA\Property(property="last_name", type="string", example="Smith"),
     *             @OA\Property(property="email", type="string", example="jane.smith@example.com"),
     *             @OA\Property(property="gender", type="integer", enum={0,1,2}, example=2),
     *             @OA\Property(property="date_of_birth", type="string", format="date", example="1990-05-10"),
     *             @OA\Property(property="address", type="string", example="456 Elm St"),
     *             @OA\Property(property="phone_number", type="string", example="0911123456"),
     *             @OA\Property(property="department_id", type="integer", example=1),
     *             @OA\Property(property="start_working_date", type="string", format="date", example="2022-08-01")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *            @OA\Property(property="message", type="string", example="Success"),
     *            @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 example="...")
     * )
     *     )
     * )
     */
    public function update(UpdateTeacherRequest $request, Teacher $teacher)
    {
        $this->authorize("update", $teacher);
        $data = $this->service->update($request->all(), $teacher);
        return $this->response(new TeacherResource($data));
    }

    /**
     * Summary of destroy
     * @param \App\Models\Teacher $teacher
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Delete(
     *     path="/api/teachers/{id}",
     *     tags={"Teachers"},
     *     summary="Delete a teacher",
     *     description="Delete a teacher and their user account",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Teacher ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *     )
     * )
     */
    public function destroy(Teacher $teacher)
    {
        $this->authorize("destroy", $teacher);
        $this->service->delete($teacher->id);
        $this->userService->delete($teacher->user_id);
        $data = [];
        return $this->response($data);
    }

    /**
     * Summary of attendanceStudent
     * @param \App\Models\Schedule $schedule
     * @param \App\Models\Student $student
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/teachers/{schedule}/student/{student}",
     *     tags={"Teachers"},
     *     summary="Mark attendance for a student",
     *     description="Mark attendance for a specific student in a schedule",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="schedule",
     *         in="path",
     *         required=true,
     *         description="Schedule ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="student",
     *         in="path",
     *         required=true,
     *         description="Student ID",
     *         @OA\Schema(type="integer")
     *     ),
     *    @OA\Response(
     *        response=200,
     *       description="Success",
     *       @OA\JsonContent(
     *           @OA\Property(property="success", type="boolean", example=true),
     *          @OA\Property(property="message", type="string", example="Success"),
     *          @OA\Property(property="data", type="object", example="..."),
     *      )
     *   )
     * )
     */
    public function attendanceStudent(Schedule $schedule, Student $student)
    {
        // $this->authorize("attendanceStudent", $schedule);
        $data = $this->service->attendanceStudent($schedule, $student);
        return $this->response($data);
    }

    /**
     * Summary of giveScore
     * @param \App\Http\Requests\Teacher\GiveScoreRequest $request
     * @param \App\Models\SubjectOffer $subjectOffer
     * @param \App\Models\Student $student
     * @return mixed|\Illuminate\Http\JsonResponse
     * * @OA\Post(
     *     path="/api/teachers/subject-offer/{subjectOffer}/student/{student}",
     *     tags={"Teachers"},
     *     summary="Give score to a student for a subject offer",
     *     description="Assign scores to a student for a specific subject offer",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="subjectOffer",
     *         in="path",
     *         required=true,
     *         description="Subject offer ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="student",
     *         in="path",
     *         required=true,
     *         description="Student ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"attendance", "checkpoint", "final_exam"},
     *                 @OA\Property(
     *                     property="attendance",
     *                     type="number",
     *                     description="Attendance score",
     *                     example=2
     *                 ),
     *                 @OA\Property(
     *                     property="checkpoint",
     *                     type="number",
     *                     description="Checkpoint score",
     *                     example=3.5
     *                 ),
     *                 @OA\Property(
     *                     property="final_exam",
     *                     type="number",
     *                     description="Final exam score",
     *                     example=6
     *                 )
     *             )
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
    public function giveScore(GiveScoreRequest $request, SubjectOffer $subjectOffer, Student $student)
    {
        // $this->authorize("giveScore", SubjectOffer::class);
        $data = $this->service->giveScore($request, $subjectOffer, $student);
        return $this->response($data);
    }

    /**
     * Summary of getSubjectOffers
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/teachers/subject-offers",
     *     tags={"Teachers"},
     *     summary="Get subject offers of the authenticated teacher",
     *     description="Returns a list of subject offers assigned to the authenticated teacher",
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
     *     ),
     * )
     */
    public function getSubjectOffers(Request $request)
    {
        // $this->authorize("getSubjectOffers", SubjectOffer::class);
        $data = $request->user()?->teacher?->subjectOffers ?? collect();
        return $this->response(SubjectOfferResource::collection($data));
    }
}
