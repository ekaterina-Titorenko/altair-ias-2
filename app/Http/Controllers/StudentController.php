<?php

namespace App\Http\Controllers;

use App\Models\StudentProfile;

class StudentController extends Controller
{
    public function index()
    {
        $students = StudentProfile::with(['person', 'applications.course', 'enrollments.group.course'])
            ->orderBy('student_id')
            ->get();

        return view('students.index', compact('students'));
    }

    public function show($id)
    {
        $student = StudentProfile::with([
            'person',
            'applications.course.educationalProgram',
            'enrollments.group.course.educationalProgram',
            'enrollments.learningResult.certificate',
            'enrollments.attendance.lesson',
        ])->findOrFail($id);

        return view('students.show', compact('student'));
    }
}