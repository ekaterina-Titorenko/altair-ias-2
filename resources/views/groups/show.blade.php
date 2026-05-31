@extends('layouts.app')

@section('title', ($group->group_name ?? 'Группа') . ' — ИАС ДТ «Альтаир»')
@section('page_title', $group->group_name ?? 'Группа без названия')
@section('page_subtitle', 'Карточка учебной группы')

@section('content')
<div class="nav">
    <a href="{{ route('groups.index') }}">← К списку групп</a>
</div>
<p>
    <a href="{{ route('lessons.createForGroup', $group->group_id) }}">+ Добавить занятие</a>
</p>

<p>
    <a href="{{ route('assignments.index', $group->group_id) }}">Задания группы</a>
</p>

<div class="grid">
    <section class="card">
        <h2>Основные сведения</h2>

        <div class="field">
            <div class="label">ID группы</div>
            <div class="value">{{ $group->group_id }}</div>
        </div>

        <div class="field">
            <div class="label">Курс</div>
            <div class="value">{{ optional($group->course)->course_name ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Образовательная программа</div>
            <div class="value">{{ optional(optional($group->course)->educationalProgram)->program_name ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Статус</div>
            <div class="value"><span class="status">{{ $group->status ?? '—' }}</span></div>
        </div>

        <div class="field">
            <div class="label">Лимит обучающихся</div>
            <div class="value">{{ $group->max_students ?? '—' }}</div>
        </div>
    </section>

    <section class="card">
        <h2>Показатели группы</h2>
        @php
        $plannedAcademicHours = optional(optional($group->course)->workingProgram)->total_hours
        ?? optional($group->course)->planned_hours
        ?? 0;

        $totalLessonMinutes = $group->lessons->sum(function ($lesson) {
        if (!$lesson->start_time || !$lesson->end_time) {
        return 0;
        }

        $start = \Carbon\Carbon::parse($lesson->start_time);
        $end = \Carbon\Carbon::parse($lesson->end_time);

        return max(0, $start->diffInMinutes($end));
        });

        $scheduledAcademicHours = round($totalLessonMinutes / 45, 2);
        $hoursDifference = round($plannedAcademicHours - $scheduledAcademicHours, 2);
        @endphp

        <section class="card">
            <h2>Контроль расписания по академическим часам</h2>

            <div class="grid">
                <div class="field">
                    <div class="label">Плановый объём по РПД/курсу</div>
                    <div class="value">{{ $plannedAcademicHours }} ак. ч.</div>
                </div>

                <div class="field">
                    <div class="label">Запланировано в расписании</div>
                    <div class="value">{{ $scheduledAcademicHours }} ак. ч.</div>
                </div>
            </div>

            @if($plannedAcademicHours == 0)
            <div class="error">Плановый объём курса или РПД не задан.</div>
            @elseif($hoursDifference == 0)
            <div class="alert">Расписание полностью соответствует плановому объёму РПД/курса.</div>
            @elseif($hoursDifference > 0)
            <div class="error">В расписании не хватает {{ $hoursDifference }} ак. ч.</div>
            @else
            <div class="error">Расписание превышает плановый объём на {{ abs($hoursDifference) }} ак. ч.</div>
            @endif
        </section>

        <div class="field">
            <div class="label">Зачислено</div>
            <div class="value">{{ $group->enrollments->count() }}</div>
        </div>

        <div class="field">
            <div class="label">Количество занятий</div>
            <div class="value">{{ $group->lessons->count() }}</div>
        </div>

        <div class="field">
            <div class="label">Завершили обучение</div>
            <div class="value">
                {{ $group->enrollments->filter(fn($e) => optional($e->learningResult)->final_status === 'completed')->count() }}
            </div>
        </div>

        <div class="field">
            <div class="label">Сертификатов выдано</div>
            <div class="value">
                {{ $group->enrollments->filter(fn($e) => optional(optional($e->learningResult)->certificate)->certificate_id)->count() }}
            </div>
        </div>
    </section>
</div>

<section class="card">
    <h2>Состав обучающихся</h2>

    @if($group->enrollments->count())
    <table>
        <thead>
            <tr>
                <th>ID зачисления</th>
                <th>Обучающийся</th>
                <th>Статус зачисления</th>
                <th>Итоговый статус</th>
                <th>Оценка</th>
                <th>Сертификат</th>
            </tr>
        </thead>
        <tbody>
            @foreach($group->enrollments as $enrollment)
            @php
            $person = optional(optional($enrollment->student)->person);
            $result = $enrollment->learningResult;
            $certificate = optional($result)->certificate;
            $fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));
            @endphp
            <tr>
                <td>{{ $enrollment->enrollment_id }}</td>
                <td>
                    @if(optional($enrollment->student)->student_id)
                    <a href="{{ route('students.show', $enrollment->student->student_id) }}">
                        {{ $fio ?: '—' }}
                    </a>
                    @else
                    {{ $fio ?: '—' }}
                    @endif
                </td>
                <td><span class="status">{{ $enrollment->enrollment_status ?? '—' }}</span></td>
                <td><span class="status">{{ optional($result)->final_status ?? '—' }}</span></td>
                <td>{{ optional($result)->final_grade ?? '—' }}</td>
                <td>
                    @if($certificate)
                    <a href="{{ route('certificates.show', $certificate->certificate_id) }}">
                        {{ $certificate->certificate_number ?? 'выдан' }}
                    </a>
                    @else
                    —
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="empty">В группе пока нет зачисленных обучающихся.</p>
    @endif
</section>

<section class="card">
    <h2>Занятия группы</h2>

    @if($group->lessons->count())
    <table>
        <thead>
            <tr>
                <th>ID занятия</th>
                <th>Дата</th>
                <th>Время</th>
                <th>Тема</th>
                <th>Формат</th>
                <th>Статус</th>
                <th>Заданий</th>
                <th>Отметок посещаемости</th>
                <th>Посещаемость</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($group->lessons as $lesson)
            <tr>
                <td>{{ $lesson->lesson_id }}</td>
                <td>{{ $lesson->lesson_date ? \Carbon\Carbon::parse($lesson->lesson_date)->format('d.m.Y') : '—' }}</td>
                <td>{{ $lesson->start_time ?? '—' }} — {{ $lesson->end_time ?? '—' }}</td>
                <td>{{ optional($lesson->topic)->topic_title ?? 'Без темы КТП' }}</td>
                <td>
                    {{ [
            'offline' => 'Очно',
            'online' => 'Онлайн',
            'hybrid' => 'Смешанный формат',
        ][$lesson->lesson_format] ?? ($lesson->lesson_format ?? '—') }}
                </td>
                <td>
                    <span class="status">
                        {{ [
                'planned' => 'Запланировано',
                'completed' => 'Проведено',
                'cancelled' => 'Отменено',
                'rescheduled' => 'Перенесено',
            ][$lesson->lesson_status] ?? ($lesson->lesson_status ?? '—') }}
                    </span>
                </td>
                <td>
                    @if($lesson->assignments->count())
                    <a href="{{ route('assignments.index', [
            'groupId' => $group->group_id,
            'lesson_id' => $lesson->lesson_id,
        ]) }}">
                        {{ $lesson->assignments->count() }}
                    </a>
                    @else
                    <a href="{{ route('assignments.create', [
            'groupId' => $group->group_id,
            'lesson_id' => $lesson->lesson_id,
        ]) }}">
                        + добавить
                    </a>
                    @endif
                </td>
                <td>{{ $lesson->attendance->count() }}</td>
                <td>
                    <form method="POST" action="{{ route('lessons.destroy', $lesson->lesson_id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Удалить</button>
                    </form>
                </td>
                <td>
                    <a href="{{ route('attendance.show', $lesson->lesson_id) }}">Журнал</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="empty">Занятия по группе пока отсутствуют.</p>
    @endif
</section>
@endsection