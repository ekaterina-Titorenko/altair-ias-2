@extends('layouts.app')

@php
    $result = $certificate->learningResult;
    $enrollment = optional($result)->enrollment;
    $student = optional($enrollment)->student;
    $person = optional($student)->person;
    $group = optional($enrollment)->group;
    $course = optional($group)->course;
    $program = optional($course)->educationalProgram;
    $fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));
@endphp

@section('title', 'Сертификат ' . ($certificate->certificate_number ?? '') . ' — ИАС ДТ «Альтаир»')
@section('page_title', 'Сертификат ' . ($certificate->certificate_number ?? 'без номера'))
@section('page_subtitle', 'Карточка сертификата')

@section('content')
    <div class="nav">
        <a href="{{ route('certificates.index') }}">← К списку сертификатов</a>
    </div>

    <section class="certificate-preview">
        <div class="certificate-title">СЕРТИФИКАТ</div>
        <div class="certificate-number">№ {{ $certificate->certificate_number ?? '—' }}</div>

        <div>Настоящим подтверждается, что</div>
        <div class="certificate-name">{{ $fio ?: 'ФИО обучающегося' }}</div>

        <div>успешно завершил(а) обучение по курсу</div>
        <div class="certificate-course">«{{ $course->course_name ?? 'Название курса' }}»</div>

        <div>Детский технопарк «Альтаир» РТУ МИРЭА</div>
        <div style="margin-top: 20px;">Дата выдачи: {{ $certificate->issue_date ?? '—' }}</div>
    </section>

    <div class="grid">
        <section class="card">
            <h2>Данные сертификата</h2>

            <div class="field">
                <div class="label">ID сертификата</div>
                <div class="value">{{ $certificate->certificate_id }}</div>
            </div>

            <div class="field">
                <div class="label">Номер</div>
                <div class="value">{{ $certificate->certificate_number ?? '—' }}</div>
            </div>

            <div class="field">
                <div class="label">Дата выдачи</div>
                <div class="value">{{ $certificate->issue_date ?? '—' }}</div>
            </div>

            <div class="field">
                <div class="label">Статус</div>
                <div class="value"><span class="status">{{ $certificate->certificate_status ?? '—' }}</span></div>
            </div>
        </section>

        <section class="card">
            <h2>Итоговый результат</h2>

            <div class="field">
                <div class="label">ID результата</div>
                <div class="value">{{ optional($result)->result_id ?? '—' }}</div>
            </div>

            <div class="field">
                <div class="label">Итоговый статус</div>
                <div class="value"><span class="status">{{ optional($result)->final_status ?? '—' }}</span></div>
            </div>

            <div class="field">
                <div class="label">Оценка</div>
                <div class="value">{{ optional($result)->final_grade ?? '—' }}</div>
            </div>

            <div class="field">
                <div class="label">Процент посещаемости</div>
                <div class="value">{{ optional($result)->attendance_pct ?? '—' }}</div>
            </div>
        </section>
    </div>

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

            @if(optional($student)->student_id)
                <p>
                    <a href="{{ route('students.show', $student->student_id) }}">Открыть карточку обучающегося</a>
                </p>
            @endif
        </section>

        <section class="card">
            <h2>Курс и группа</h2>

            <div class="field">
                <div class="label">Курс</div>
                <div class="value">{{ $course->course_name ?? '—' }}</div>
            </div>

            <div class="field">
                <div class="label">Программа</div>
                <div class="value">{{ $program->program_name ?? '—' }}</div>
            </div>

            <div class="field">
                <div class="label">Группа</div>
                <div class="value">{{ $group->group_name ?? '—' }}</div>
            </div>

            @if(optional($group)->group_id)
                <p>
                    <a href="{{ route('groups.show', $group->group_id) }}">Открыть карточку группы</a>
                </p>
            @endif
        </section>
    </div>
@endsection