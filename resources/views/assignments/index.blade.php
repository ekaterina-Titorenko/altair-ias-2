@extends('layouts.app')

@section('title', 'Задания — ИАС ДТ «Альтаир»')
@section('page_title', 'Задания группы')
@section('page_subtitle', $group->group_name ?? 'Учебная группа')

@section('content')
<div class="nav">
    <a href="{{ route('groups.show', $group->group_id) }}">← К карточке группы</a>
</div>
@if($selectedLesson)
<section class="card">
    <h2>Фильтр по занятию</h2>

    <div class="field">
        <div class="label">Занятие</div>
        <div class="value">
            {{ \Carbon\Carbon::parse($selectedLesson->lesson_date)->format('d.m.Y') }}
            {{ $selectedLesson->start_time }}–{{ $selectedLesson->end_time }}
            @if($selectedLesson->topic)
            — {{ $selectedLesson->topic->topic_title }}
            @endif
        </div>
    </div>

    <p>
        <a href="{{ route('assignments.index', $group->group_id) }}">Показать все задания группы</a>
    </p>
</section>
@endif

<section class="card">
    <h2>Группа</h2>

    <div class="grid">
        <div class="field">
            <div class="label">Группа</div>
            <div class="value">{{ $group->group_name ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Курс</div>
            <div class="value">{{ optional($group->course)->course_name ?? '—' }}</div>
        </div>
    </div>

    <p>
        <a href="{{ route('assignments.create', array_filter([
                'groupId' => $group->group_id,
                'lesson_id' => request('lesson_id'),
            ])) }}">+ Добавить задание</a>
    </p>
</section>

<section class="card">
    <h2>Список заданий</h2>

    @if($group->assignments->count())
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Занятие</th>
                <th>Тема</th>
                <th>Задание</th>
                <th>Тип</th>
                <th>Макс. балл</th>
                <th>Срок сдачи</th>
                <th>Обязательное</th>
                <th>Сдано</th>
            </tr>
        </thead>
        <tbody>
            @foreach($group->assignments as $assignment)
            <tr class="clickable-row" data-href="{{ route('assignments.show', $assignment->assignment_id) }}">
                <td>{{ $assignment->assignment_id }}</td>
                <td>
                    @if($assignment->lesson)
                    {{ \Carbon\Carbon::parse($assignment->lesson->lesson_date)->format('d.m.Y') }}
                    {{ $assignment->lesson->start_time }}–{{ $assignment->lesson->end_time }}
                    @else
                    —
                    @endif
                </td>
                <td>{{ optional($assignment->topic)->topic_title ?? '—' }}</td>
                <td><strong>{{ $assignment->assignment_title }}</strong></td>
                <td>
                    {{ [
                                'homework' => 'Домашняя работа',
                                'classwork' => 'Работа на занятии',
                                'test' => 'Тест',
                                'project' => 'Проект',
                                'final_work' => 'Итоговая работа',
                            ][$assignment->assignment_type] ?? $assignment->assignment_type }}
                </td>
                <td>{{ $assignment->max_score ?? '—' }}</td>
                <td>{{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('d.m.Y H:i') : '—' }}</td>
                <td>{{ $assignment->is_required ? 'Да' : 'Нет' }}</td>
                <td>
                    <a href="{{ route('assignment-submissions.index', $assignment->assignment_id) }}">
                        {{ $assignment->submissions->where('submission_status', 'submitted')->count() }}
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        document.querySelectorAll('.clickable-row').forEach(function(row) {
            row.addEventListener('click', function(event) {
                if (
                    event.target.closest('a') ||
                    event.target.closest('button') ||
                    event.target.closest('input') ||
                    event.target.closest('select')
                ) {
                    return;
                }

                window.location = row.dataset.href;
            });
        });
    </script>
    @else
    <p class="empty">Задания по группе пока не созданы.</p>
    @endif
</section>
@endsection