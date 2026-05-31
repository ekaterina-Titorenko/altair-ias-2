@extends('layouts.app')

@section('title', 'Сертификаты — ИАС ДТ «Альтаир»')
@section('page_title', 'Сертификаты')
@section('page_subtitle', 'Список выданных сертификатов')

@section('content')
    <div class="card">
        <h2>Список сертификатов</h2>

        @if($certificates->count())
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Номер сертификата</th>
                    <th>Обучающийся</th>
                    <th>Курс</th>
                    <th>Группа</th>
                    <th>Дата выдачи</th>
                    <th>Статус</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($certificates as $certificate)
                    @php
                        $result = $certificate->learningResult;
                        $enrollment = optional($result)->enrollment;
                        $student = optional($enrollment)->student;
                        $person = optional($student)->person;
                        $group = optional($enrollment)->group;
                        $course = optional($group)->course;
                        $fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));
                    @endphp
                    <tr>
                        <td>{{ $certificate->certificate_id }}</td>
                        <td>{{ $certificate->certificate_number ?? '—' }}</td>
                        <td>
                            @if(optional($student)->student_id)
                                <a href="{{ route('students.show', $student->student_id) }}">
                                    {{ $fio ?: '—' }}
                                </a>
                            @else
                                {{ $fio ?: '—' }}
                            @endif
                        </td>
                        <td>{{ $course->course_name ?? '—' }}</td>
                        <td>{{ $group->group_name ?? '—' }}</td>
                        <td>{{ $certificate->issue_date ?? '—' }}</td>
                        <td><span class="status">{{ $certificate->certificate_status ?? '—' }}</span></td>
                        <td>
                            <a href="{{ route('certificates.show', $certificate->certificate_id) }}">Открыть</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p class="empty">Сертификаты в базе отсутствуют.</p>
        @endif
    </div>
@endsection