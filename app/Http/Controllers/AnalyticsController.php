<?php

namespace App\Http\Controllers;

use App\Models\EducationalProgram;
use App\Models\ProgramCourse;
use App\Models\StudyGroup;
use App\Models\RegistrationApplication;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use App\Models\Certificate;
use App\Models\GroupStudentEnrollment;

class AnalyticsController extends Controller
{
    public function index()
    {
        $summary = [
            'programs' => EducationalProgram::count(),
            'courses' => ProgramCourse::count(),
            'groups' => StudyGroup::count(),
            'applications' => RegistrationApplication::count(),
            'students' => StudentProfile::count(),
            'teachers' => TeacherProfile::count(),
            'certificates' => Certificate::count(),
            'enrollments' => GroupStudentEnrollment::count(),
        ];

        $applicationsByStatus = RegistrationApplication::query()
            ->selectRaw('application_status, COUNT(*) as total')
            ->groupBy('application_status')
            ->orderBy('application_status')
            ->get();

        $groupsByStatus = StudyGroup::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        $coursesByApplications = ProgramCourse::withCount('applications')
            ->orderByDesc('applications_count')
            ->limit(10)
            ->get();

        $groupsByEnrollments = StudyGroup::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->limit(10)
            ->get();

        return view('analytics.index', compact(
            'summary',
            'applicationsByStatus',
            'groupsByStatus',
            'coursesByApplications',
            'groupsByEnrollments'
        ));
    }
}