@extends('layouts.app')

@section('title', 'Сдачи задания — ИАС ДТ «Альтаир»')
@section('page_title', 'Сдачи задания')
@section('page_subtitle', $assignment->assignment_title)

@section('content')
<div class="nav">
    <a href="{{ route('assignments.show', $assignment->assignment_id) }}">← К карточке задания</a>
</div>

<section class="card">
    <h2>Задание</h2>

    <div class="grid">
        <div class="field">
            <div class="label">Группа</div>
            <div class="value">{{ optional($assignment->group)->group_name ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Курс</div>
            <div class="value">{{ optional(optional($assignment->group)->course)->course_name ?? '—' }}</div>
        </div>
    </div>

    <div class="field">
        <div class="label">Тема</div>
        <div class="value">{{ optional($assignment->topic)->topic_title ?? '—' }}</div>
    </div>

    <div class="field">
        <div class="label">Занятие</div>
        <div class="value">
            @if($assignment->lesson)
            {{ \Carbon\Carbon::parse($assignment->lesson->lesson_date)->format('d.m.Y') }}
            {{ $assignment->lesson->start_time }}–{{ $assignment->lesson->end_time }}
            @else
            —
            @endif
        </div>
    </div>
</section>

<section class="card">
    <h2>Работы обучающихся</h2>

    @if($assignment->group->enrollments->count())
    <form method="POST" action="{{ route('assignment-submissions.store', $assignment->assignment_id) }}">
        @csrf

        <table>
            <thead>
                <tr>
                    <th>Обучающийся</th>
                    <th>Текст ответа</th>
                    <th>Ссылка на работу</th>
                    <th>Статус</th>
                    <th>Балл</th>
                    <th>Оценка</th>
                    <th>Комментарий преподавателя</th>
                    <th>Дата сдачи</th>
                    <th>Дата проверки</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assignment->group->enrollments as $enrollment)
                @php
                $person = optional(optional($enrollment->student)->person);
                $fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));

                $submission = $assignment->submissions
                ->firstWhere('enrollment_id', $enrollment->enrollment_id);

                $status = optional($submission)->submission_status ?? 'not_submitted';

                $statusLabels = [
                'not_submitted' => 'Не сдано',
                'submitted' => 'Сдано',
                'checked' => 'Проверено',
                'returned_for_revision' => 'На доработке',
                'accepted' => 'Принято',
                'rejected' => 'Отклонено',
                ];
                @endphp

                <tr>
                    <td>
                        @if(optional($enrollment->student)->student_id)
                        <a href="{{ route('students.show', $enrollment->student->student_id) }}">
                            {{ $fio ?: '—' }}
                        </a>
                        @else
                        {{ $fio ?: '—' }}
                        @endif
                    </td>

                    <td>
                        <textarea
                            name="submissions[{{ $enrollment->enrollment_id }}][submission_text]"
                            rows="3">{{ old('submissions.' . $enrollment->enrollment_id . '.submission_text', optional($submission)->submission_text) }}</textarea>
                    </td>

                    <td>
                        <input
                            type="text"
                            name="submissions[{{ $enrollment->enrollment_id }}][submission_url]"
                            value="{{ old('submissions.' . $enrollment->enrollment_id . '.submission_url', optional($submission)->submission_url) }}"
                            placeholder="https://...">
                    </td>

                    <td>
                        <select name="submissions[{{ $enrollment->enrollment_id }}][submission_status]" required>
                            @foreach([
                            'not_submitted' => 'Не сдано',
                            'submitted' => 'Сдано',
                            'checked' => 'Проверено',
                            'returned_for_revision' => 'На доработку',
                            'accepted' => 'Принято',
                            'rejected' => 'Отклонено',
                            ] as $value => $label)
                            <option value="{{ $value }}" @selected(old('submissions.' . $enrollment->enrollment_id . '.submission_status', $status) === $value)>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input
                            type="number"
                            step="0.01"
                            name="submissions[{{ $enrollment->enrollment_id }}][score]"
                            value="{{ old('submissions.' . $enrollment->enrollment_id . '.score', optional($submission)->score) }}"
                            min="0"
                            max="{{ $assignment->max_score ?? 1000 }}"
                            class="score-input"
                            data-enrollment-id="{{ $enrollment->enrollment_id }}">
                    </td>

                    <td>
                        <input
                            type="text"
                            name="submissions[{{ $enrollment->enrollment_id }}][grade]"
                            value="{{ old('submissions.' . $enrollment->enrollment_id . '.grade', optional($submission)->grade) }}"
                            placeholder="Автоматически"
                            maxlength="1"
                            pattern="[2-5]"
                            class="grade-input"
                            data-enrollment-id="{{ $enrollment->enrollment_id }}">
                    </td>

                    <td>
                        <textarea
                            name="submissions[{{ $enrollment->enrollment_id }}][feedback]"
                            rows="3"
                            placeholder="Комментарий преподавателя">{{ old('submissions.' . $enrollment->enrollment_id . '.feedback', optional($submission)->feedback) }}</textarea>
                    </td>

                    <td>
                        {{ optional($submission)->submitted_at
                                    ? \Carbon\Carbon::parse($submission->submitted_at)->format('d.m.Y H:i')
                                    : '—'
                                }}
                    </td>
                    <td>
                        {{ optional($submission)->checked_at
        ? \Carbon\Carbon::parse($submission->checked_at)->format('d.m.Y H:i')
        : '—'
    }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p>
            <button type="submit">Сохранить сдачи и проверку</button>
        </p>
    </form>
    @else
    <p class="empty">В группе нет зачисленных обучающихся.</p>
    @endif
</section>
<div
    id="grading-scale"
    data-grade-5-from="{{ $assignment->grade_5_from }}"
    data-grade-4-from="{{ $assignment->grade_4_from }}"
    data-grade-3-from="{{ $assignment->grade_3_from }}"></div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const gradingScaleElement = document.getElementById('grading-scale');

        const gradingScale = {
            grade5From: gradingScaleElement?.dataset.grade5From ?
                parseFloat(gradingScaleElement.dataset.grade5From) :
                null,
            grade4From: gradingScaleElement?.dataset.grade4From ?
                parseFloat(gradingScaleElement.dataset.grade4From) :
                null,
            grade3From: gradingScaleElement?.dataset.grade3From ?
                parseFloat(gradingScaleElement.dataset.grade3From) :
                null
        };

        function calculateGrade(score) {
            if (Number.isNaN(score)) {
                return '';
            }

            if (gradingScale.grade5From !== null && score >= gradingScale.grade5From) {
                return '5';
            }

            if (gradingScale.grade4From !== null && score >= gradingScale.grade4From) {
                return '4';
            }

            if (gradingScale.grade3From !== null && score >= gradingScale.grade3From) {
                return '3';
            }

            return '2';
        }

        document.querySelectorAll('.score-input').forEach(function(scoreInput) {
            scoreInput.addEventListener('input', function() {
                const enrollmentId = this.dataset.enrollmentId;
                const gradeInput = document.querySelector(`.grade-input[data-enrollment-id="${enrollmentId}"]`);

                if (!gradeInput) {
                    return;
                }

                const score = parseFloat(this.value);
                gradeInput.value = calculateGrade(score);
            });
        });
    });
</script>
@endsection