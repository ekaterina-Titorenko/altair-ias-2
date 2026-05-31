<?php

namespace App\Http\Controllers;

use App\Models\TeacherProfile;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = TeacherProfile::with(['person', 'groupAssignments.group.course'])
            ->orderBy('teacher_id')
            ->get();

        return view('teachers.index', compact('teachers'));
    }

    public function show($id)
    {
        $teacher = TeacherProfile::with([
            'person',
            'groupAssignments.group.course.educationalProgram',
            'groupAssignments.group.enrollments',
            'groupAssignments.group.lessons',
        ])->findOrFail($id);

        return view('teachers.show', compact('teacher'));
    }
}