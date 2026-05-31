<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function show($lessonId)
    {
        $lesson = Lesson::with([
            'group.course',
            'group.enrollments.student.person',
            'attendance.enrollment.student.person',
            'topic',
        ])->findOrFail($lessonId);

        return view('attendance.show', compact('lesson'));
    }

    public function store(Request $request, $lessonId)
    {
        $lesson = Lesson::with('group.enrollments')->findOrFail($lessonId);

        $data = $request->validate([
            'attendance' => ['required', 'array'],
            'attendance.*.status' => ['required', 'in:present,absent,excused,late'],
            'attendance.*.comment' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($lesson, $data) {
            foreach ($data['attendance'] as $enrollmentId => $row) {
                $enrollment = $lesson->group->enrollments
                    ->firstWhere('enrollment_id', (int) $enrollmentId);

                if (!$enrollment) {
                    continue;
                }

                Attendance::updateOrCreate(
                    [
                        'lesson_id' => $lesson->lesson_id,
                        'enrollment_id' => $enrollment->enrollment_id,
                    ],
                    [
                        'attendance_status' => $row['status'],
                        'comment' => $row['comment'] ?? null,
                        'marked_by_user_id' => null,
                        'marked_at' => now(),
                    ]
                );
            }
        });

        return redirect()
            ->route('attendance.show', $lesson->lesson_id)
            ->with('success', 'Посещаемость сохранена.');
    }

    public function saveOne(Request $request, $lessonId, $enrollmentId)
    {
        $lesson = Lesson::with('group.enrollments')->findOrFail($lessonId);

        $enrollment = $lesson->group->enrollments
            ->firstWhere('enrollment_id', (int) $enrollmentId);

        if (!$enrollment) {
            abort(404);
        }

        $data = $request->validate([
            'status' => ['required', 'in:present,absent,excused,late'],
            'comment' => ['nullable', 'string'],
        ]);

        Attendance::updateOrCreate(
            [
                'lesson_id' => $lesson->lesson_id,
                'enrollment_id' => $enrollment->enrollment_id,
            ],
            [
                'attendance_status' => $data['status'],
                'comment' => $data['comment'] ?? null,
                'marked_by_user_id' => null,
                'marked_at' => now(),
            ]
        );

        return response()->json([
            'ok' => true,
            'message' => 'Сохранено',
        ]);
    }
}
