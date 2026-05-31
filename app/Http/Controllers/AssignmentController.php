<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\StudyGroup;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(\Illuminate\Http\Request $request, $groupId)
    {
        $group = StudyGroup::with([
            'course.workingProgram.topics',
            'assignments.topic',
            'assignments.lesson',
            'lessons.topic',
            'assignments.submissions',
        ])->findOrFail($groupId);

        if ($request->filled('lesson_id')) {
            $group->setRelation(
                'assignments',
                $group->assignments
                    ->where('lesson_id', (int) $request->lesson_id)
                    ->values()
            );
        }

        $selectedLesson = null;

        if ($request->filled('lesson_id')) {
            $selectedLesson = $group->lessons
                ->firstWhere('lesson_id', (int) $request->lesson_id);
        }

        return view('assignments.index', compact('group', 'selectedLesson'));
    }

    public function create(\Illuminate\Http\Request $request, $groupId)
    {
        $group = StudyGroup::with([
            'course.workingProgram.topics',
            'lessons.topic',
        ])->findOrFail($groupId);

        $topics = optional(optional($group->course)->workingProgram)->topics ?? collect();

        $selectedLessonId = $request->get('lesson_id');

        return view('assignments.create', compact('group', 'topics', 'selectedLessonId'));
    }

    public function store(Request $request, $groupId)
    {
        $group = StudyGroup::with([
            'course.workingProgram.topics',
            'lessons',
        ])->findOrFail($groupId);

        $data = $request->validate([
            'lesson_id' => ['nullable', 'integer'],
            'topic_id' => ['nullable', 'integer'],
            'assignment_title' => ['required', 'string', 'max:255'],
            'assignment_type' => ['required', 'in:homework,classwork,test,project,final_work'],
            'description' => ['nullable', 'string'],
            'max_score' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'grade_5_from' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'grade_4_from' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'grade_3_from' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'due_date' => ['nullable', 'date_format:d.m.Y H:i'],
            'is_required' => ['nullable', 'boolean'],
        ]);

        if (!empty($data['lesson_id'])) {
            $lesson = $group->lessons->firstWhere('lesson_id', (int) $data['lesson_id']);

            if (!$lesson) {
                return back()
                    ->withErrors(['lesson_id' => 'Выбранное занятие не относится к этой группе.'])
                    ->withInput();
            }

            if (empty($data['topic_id']) && $lesson->topic_id) {
                $data['topic_id'] = $lesson->topic_id;
            }
        }

        if (!empty($data['topic_id'])) {
            $topicExists = optional(optional($group->course)->workingProgram)->topics
                ?->firstWhere('topic_id', (int) $data['topic_id']);

            if (!$topicExists) {
                return back()
                    ->withErrors(['topic_id' => 'Выбранная тема не относится к КТП курса этой группы.'])
                    ->withInput();
            }
        }

        if (!empty($data['due_date'])) {
            $data['due_date'] = \Carbon\Carbon::createFromFormat('d.m.Y H:i', $data['due_date']);
        }

        $data['group_id'] = $group->group_id;
        $data['is_required'] = $request->boolean('is_required');
        $data['created_by_user_id'] = null;
        $data['created_at'] = now();

        $data = $this->applyDefaultGradingScale($data);
        $assignment = Assignment::create($data);

        return redirect()
            ->route('assignments.show', $assignment->assignment_id)
            ->with('success', 'Задание создано.');
    }

    public function show($assignmentId)
    {
        $assignment = Assignment::with([
            'group.course',
            'topic',
            'lesson',
        ])->findOrFail($assignmentId);

        return view('assignments.show', compact('assignment'));
    }

    public function edit($assignmentId)
    {
        $assignment = Assignment::with([
            'group.course.workingProgram.topics',
            'group.lessons.topic',
        ])->findOrFail($assignmentId);

        $group = $assignment->group;
        $topics = optional(optional($group->course)->workingProgram)->topics ?? collect();

        return view('assignments.edit', compact('assignment', 'group', 'topics'));
    }

    public function update(Request $request, $assignmentId)
    {
        $assignment = Assignment::with([
            'group.course.workingProgram.topics',
            'group.lessons',
        ])->findOrFail($assignmentId);

        $group = $assignment->group;

        $data = $request->validate([
            'lesson_id' => ['nullable', 'integer'],
            'topic_id' => ['nullable', 'integer'],
            'assignment_title' => ['required', 'string', 'max:255'],
            'assignment_type' => ['required', 'in:homework,classwork,test,project,final_work'],
            'description' => ['nullable', 'string'],
            'max_score' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'due_date' => ['nullable', 'date_format:d.m.Y H:i'],
            'is_required' => ['nullable', 'boolean'],
        ]);

        if (!empty($data['lesson_id'])) {
            $lesson = $group->lessons->firstWhere('lesson_id', (int) $data['lesson_id']);

            if (!$lesson) {
                return back()
                    ->withErrors(['lesson_id' => 'Выбранное занятие не относится к этой группе.'])
                    ->withInput();
            }

            if (empty($data['topic_id']) && $lesson->topic_id) {
                $data['topic_id'] = $lesson->topic_id;
            }
        }

        if (!empty($data['topic_id'])) {
            $topicExists = optional(optional($group->course)->workingProgram)->topics
                ?->firstWhere('topic_id', (int) $data['topic_id']);

            if (!$topicExists) {
                return back()
                    ->withErrors(['topic_id' => 'Выбранная тема не относится к КТП курса этой группы.'])
                    ->withInput();
            }
        }

        if (!empty($data['due_date'])) {
            $data['due_date'] = \Carbon\Carbon::createFromFormat('d.m.Y H:i', $data['due_date']);
        }

        $data['is_required'] = $request->boolean('is_required');

        $data = $this->applyDefaultGradingScale($data);
        $assignment->update($data);

        return redirect()
            ->route('assignments.show', $assignment->assignment_id)
            ->with('success', 'Задание обновлено.');
    }

    public function destroy($assignmentId)
    {
        $assignment = Assignment::findOrFail($assignmentId);
        $groupId = $assignment->group_id;

        $assignment->delete();

        return redirect()
            ->route('assignments.index', $groupId)
            ->with('success', 'Задание удалено.');
    }

    private function applyDefaultGradingScale(array $data): array
    {
        $maxScore = isset($data['max_score']) ? (float) $data['max_score'] : 0;

        if ($maxScore <= 0) {
            $data['grade_5_from'] = null;
            $data['grade_4_from'] = null;
            $data['grade_3_from'] = null;

            return $data;
        }

        $data['grade_5_from'] = $data['grade_5_from'] ?? round($maxScore * 0.85, 2);
        $data['grade_4_from'] = $data['grade_4_from'] ?? round($maxScore * 0.70, 2);
        $data['grade_3_from'] = $data['grade_3_from'] ?? round($maxScore * 0.50, 2);

        return $data;
    }
}
