<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchFilterRequest;
use App\Http\Requests\Student\AttendanceRequest;
use App\Http\Requests\Student\CreateStudentRequest;
use App\Http\Requests\Student\StudentImportRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\Student\StudentResource;
use App\Imports\StudentsImport;
use App\Models\Student;
use App\Services\StudentService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    protected $service;
    protected $userService;
    public function __construct(StudentService $service, UserService $userService)
    {
        $this->service = $service;
        $this->userService = $userService;
    }

    /**
     * Summary of index
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/students",
     *     tags={"Students"},
     *     summary="Get all students",
     *     description="Retrieve a list of all students",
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
        $this->authorize("index", Student::class);
        $data = $this->service->all($request);
        return $this->response(new PaginationResource(StudentResource::collection($data)));
    }

    /**
     * Summary of show
     * @param \App\Models\Student $student
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/students/{id}",
     *     tags={"Students"},
     *     summary="Get a student by ID",
     *     description="Retrieve a specific student by ID",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Student ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object",example="..."),
     *         )
     *     )
     * )
     */
    public function show(Student $student)
    {
        $this->authorize("show", Student::class);
        $data = $this->service->find($student->id);
        return $this->response(new StudentResource($data));
    }

    /**
     * Summary of create
     * @param \App\Http\Requests\Student\CreateStudentRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/students",
     *     tags={"Students"},
     *     summary="Create a new student",
     *     description="Create a new student record and user account",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"first_name", "last_name", "email", "gender", "date_of_birth", "enrollment_date", "graduation_date", "major_id", "batch_id"},
     *             @OA\Property(property="first_name", type="string", example="Alice"),
     *             @OA\Property(property="last_name", type="string", example="Nguyen"),
     *             @OA\Property(property="email", type="string", example="alice.nguyen@example.com"),
     *             @OA\Property(property="gender", type="integer", enum={0,1,2}, example=1),
     *             @OA\Property(property="date_of_birth", type="string", format="date", example="2000-01-01"),
     *             @OA\Property(property="address", type="string", example="123 Street Name"),
     *             @OA\Property(property="phone_number", type="string", example="0909123456"),
     *             @OA\Property(property="enrollment_date", type="string", format="date", example="2019-09-01"),
     *             @OA\Property(property="graduation_date", type="string", format="date", example="2023-06-01"),
     *             @OA\Property(property="major_id", type="integer", example=1),
     *             @OA\Property(property="classes_id", type="integer", example=2)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example="..."),
     *         )
     *     )
     * )
     */
    public function create(CreateStudentRequest $request)
    {
        $this->authorize("create", Student::class);
        $data = $this->service->create($request->all());
        return $this->response($data, statusCode: 201);
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\Student\UpdateStudentRequest $request
     * @param \App\Models\Student $student
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Put(
     *     path="/api/students/{id}",
     *     tags={"Students"},
     *     summary="Update a student",
     *     description="Update a student record",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Student ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="first_name", type="string", example="Alice"),
     *             @OA\Property(property="last_name", type="string", example="Tran"),
     *             @OA\Property(property="email", type="string", example="alice.tran@example.com"),
     *             @OA\Property(property="gender", type="integer", enum={0,1,2}, example=2),
     *             @OA\Property(property="date_of_birth", type="string", format="date", example="2001-05-10"),
     *             @OA\Property(property="address", type="string", example="456 Street"),
     *             @OA\Property(property="phone_number", type="string", example="0911123456"),
     *             @OA\Property(property="enrollment_date", type="string", format="date", example="2018-09-01"),
     *             @OA\Property(property="graduation_date", type="string", format="date", example="2022-06-01"),
     *             @OA\Property(property="major_id", type="integer", example=1),
     *             @OA\Property(property="classes_id", type="integer", example=2)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example="..."),
     *         )
     *     )
     * )
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $this->authorize("update", $student);
        $data = $this->service->update($request->all(), $student);
        return $this->response($data);
    }

    /**
     * Summary of destroy
     * @param \App\Models\Student $student
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Delete(
     *     path="/api/students/{id}",
     *     tags={"Students"},
     *     summary="Delete a student",
     *     description="Remove a student and their user account",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Student ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *     )
     * )
     */
    public function destroy(Student $student)
    {
        $this->authorize("destroy", $student);
        $this->service->delete($student->id);
        $this->userService->delete($student->user_id);
        $data = [];
        return $this->response($data);
    }

    /**
     * Summary of attendance
     * @param \App\Http\Requests\Student\AttendanceRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/students/attendance",
     *     tags={"Students"},
     *     summary="Record student attendance",
     *     description="Record attendance for a student",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"code"},
     *            @OA\Property(property="code", type="string", example="eyJpdiI6IkhVNTZKLzRjbHpPOVlFZkdkTWN4VUE9PSIsInZhbHVlIjoicFN2YzhvajlOMkt3ZzdDWnpXeWQ2Zz09IiwibWFjIjoiYzJhYmU0YmJmMWQxNDU5OWI0MWY2YWMwM2Y5YWM1ZmQ1ZWNiNzA3ZmM0MDAxMTRkNTRjNzhkZWJhNGQ5N2VmYSIsInRhZyI6IiJ9"),
     *        )
     *    ),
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
    public function attendance(AttendanceRequest $request)
    {
        $this->authorize("attendance", Student::class);
        $data = $this->service->attendance($request);
        return $this->response($data);
    }

    /**
     * Summary of import
     * @param \App\Http\Requests\Student\StudentImportRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/students/import",
     *     tags={"Students"},
     *     summary="Import students from Excel file",
     *     description="Import student data by uploading an Excel (.csv,xls,xlsx) file.",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"file"},
     *                 @OA\Property(
     *                     property="file",
     *                     type="string",
     *                     format="binary",
     *                     description="Excel (.csv,xls,xlsx) file to import"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Import successful"),
     *             @OA\Property(property="data", type="array", @OA\Items())
     *         )
     *     )
     * )
     */
    public function import(StudentImportRequest $request)
    {
        $this->authorize('import',Student::class);
        Excel::import(new StudentsImport($this->service), $request->file('file'));
        $data = [];
        return $this->response($data);
    }
}
