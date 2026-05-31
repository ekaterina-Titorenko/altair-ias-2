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
                        <th>Дата сдачи</th>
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
                                    rows="3"
                                >{{ old('submissions.' . $enrollment->enrollment_id . '.submission_text', optional($submission)->submission_text) }}</textarea>
                            </td>

                            <td>
                                <input
                                    type="text"
                                    name="submissions[{{ $enrollment->enrollment_id }}][submission_url]"
                                    value="{{ old('submissions.' . $enrollment->enrollment_id . '.submission_url', optional($submission)->submission_url) }}"
                                    placeholder="https://..."
                                >
                            </td>

                            <td>
                                <span class="status">{{ $statusLabels[$status] ?? $status }}</span>
                            </td>

                            <td>
                                {{ optional($submission)->submitted_at
                                    ? \Carbon\Carbon::parse($submission->submitted_at)->format('d.m.Y H:i')
                                    : '—'
                                }}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <p>
                    <button type="submit">Сохранить сдачи</button>
                </p>
            </form>
        @else
            <p class="empty">В группе нет зачисленных обучающихся.</p>
        @endif
    </section>
@endsection