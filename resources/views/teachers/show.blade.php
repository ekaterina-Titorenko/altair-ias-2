@extends('layouts.app')

@php
    $person = $teacher->person;
    $fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));
@endphp

@section('title', ($fio ?: 'Преподаватель') . ' — ИАС ДТ «Альтаир»')
@section('page_title', $fio ?: 'Преподаватель без ФИО')
@section('page_subtitle', 'Карточка преподавателя')

@section('content')
    <div class="nav">
        <a href="{{ route('teachers.index') }}">← К списку преподавателей</a>
    </div>

    <div class="grid">
        <section class="card">
            <h2>Персональные данные</h2>

            <div class="field">
                <div class="label">ID преподавателя</div>
                <div class="value">{{ $teacher->teacher_id }}</div>
            </div>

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
        </section>

        <section class="card">
            <h2>Профессиональные сведения</h2>

            <div class="field">
                <div class="label">Должность</div>
                <div class="value">{{ $teacher->position_name ?? $teacher->position ?? $teacher->job_title ?? '—' }}</div>
            </div>

            <div class="field">
                <div class="label">Квалификация</div>
                <div class="value">{{ $teacher->qualification ?? '—' }}</div>
            </div>

            <div class="field">
                <div class="label">Тип занятости</div>
                <div class="value">{{ $teacher->employment_type ?? '—' }}</div>
            </div>

            <div class="field">
                <div class="label">Активен</div>
                <div class="value">{{ $teacher->is_active ? 'Да' : 'Нет' }}</div>
            </div>

            <div class="field">
                <div class="label">Назначений на группы</div>
                <div class="value">{{ $teacher->groupAssignments->count() }}</div>
            </div>
        </section>
    </div>

    <section class="card">
        <h2>Назначения на учебные группы</h2>

        @if($teacher->groupAssignments->count())
            <table>
                <thead>
                <tr>
                    <th>ID назначения</th>
                    <th>Группа</th>
                    <th>Курс</th>
                    <th>Программа</th>
                    <th>Роль в группе</th>
                    <th>Статус назначения</th>
                    <th>Учащихся</th>
                    <th>Занятий</th>
                </tr>
                </thead>
                <tbody>
                @foreach($teacher->groupAssignments as $assignment)
                    @php
                        $group = $assignment->group;
                        $course = optional($group)->course;
                    @endphp
                    <tr>
                        <td>{{ $assignment->assignment_id }}</td>
                        <td>
                            @if($group)
                                <a href="{{ route('groups.show', $group->group_id) }}">
                                    {{ $group->group_name ?? 'Группа' }}
                                </a>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ optional($course)->course_name ?? '—' }}</td>
                        <td>{{ optional(optional($course)->educationalProgram)->program_name ?? '—' }}</td>
                        <td>{{ $assignment->teacher_role ?? $assignment->role_in_group ?? '—' }}</td>
                        <td><span class="status">{{ $assignment->status ?? $assignment->assignment_status ?? '—' }}</span></td>
                        <td>{{ optional($group)->enrollments ? $group->enrollments->count() : '—' }}</td>
                        <td>{{ optional($group)->lessons ? $group->lessons->count() : '—' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p class="empty">У преподавателя пока нет назначений на учебные группы.</p>
        @endif
    </section>
@endsection