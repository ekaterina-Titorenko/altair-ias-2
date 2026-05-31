<?php

namespace App\Http\Controllers;

use App\Models\EducationalProgram;
use App\Models\ProgramCourse;
use App\Models\StudyGroup;
use App\Models\RegistrationApplication;
use App\Models\Certificate;

class DashboardController extends Controller
{
    public function index()
    {
        $programs = EducationalProgram::with(['courses.groups'])
            ->orderBy('program_id')
            ->get();

        $stats = [
            'programs_count' => EducationalProgram::count(),
            'courses_count' => ProgramCourse::count(),
            'groups_count' => StudyGroup::count(),
            'applications_count' => RegistrationApplication::count(),
            'certificates_count' => Certificate::count(),
        ];

        return view('dashboard', compact('programs', 'stats'));
    }
}