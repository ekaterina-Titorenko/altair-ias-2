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
            'submissions.*.submission_status' => ['required', 'in:not_submitted,submitted,checked,returned_for_revision,accepted,rejected'],
            'submissions.*.score' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'submissions.*.grade' => ['nullable', 'string', 'max:50'],
            'submissions.*.feedback' => ['nullable', 'string'],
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

                $status = $row['submission_status'];

                if ($text === '' && $url === '') {
                    $status = 'not_submitted';
                }

                $checkedStatuses = ['checked', 'returned_for_revision', 'accepted', 'rejected'];
                $isChecked = in_array($status, $checkedStatuses, true);

                AssignmentSubmission::updateOrCreate(
                    [
                        'submitted_at' => ($text !== '' || $url !== '') ? now() : null,
                        'submission_text' => $text !== '' ? $text : null,
                        'submission_url' => $url !== '' ? $url : null,
                        'submission_status' => $status,
                        'score' => $row['score'] ?? null,
                        'grade' => $row['grade'] ?? null,
                        'feedback' => $row['feedback'] ?? null,
                        'checked_by_teacher_id' => null,
                        'checked_at' => $isChecked ? now() : null,
                    ]
                );
            }
        });

        return redirect()
            ->route('assignment-submissions.index', $assignment->assignment_id)
            ->with('success', 'Сдачи по заданию сохранены.');
    }
}
