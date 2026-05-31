<?php

namespace App\Http\Controllers;

use App\Models\ProgramCourse;
use App\Models\StudyGroup;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    private function directionCode(?string $direction): string
    {
        $direction = mb_strtolower(trim($direction ?? ''));

        return match (true) {
            str_contains($direction, 'информационные технологии') => 'ИТ',
            str_contains($direction, 'радиоэлектроника') => 'РТС',
            str_contains($direction, 'химические технологии') => 'ХИМ',
            str_contains($direction, 'гуманитарные науки') || str_contains($direction, 'предпринимательство') => 'ГУМ',
            default => 'ГР',
        };
    }

    private function generateGroupName(ProgramCourse $course): string
    {
        $course->loadMissing('educationalProgram');

        $direction = $course->educationalProgram->direction
            ?? $course->educationalProgram->program_name
            ?? null;

        $prefix = $this->directionCode($direction);

        $year = (int) now()->format('Y');
        $shortYear = substr((string) $year, -2);

        $existingCount = StudyGroup::query()
            ->where('group_name', 'like', $prefix . '-%-' . $shortYear)
            ->count();

        $groupNumber = $existingCount + 1;

        return sprintf('%s-%02d-%s', $prefix, $groupNumber, $shortYear);
    }
    public function index()
    {
        $groups = StudyGroup::with(['course.educationalProgram', 'enrollments', 'lessons'])
            ->orderBy('group_id')
            ->get();

        return view('groups.index', compact('groups'));
    }

    public function show($id)
    {
        $group = StudyGroup::with([
            'course.educationalProgram',
            'course.workingProgram',
            'enrollments.student.person',
            'enrollments.learningResult.certificate',
            'lessons.topic',
            'lessons.attendance',
            'lessons.assignments',
        ])->findOrFail($id);

        return view('groups.show', compact('group'));
    }

    public function createForCourse($courseId)
    {
        $course = ProgramCourse::findOrFail($courseId);

        return view('groups.create', compact('course'));
    }

    public function storeForCourse(Request $request, $courseId)
    {
        $course = ProgramCourse::findOrFail($courseId);

        $data = $request->validate([
            'max_students' => ['required', 'integer', 'min:1', 'max:1000'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        $data['course_id'] = $course->course_id;
        $data['group_name'] = $this->generateGroupName($course);


        $group = StudyGroup::create($data);

        return redirect()
            ->route('groups.show', $group->group_id)
            ->with('success', 'Учебная группа создана.');
    }
}
