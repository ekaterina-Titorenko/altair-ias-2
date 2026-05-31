@extends('layouts.app')

@section('title', 'Обучающиеся — ИАС ДТ «Альтаир»')
@section('page_title', 'Обучающиеся')
@section('page_subtitle', 'Список обучающихся')

@section('content')
    <div class="card">
        <h2>Список обучающихся</h2>

        @if($students->count())
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Заявок</th>
                    <th>Зачислений</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($students as $student)
                    @php
                        $person = $student->person;
                        $fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));
                    @endphp
                    <tr>
                        <td>{{ $student->student_id }}</td>
                        <td>{{ $fio ?: '—' }}</td>
                        <td>{{ $person->email ?? '—' }}</td>
                        <td>{{ $person->phone ?? '—' }}</td>
                        <td>{{ $student->applications->count() }}</td>
                        <td>{{ $student->enrollments->count() }}</td>
                        <td>
                            <a href="{{ route('students.show', $student->student_id) }}">Открыть</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p class="empty">Обучающиеся в базе отсутствуют.</p>
        @endif
    </div>
@endsection