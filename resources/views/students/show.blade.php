@extends('layouts.app')

@php
    $person = $student->person;
    $fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));
@endphp

@section('title', ($fio ?: 'Обучающийся') . ' — ИАС ДТ «Альтаир»')
@section('page_title', $fio ?: 'Обучающийся без ФИО')
@section('page_subtitle', 'Карточка обучающегося')

@section('content')
    <div class="nav">
        <a href="{{ route('students.index') }}">← К списку обучающихся</a>
    </div>

    <div class="grid">
        <section class="card">
            <h2>Персональные данные</h2>

            <div class="field">
                <div class="label">ID обучающегося</div>
                <div class="value">{{ $student->student_id }}</div>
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
            <h2>Показатели</h2>

            <div class="field">
                <div class="label">Количество заявок</div>
                <div class="value">{{ $student->applications->count() }}</div>
            </div>

            <div class="field">
                <div class="label">Количество зачислений</div>
                <div class="value">{{ $student->enrollments->count() }}</div>
            </div>

            <div class="field">
                <div class="label">Завершённых курсов</div>
                <div class="value">
                    {{ $student->enrollments->filter(fn($e) => optional($e->learningResult)->final_status === 'completed')->count() }}
                </div>
            </div>

            <div class="field">
                <div class="label">Сертификатов</div>
                <div class="value">
                    {{ $student->enrollments->filter(fn($e) => optional(optional($e->learningResult)->certificate)->certificate_id)->count() }}
                </div>
            </div>
        </section>
    </div>

    <section class="card">
        <h2>Заявки обучающегося</h2>

        @if($student->applications->count())
            <table>
                <thead>
                <tr>
                    <th>ID заявки</th>
                    <th>Курс</th>
                    <th>Программа</th>
                    <th>Статус</th>
                    <th>Источник</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($student->applications as $application)
                    <tr>
                        <td>{{ $application->application_id }}</td>
                        <td>{{ optional($application->course)->course_name ?? '—' }}</td>
                        <td>{{ optional(optional($application->course)->educationalProgram)->program_name ?? '—' }}</td>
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
            <p class="empty">У обучающегося нет заявок.</p>
        @endif
    </section>

    <section class="card">
        <h2>Обучение в группах</h2>

        @if($student->enrollments->count())
            <table>
                <thead>
                <tr>
                    <th>ID зачисления</th>
                    <th>Группа</th>
                    <th>Курс</th>
                    <th>Статус зачисления</th>
                    <th>Итоговый статус</th>
                    <th>Оценка</th>
                    <th>Сертификат</th>
                </tr>
                </thead>
                <tbody>
                @foreach($student->enrollments as $enrollment)
                    @php
                        $result = $enrollment->learningResult;
                        $certificate = optional($result)->certificate;
                    @endphp
                    <tr>
                        <td>{{ $enrollment->enrollment_id }}</td>
                        <td>
                            @if(optional($enrollment->group)->group_id)
                                <a href="{{ route('groups.show', $enrollment->group->group_id) }}">
                                    {{ $enrollment->group->group_name ?? '—' }}
                                </a>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ optional(optional($enrollment->group)->course)->course_name ?? '—' }}</td>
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
            <p class="empty">Обучающийся пока не зачислен в учебные группы.</p>
        @endif
    </section>
@endsection