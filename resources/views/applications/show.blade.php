@extends('layouts.app')

@section('title', 'Заявка №' . $application->application_id . ' — ИАС ДТ «Альтаир»')
@section('page_title', 'Заявка №' . $application->application_id)
@section('page_subtitle', 'Карточка регистрационной заявки')

@section('content')
<div class="nav">
    <a href="{{ route('applications.index') }}">← К списку заявок</a>
</div>

@php
$person = optional(optional($application->student)->person);
$fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));
@endphp

<div class="grid">
    <section class="card">
        <h2>Обучающийся</h2>

        <div class="field">
            <div class="label">ФИО</div>
            <div class="value">{{ $fio ?: '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Email</div>
            <div class="value">{{ $person->email ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Телефон</div>
            <div class="value">{{ $person->phone ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">ID профиля обучающегося</div>
            <div class="value">{{ optional($application->student)->student_id ?? '—' }}</div>
        </div>

        @if(optional($application->student)->student_id)
        <p>
            <a href="{{ route('students.show', $application->student->student_id) }}">Открыть карточку обучающегося</a>
        </p>
        @endif
    </section>

    <section class="card">
        <h2>Параметры заявки</h2>
        @if($application->enrollment)
        <p>
            <span class="status">Зачисление уже выполнено</span>
            <a href="{{ route('groups.show', $application->enrollment->group_id) }}">
                Открыть группу
            </a>
        </p>
        @else
        <p>
            <a href="{{ route('enrollments.createFromApplication', $application->application_id) }}">
                Зачислить в группу
            </a>
        </p>
        @endif

        <div class="field">
            <div class="label">Статус</div>
            <div class="value"><span class="status">{{ $application->application_status ?? '—' }}</span></div>
        </div>

        <div class="field">
            <div class="label">Источник</div>
            <div class="value">{{ $application->source_system ?? $application->external_source ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Внешний идентификатор</div>
            <div class="value">{{ $application->external_application_id ?? $application->external_id ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Дата создания</div>
            <div class="value">{{ $application->created_at ?? $application->submitted_at ?? '—' }}</div>
        </div>
    </section>
</div>

<section class="card">
    <h2>Курс</h2>

    <div class="field">
        <div class="label">Курс</div>
        <div class="value">{{ optional($application->course)->course_name ?? '—' }}</div>
    </div>

    <div class="field">
        <div class="label">Образовательная программа</div>
        <div class="value">{{ optional(optional($application->course)->educationalProgram)->program_name ?? '—' }}</div>
    </div>

    <div class="field">
        <div class="label">Статус курса</div>
        <div class="value"><span class="status">{{ optional($application->course)->status ?? '—' }}</span></div>
    </div>

    @if(optional($application->course)->course_id)
    <p>
        <a href="{{ route('courses.show', $application->course->course_id) }}">Открыть карточку курса</a>
    </p>
    @endif
</section>

<section class="card">
    <h2>Доступные группы по курсу</h2>

    @if(optional($application->course)->groups && $application->course->groups->count())
    <table>
        <thead>
            <tr>
                <th>ID группы</th>
                <th>Группа</th>
                <th>Статус</th>
                <th>Лимит</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($application->course->groups as $group)
            <tr>
                <td>{{ $group->group_id }}</td>
                <td>{{ $group->group_name ?? '—' }}</td>
                <td><span class="status">{{ $group->status ?? '—' }}</span></td>
                <td>{{ $group->max_students ?? '—' }}</td>
                <td>
                    <a href="{{ route('groups.show', $group->group_id) }}">Открыть</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="empty">По курсу пока нет доступных групп.</p>
    @endif
</section>
@endsection