@extends('layouts.app')

@section('title', 'Задание — ИАС ДТ «Альтаир»')
@section('page_title', $assignment->assignment_title)
@section('page_subtitle', 'Карточка задания')

@section('content')
<div class="nav">
    <a href="{{ route('assignments.index', $assignment->group_id) }}">← К заданиям группы</a>
</div>

<p>
    <a href="{{ route('assignments.edit', $assignment->assignment_id) }}">Редактировать задание</a>
</p>
<p>
    <a href="{{ route('assignment-submissions.index', $assignment->assignment_id) }}">Сдачи обучающихся</a>
</p>

<section class="card">
    <h2>Основные сведения</h2>

    <div class="grid">
        <div class="field">
            <div class="label">Группа</div>
            <div class="value">
                <a href="{{ route('groups.show', $assignment->group_id) }}">
                    {{ optional($assignment->group)->group_name ?? '—' }}
                </a>
            </div>
        </div>

        <div class="field">
            <div class="label">Курс</div>
            <div class="value">{{ optional(optional($assignment->group)->course)->course_name ?? '—' }}</div>
        </div>
    </div>

    <div class="field">
        <div class="label">Тип задания</div>
        <div class="value">
            {{ [
                    'homework' => 'Домашняя работа',
                    'classwork' => 'Работа на занятии',
                    'test' => 'Тест',
                    'project' => 'Проект',
                    'final_work' => 'Итоговая работа',
                ][$assignment->assignment_type] ?? $assignment->assignment_type }}
        </div>
    </div>

    <div class="field">
        <div class="label">Тема КТП</div>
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

    <div class="field">
        <div class="label">Описание</div>
        <div class="value">{{ $assignment->description ?? '—' }}</div>
    </div>

    <div class="grid">
        <div class="field">
            <div class="label">Максимальный балл</div>
            <div class="value">{{ $assignment->max_score ?? '—' }}</div>
        </div>

        <section class="card">
            <h2>Шкала оценивания</h2>

            <div class="grid">
                <div class="field">
                    <div class="label">Оценка 5</div>
                    <div class="value">от {{ $assignment->grade_5_from ?? '—' }} баллов</div>
                </div>

                <div class="field">
                    <div class="label">Оценка 4</div>
                    <div class="value">от {{ $assignment->grade_4_from ?? '—' }} баллов</div>
                </div>
            </div>

            <div class="grid">
                <div class="field">
                    <div class="label">Оценка 3</div>
                    <div class="value">от {{ $assignment->grade_3_from ?? '—' }} баллов</div>
                </div>

                <div class="field">
                    <div class="label">Оценка 2</div>
                    <div class="value">ниже порога для оценки 3</div>
                </div>
            </div>
        </section>
        <div class="field">
            <div class="label">Срок сдачи</div>
            <div class="value">
                {{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('d.m.Y H:i') : '—' }}
            </div>
        </div>
    </div>

    <div class="field">
        <div class="label">Обязательное</div>
        <div class="value">{{ $assignment->is_required ? 'Да' : 'Нет' }}</div>
    </div>
</section>

<section class="card">
    <h2>Удаление</h2>

    <form method="POST" action="{{ route('assignments.destroy', $assignment->assignment_id) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Удалить задание</button>
    </form>
</section>
@endsection