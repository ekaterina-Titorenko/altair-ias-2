@extends('layouts.app')

@section('title', ($course->course_name ?? 'Курс') . ' — ИАС ДТ «Альтаир»')
@section('page_title', $course->course_name ?? 'Курс без названия')
@section('page_subtitle', 'Карточка курса')

@section('content')
<div class="nav">
    <a href="{{ route('courses.index') }}">← К списку курсов</a>
</div>
<p>
    <a href="{{ route('courses.edit', $course->course_id) }}">Редактировать курс</a>
</p>
<p>
    <a href="{{ route('working-programs.show', $course->course_id) }}">РПД/КТП курса</a>
</p>
<p>
    <a href="{{ route('groups.createForCourse', $course->course_id) }}">+ Создать учебную группу</a>
</p>
<div class="grid">
    <section class="card">
        <h2>Основные сведения</h2>

        <div class="field">
            <div class="label">ID курса</div>
            <div class="value">{{ $course->course_id }}</div>
        </div>

        <div class="field">
            <div class="label">Образовательная программа</div>
            <div class="value">{{ optional($course->educationalProgram)->program_name ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Учебный год</div>
            <div class="value">{{ $course->academic_year ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Семестр</div>
            <div class="value">{{ [
                            'autumn' => 'Осень/Зима',
                            'spring' => 'Весна/Лето',
                        ][$course->semester] ?? ($course->semester ?? '—') }}</div>
        </div>

        <div class="field">
            <div class="label">Тип курса</div>
            <div class="value">{{ [
                            'project_activity' => 'Проектная деятельность',
                            'intensive' => 'Интенсив',
                        ][$course->course_type] ?? '—' }}</div>
        </div>
        <div class="field">
            <div class="label">Плановый объём</div>
            <div class="value">{{ $course->planned_hours ?? '—' }} ак. ч.</div>
        </div>

        <div class="field">
            <div class="label">Статус</div>
            <div class="value"><span class="status">{{ $course->status ?? '—' }}</span></div>
        </div>
    </section>

    <section class="card">
        <h2>Показатели</h2>

        <div class="field">
            <div class="label">Количество групп</div>
            <div class="value">{{ $course->groups->count() }}</div>
        </div>

        <div class="field">
            <div class="label">Количество заявок</div>
            <div class="value">{{ $course->applications->count() }}</div>
        </div>

        <div class="field">
            <div class="label">Зачислено в группы</div>
            <div class="value">
                {{ $course->groups->sum(fn($group) => $group->enrollments->count()) }}
            </div>
        </div>
    </section>
</div>

<section class="card">
    <h2>Учебные группы курса</h2>

    @if($course->groups->count())
    <table>
        <thead>
            <tr>
                <th>ID группы</th>
                <th>Группа</th>
                <th>Статус</th>
                <th>Максимум учащихся</th>
                <th>Зачислено</th>
            </tr>
        </thead>
        <tbody>
            @foreach($course->groups as $group)
            <tr>
                <td>{{ $group->group_id }}</td>
                <td>
                    <a href="{{ route('groups.show', $group->group_id) }}">
                        {{ $group->group_name ?? '—' }}
                    </a>
                </td>
                <td><span class="status">{{ $group->status ?? '—' }}</span></td>
                <td>{{ $group->max_students ?? '—' }}</td>
                <td>{{ $group->enrollments->count() }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="empty">По курсу пока нет учебных групп.</p>
    @endif
</section>

<section class="card">
    <h2>Заявки на курс</h2>

    @if($course->applications->count())
    <table>
        <thead>
            <tr>
                <th>ID заявки</th>
                <th>Учащийся</th>
                <th>Статус</th>
                <th>Источник</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($course->applications as $application)
            <tr>
                <td>{{ $application->application_id }}</td>
                <td>
                    @php
                    $person = optional(optional($application->student)->person);
                    @endphp

                    {{ trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? '')) ?: '—' }}
                </td>
                <td><span class="status">{{ $application->application_status ?? '—' }}</span></td>
                <td>{{ $application->source_system ?? $application->external_source ?? '—' }}</td>
                <td>
                    <a href="{{ route('applications.show', $application->application_id) }}">Открыть</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="empty">По курсу пока нет заявок.</p>
    @endif
</section>
@endsection