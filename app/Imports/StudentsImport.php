<?php

namespace App\Imports;

use App\Rules\OnlyEmailRule;
use App\Rules\OnlyLettersAndSpacesRule;
use App\Services\StudentService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;
use PhpOffice\PhpSpreadsheet\Shared\Date;


class StudentsImport implements
    ToCollection,
    WithHeadingRow,
    ShouldQueue,
    WithValidation,
    SkipsOnFailure,
    WithChunkReading,
    SkipsOnError
{
    use Importable, SkipsFailures, SkipsErrors;
    protected $studentService;
    public function __construct(StudentService $studentService)
    {
        $this->studentService = $studentService;
    }
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {
            $this->studentService->create($row->toArray());
        }
    }

    public function onError(\Throwable $e) {}

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            \Log::warning("Error row {$failure->row()}: " . implode(', ', $failure->errors()));
        }
    }

    public function prepareForValidation($row, $index)
    {
        foreach (['date_of_birth', 'enrollment_date', 'graduation_date'] as $field) {
            if (isset($row[$field])) {
                try {
                    if (is_numeric($row[$field])) {
                        $row[$field] = Date::excelToDateTimeObject($row[$field])->format('Y-m-d');
                    } else {
                        $row[$field] = Carbon::parse($row[$field])->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                }
            }
        }

        return $row;
    }

    public function rules(): array
    {
        return [
            '*.first_name' => ['required', 'string', 'max:255', new OnlyLettersAndSpacesRule],
            '*.last_name' => ['required', 'string', 'max:255', new OnlyLettersAndSpacesRule],
            '*.email' => ['required', 'email', 'unique:users,email', new OnlyEmailRule],
            '*.gender' => 'required|in:0,1,2',
            '*.date_of_birth' => 'required|date|before:today',
            '*.address' => 'nullable|string|max:255',
            '*.phone_number' => 'nullable|string|max:15',
            '*.enrollment_date' => 'required|date|date_format:Y-m-d|before_or_equal:today',
            '*.graduation_date' => 'required|date|date_format:Y-m-d|after:enrollment_date',
            '*.major_id' => 'nullable|exists:majors,id',
            '*.classes_id' => 'nullable|exists:classes,id',
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
