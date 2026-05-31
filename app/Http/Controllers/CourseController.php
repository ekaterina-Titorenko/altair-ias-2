<?php

namespace App\Http\Controllers;

use App\Models\EducationalProgram;
use App\Models\ProgramCourse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    private function currentAcademicYear(): string
    {
        $now = now();
        $year = (int) $now->format('Y');
        $month = (int) $now->format('n');

        if ($month >= 6) {
            return $year . '/' . ($year + 1);
        }

        return ($year - 1) . '/' . $year;
    }
    
    public function index()
    {
        $courses = ProgramCourse::with(['educationalProgram', 'groups'])
            ->orderBy('course_id')
            ->get();

        return view('courses.index', compact('courses'));
    }

    public function show($id)
    {
        $course = ProgramCourse::with([
            'educationalProgram',
            'groups.enrollments.student.person',
            'applications.student.person',
        ])->findOrFail($id);

        return view('courses.show', compact('course'));
    }

    public function create()
    {
        $programs = EducationalProgram::orderBy('program_id')->get();

        return view('courses.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'program_id' => ['required', 'integer'],
            'course_name' => ['required', 'string', 'max:255'],
            'academic_year' => ['nullable', 'string', 'max:20'],
            'semester' => ['required', 'string', 'max:50'],
            'course_type' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', 'max:50'],
            'planned_hours' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);
        $data['academic_year'] = $this->currentAcademicYear();

        $course = ProgramCourse::create($data);

        return redirect()
            ->route('courses.show', $course->course_id)
            ->with('success', 'Курс создан.');
    }

    public function edit($id)
    {
        $course = ProgramCourse::findOrFail($id);
        $programs = EducationalProgram::orderBy('program_id')->get();

        return view('courses.edit', compact('course', 'programs'));
    }

    public function update(Request $request, $id)
    {
        $course = ProgramCourse::findOrFail($id);

        $data = $request->validate([
            'program_id' => ['required', 'integer'],
            'course_name' => ['required', 'string', 'max:255'],
            'academic_year' => ['nullable', 'string', 'max:20'],
            'semester' => ['nullable', 'string', 'max:50'],
            'course_type' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', 'max:50'],
            'planned_hours' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);
        unset($data['academic_year']);

        $course->update($data);

        return redirect()
            ->route('courses.show', $course->course_id)
            ->with('success', 'Курс обновлён.');
    }
}
