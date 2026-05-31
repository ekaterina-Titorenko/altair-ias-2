<?php

namespace App\Http\Controllers;

use App\Models\GroupStudentEnrollment;
use App\Models\RegistrationApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Attendance;

class EnrollmentController extends Controller
{
    public function createFromApplication($applicationId)
    {
        $application = RegistrationApplication::with([
            'student.person',
            'course.groups.enrollments',
            'enrollment',
        ])->findOrFail($applicationId);

        return view('enrollments.create-from-application', compact('application'));
    }

    public function storeFromApplication(Request $request, $applicationId)
    {
        $application = RegistrationApplication::with([
            'course.groups.enrollments',
            'enrollment',
        ])->findOrFail($applicationId);

        if ($application->enrollment) {
            return redirect()
                ->route('applications.show', $application->application_id)
                ->with('success', 'По этой заявке уже есть зачисление.');
        }

        $data = $request->validate([
            'group_id' => ['required', 'integer'],
        ]);

        $group = $application->course->groups
            ->firstWhere('group_id', (int) $data['group_id']);

        if (!$group) {
            return back()
                ->withErrors(['group_id' => 'Выбранная группа не относится к курсу заявки.'])
                ->withInput();
        }

        if ($group->status !== 'forming') {
            return back()
                ->withErrors(['group_id' => 'Зачисление возможно только в группу со статусом «Формируется».'])
                ->withInput();
        }

        if ($group->enrollments->count() >= (int) $group->max_students) {
            return back()
                ->withErrors(['group_id' => 'В выбранной группе нет свободных мест.'])
                ->withInput();
        }

        DB::transaction(function () use ($application, $group) {
            $enrollment = GroupStudentEnrollment::create([
                'group_id' => $group->group_id,
                'student_id' => $application->student_id,
                'application_id' => $application->application_id,
                'enrollment_status' => 'enrolled',
                'enrolled_at' => now(),
                'enrolled_by_user_id' => null,
            ]);

            $group->loadMissing('lessons');

            foreach ($group->lessons as $lesson) {
                Attendance::firstOrCreate(
                    [
                        'lesson_id' => $lesson->lesson_id,
                        'enrollment_id' => $enrollment->enrollment_id,
                    ],
                    [
                        'attendance_status' => 'absent',
                        'marked_by_user_id' => null,
                        'marked_at' => now(),
                        'comment' => null,
                    ]
                );
            }

            $application->update([
                'application_status' => 'enrolled',
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('groups.show', $group->group_id)
            ->with('success', 'Обучающийся зачислен в группу.');
    }

    public function bulkAutoEnroll(Request $request)
    {
        $data = $request->validate([
            'application_ids' => ['required', 'array'],
            'application_ids.*' => ['integer'],
        ]);

        $applications = RegistrationApplication::with([
            'course.groups.enrollments',
            'enrollment',
        ])
            ->whereIn('application_id', $data['application_ids'])
            ->get();

        $enrolledCount = 0;
        $skippedCount = 0;
        $noPlacesCount = 0;

        DB::transaction(function () use ($applications, &$enrolledCount, &$skippedCount, &$noPlacesCount) {
            foreach ($applications as $application) {
                if ($application->enrollment || $application->application_status === 'enrolled') {
                    $skippedCount++;
                    continue;
                }

                $targetGroup = null;

                foreach ($application->course->groups as $group) {
                    if ($group->status !== 'forming') {
                        continue;
                    }

                    $occupied = $group->enrollments->count();
                    $limit = (int) $group->max_students;

                    if ($occupied < $limit) {
                        $targetGroup = $group;
                        break;
                    }
                }

                if (!$targetGroup) {
                    $noPlacesCount++;
                    continue;
                }

                $enrollment = GroupStudentEnrollment::create([
                    'group_id' => $targetGroup->group_id,
                    'student_id' => $application->student_id,
                    'application_id' => $application->application_id,
                    'enrollment_status' => 'enrolled',
                    'enrolled_at' => now(),
                    'enrolled_by_user_id' => null,
                ]);

                $targetGroup->loadMissing('lessons');

                foreach ($targetGroup->lessons as $lesson) {
                    Attendance::firstOrCreate(
                        [
                            'lesson_id' => $lesson->lesson_id,
                            'enrollment_id' => $enrollment->enrollment_id,
                        ],
                        [
                            'attendance_status' => 'absent',
                            'marked_by_user_id' => null,
                            'marked_at' => now(),
                            'comment' => null,
                        ]
                    );
                }

                $application->update([
                    'application_status' => 'enrolled',
                    'updated_at' => now(),
                ]);

                $enrolledCount++;
            }
        });

        return redirect()
            ->route('applications.index')
            ->with(
                'success',
                "Массовое зачисление выполнено. Зачислено: {$enrolledCount}. Пропущено: {$skippedCount}. Без свободных мест: {$noPlacesCount}."
            );
    }

    public function bulkUpdateStatus(Request $request)
    {
        $data = $request->validate([
            'application_ids' => ['required', 'array'],
            'application_ids.*' => ['integer'],
            'status' => ['required', 'in:new,under_review,approved,rejected,withdrawn,enrolled,revision_required'],
        ]);

        $updatedCount = RegistrationApplication::query()
            ->whereIn('application_id', $data['application_ids'])
            ->update([
                'application_status' => $data['status'],
                'updated_at' => now(),
            ]);

        $labels = [
            'new' => 'Новая',
            'under_review' => 'На рассмотрении',
            'approved' => 'Одобрена',
            'rejected' => 'Отклонена',
            'withdrawn' => 'Отозвана',
            'enrolled' => 'Зачислена',
            'revision_required' => 'Требует доработки',
        ];

        return redirect()
            ->route('applications.index')
            ->with('success', 'Статус обновлён: ' . ($labels[$data['status']] ?? $data['status']) . '. Заявок: ' . $updatedCount . '.');
    }
}
