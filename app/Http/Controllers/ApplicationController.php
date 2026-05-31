<?php

namespace App\Http\Controllers;

use App\Models\RegistrationApplication;

class ApplicationController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $sort = $request->get('sort', 'processing');
        $direction = $request->get('direction', 'asc') === 'desc' ? 'desc' : 'asc';

        $query = RegistrationApplication::with([
            'student.person',
            'course.educationalProgram',
            'enrollment',
        ])
            ->leftJoin('program_course', 'registration_application.course_id', '=', 'program_course.course_id')
            ->leftJoin('educational_program', 'program_course.program_id', '=', 'educational_program.program_id')
            ->select('registration_application.*');

        if ($request->filled('status')) {
            $query->where('registration_application.application_status', $request->status);
        }

        if ($request->filled('course_id')) {
            $query->where('registration_application.course_id', $request->course_id);
        }

        if ($request->filled('program_id')) {
            $query->where('program_course.program_id', $request->program_id);
        }

        match ($sort) {
            'processing' => $query
                ->orderByRaw("
            CASE registration_application.application_status
                WHEN 'new' THEN 1
                WHEN 'under_review' THEN 2
                WHEN 'revision_required' THEN 3
                WHEN 'approved' THEN 4
                WHEN 'rejected' THEN 5
                WHEN 'withdrawn' THEN 6
                WHEN 'enrolled' THEN 7
                ELSE 8
            END
        ")
                ->orderBy('registration_application.application_id', 'asc'),

            'course' => $query->orderBy('program_course.course_name', $direction),

            'program' => $query->orderBy('educational_program.program_name', $direction),

            'status' => $query->orderBy('registration_application.application_status', $direction),

            'external_id' => $query->orderBy('registration_application.external_application_id', $direction),

            default => $query->orderBy('registration_application.application_id', $direction),
        };

        $applications = $query->get();

        return view('applications.index', compact('applications', 'sort', 'direction'));
    }

    public function show($id)
    {
        $application = RegistrationApplication::with([
            'student.person',
            'course.educationalProgram',
            'course.groups',
            'enrollment',
        ])->findOrFail($id);

        return view('applications.show', compact('application'));
    }
}
