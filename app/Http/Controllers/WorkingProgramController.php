<?php

namespace App\Http\Controllers;

use App\Models\ProgramCourse;
use App\Models\WorkingProgram;
use App\Models\WorkingProgramTopic;
use Illuminate\Http\Request;

class WorkingProgramController extends Controller
{
    public function show($courseId)
    {
        $course = ProgramCourse::with(['educationalProgram', 'workingProgram.topics'])
            ->findOrFail($courseId);

        return view('working-programs.show', compact('course'));
    }

    public function store(Request $request, $courseId)
    {
        $course = ProgramCourse::findOrFail($courseId);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'goal' => ['nullable', 'string'],
            'expected_results' => ['nullable', 'string'],
        ]);

        $data['course_id'] = $course->course_id;
        $data['total_hours'] = $course->planned_hours;
        $data['status'] = 'draft';
        $data['created_at'] = now();

        $workingProgram = WorkingProgram::create($data);

        return redirect()
            ->route('working-programs.show', $course->course_id)
            ->with('success', 'Рабочая программа создана.');
    }

    public function update(Request $request, $courseId)
    {
        $course = ProgramCourse::with('workingProgram')->findOrFail($courseId);
        $workingProgram = $course->workingProgram;

        if (!$workingProgram) {
            abort(404);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'goal' => ['nullable', 'string'],
            'expected_results' => ['nullable', 'string'],
        ]);

        $data['total_hours'] = $course->planned_hours;
        $data['updated_at'] = now();

        $workingProgram->update($data);

        return redirect()
            ->route('working-programs.show', $course->course_id)
            ->with('success', 'Рабочая программа обновлена.');
    }

    public function storeTopic(Request $request, $courseId)
    {
        $course = ProgramCourse::with('workingProgram.topics')->findOrFail($courseId);
        $workingProgram = $course->workingProgram;

        if (!$workingProgram) {
            abort(404);
        }

        $data = $request->validate([
            'topic_title' => ['required', 'string', 'max:255'],
            'subject_area' => ['nullable', 'string', 'max:255'],
            'topic_description' => ['nullable', 'string'],
            'theory_hours' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'practice_hours' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ]);

        $theory = (int) ($data['theory_hours'] ?? 0);
        $practice = (int) ($data['practice_hours'] ?? 0);

        $data['planned_hours'] = $theory + $practice;

        if ($data['planned_hours'] <= 0) {
            return back()
                ->withErrors(['planned_hours' => 'Сумма теоретических и практических часов должна быть больше 0.'])
                ->withInput();
        }

        $data['working_program_id'] = $workingProgram->working_program_id;
        $data['topic_order'] = $workingProgram->topics()->count() + 1;

        WorkingProgramTopic::create($data);

        return redirect()
            ->route('working-programs.show', $course->course_id)
            ->with('success', 'Тема добавлена.');
    }

    public function deleteTopic($courseId, $topicId)
    {
        $course = ProgramCourse::findOrFail($courseId);

        $topic = WorkingProgramTopic::query()
            ->where('topic_id', $topicId)
            ->firstOrFail();

        $topic->delete();

        return redirect()
            ->route('working-programs.show', $course->course_id)
            ->with('success', 'Тема удалена.');
    }
}