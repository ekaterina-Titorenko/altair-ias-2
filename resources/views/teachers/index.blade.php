@extends('layouts.app')

@section('title', 'Преподаватели — ИАС ДТ «Альтаир»')
@section('page_title', 'Преподаватели')
@section('page_subtitle', 'Список преподавателей')

@section('content')
    <div class="card">
        <h2>Список преподавателей</h2>

        @if($teachers->count())
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Должность</th>
                    <th>Назначений на группы</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($teachers as $teacher)
                    @php
                        $person = $teacher->person;
                        $fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));
                    @endphp
                    <tr>
                        <td>{{ $teacher->teacher_id }}</td>
                        <td>{{ $fio ?: '—' }}</td>
                        <td>{{ $person->email ?? '—' }}</td>
                        <td>{{ $person->phone ?? '—' }}</td>
                        <td>{{ $teacher->position_name ?? $teacher->position ?? $teacher->job_title ?? '—' }}</td>
                        <td>{{ $teacher->groupAssignments->count() }}</td>
                        <td>
                            <a href="{{ route('teachers.show', $teacher->teacher_id) }}">Открыть</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p class="empty">Преподаватели в базе отсутствуют.</p>
        @endif
    </div>
@endsection