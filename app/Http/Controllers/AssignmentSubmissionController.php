<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignmentSubmissionController extends Controller
{
    public function index($assignmentId)
    {
        $assignment = Assignment::with([
            'group.enrollments.student.person',
            'group.course',
            'topic',
            'lesson',
            'submissions.enrollment.student.person',
        ])->findOrFail($assignmentId);

        return view('assignment-submissions.index', compact('assignment'));
    }

    public function store(Request $request, $assignmentId)
    {
        $assignment = Assignment::with([
            'group.enrollments',
        ])->findOrFail($assignmentId);

        $data = $request->validate([
            'submissions' => ['required', 'array'],
            'submissions.*.submission_text' => ['nullable', 'string'],
            'submissions.*.submission_url' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($assignment, $data) {
            foreach ($data['submissions'] as $enrollmentId => $row) {
                $enrollment = $assignment->group->enrollments
                    ->firstWhere('enrollment_id', (int) $enrollmentId);

                if (!$enrollment) {
                    continue;
                }

                $text = trim($row['submission_text'] ?? '');
                $url = trim($row['submission_url'] ?? '');

                $status = ($text !== '' || $url !== '')
                    ? 'submitted'
                    : 'not_submitted';

                AssignmentSubmission::updateOrCreate(
                    [
                        'assignment_id' => $assignment->assignment_id,
                        'enrollment_id' => $enrollment->enrollment_id,
                    ],
                    [
                        'submitted_at' => $status === 'submitted' ? now() : null,
                        'submission_text' => $text !== '' ? $text : null,
                        'submission_url' => $url !== '' ? $url : null,
                        'submission_status' => $status,
                    ]
                );
            }
        });

        return redirect()
            ->route('assignment-submissions.index', $assignment->assignment_id)
            ->with('success', 'Сдачи по заданию сохранены.');
    }
}