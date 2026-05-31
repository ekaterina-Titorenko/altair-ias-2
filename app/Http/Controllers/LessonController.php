<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\StudyGroup;
use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;

class LessonController extends Controller
{
    public function createForGroup($groupId)
    {
        $group = StudyGroup::with([
            'course.workingProgram.topics',
            'course.educationalProgram',
        ])->findOrFail($groupId);

        $topics = optional(optional($group->course)->workingProgram)->topics ?? collect();

        return view('lessons.create', compact('group', 'topics'));
    }

    public function storeForGroup(Request $request, $groupId)
    {
        $group = StudyGroup::with('course.workingProgram.topics')->findOrFail($groupId);

        $data = $request->validate([
            'topic_id' => ['nullable', 'integer'],
            'lesson_date' => ['required', 'date_format:d.m.Y'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'lesson_format' => ['required', 'in:offline,online,hybrid'],
            'online_url' => ['nullable', 'string', 'max:255'],
            'lesson_status' => ['required', 'in:planned,completed,cancelled,rescheduled'],
        ]);

        $data['lesson_date'] = \Carbon\Carbon::createFromFormat('d.m.Y', $data['lesson_date'])->format('Y-m-d');
        $data['group_id'] = $group->group_id;
        $data['created_at'] = now();

        if ($data['lesson_format'] === 'online' && empty($data['online_url'])) {
            return back()
                ->withErrors(['online_url' => 'Для онлайн-занятия необходимо указать ссылку.'])
                ->withInput();
        }

        $start = \Carbon\Carbon::parse($data['start_time']);
        $end = \Carbon\Carbon::parse($data['end_time']);
        $durationMinutes = $start->diffInMinutes($end);


        DB::transaction(function () use ($data, $group) {
            $lesson = Lesson::create($data);

            $group->loadMissing('enrollments');

            foreach ($group->enrollments as $enrollment) {
                Attendance::create([
                    'lesson_id' => $lesson->lesson_id,
                    'enrollment_id' => $enrollment->enrollment_id,
                    'attendance_status' => 'absent',
                    'marked_by_user_id' => null,
                    'marked_at' => now(),
                    'comment' => null,
                ]);
            }
        });

        return redirect()
            ->route('groups.show', $group->group_id)
            ->with('success', 'Занятие добавлено в расписание. По обучающимся проставлено отсутствие по умолчанию.');
    }

    public function destroy($lessonId)
    {
        $lesson = Lesson::findOrFail($lessonId);
        $groupId = $lesson->group_id;

        $lesson->delete();

        return redirect()
            ->route('groups.show', $groupId)
            ->with('success', 'Занятие удалено из расписания.');
    }
}
