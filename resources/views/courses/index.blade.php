@extends('layouts.app')

@section('title', 'Курсы — ИАС ДТ «Альтаир»')
@section('page_title', 'Курсы')
@section('page_subtitle', 'Список образовательных курсов')

@section('content')
<div class="card">
    <p>
        <a href="{{ route('courses.create') }}">+ Создать курс</a>
    </p>
    <h2>Список курсов</h2>

    @if($courses->count())
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Курс</th>
                <th>Программа</th>
                <th>Учебный год</th>
                <th>Семестр</th>
                <th>Ак. часы</th>
                <th>Статус</th>
                <th>Групп</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $course)
            <tr>
                <td>{{ $course->course_id }}</td>
                <td>{{ $course->course_name ?? 'Без названия' }}</td>
                <td>{{ optional($course->educationalProgram)->program_name ?? '—' }}</td>
                <td>{{ $course->academic_year ?? '—' }}</td>
                <td>{{ [
                        'autumn' => 'Осень/Зима',
                        'spring' => 'Весна/Лето',
                    ][$course->semester] ?? ($course->semester ?? '—') }}
                </td>
                <td>{{ $course->planned_hours ?? '—' }}</td>
                <td><span class="status">{{ $course->status ?? '—' }}</span></td>
                <td>{{ $course->groups->count() }}</td>
                <td>
                    <a href="{{ route('courses.show', $course->course_id) }}">Открыть</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="empty">Курсы в базе отсутствуют.</p>
    @endif
</div>
@endsection