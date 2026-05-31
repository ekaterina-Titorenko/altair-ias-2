@extends('layouts.app')

@section('title', 'Рабочий стол — ИАС ДТ «Альтаир»')
@section('page_title', 'Информационно-аналитическая система ДТ «Альтаир»')
@section('page_subtitle', 'Рабочий прототип: программы, курсы и учебные группы')

@section('content')
    <section class="stats">
        <div class="card">
            <div class="number">{{ $stats['programs_count'] }}</div>
            <div class="label">Образовательные программы</div>
        </div>
        <div class="card">
            <div class="number">{{ $stats['courses_count'] }}</div>
            <div class="label">Курсы</div>
        </div>
        <div class="card">
            <div class="number">{{ $stats['groups_count'] }}</div>
            <div class="label">Учебные группы</div>
        </div>
        <div class="card">
            <div class="number">{{ $stats['applications_count'] }}</div>
            <div class="label">Заявки</div>
        </div>
        <div class="card">
            <div class="number">{{ $stats['certificates_count'] }}</div>
            <div class="label">Сертификаты</div>
        </div>
    </section>

    @forelse($programs as $program)
        <section class="card">
            <h2>{{ $program->program_name ?? 'Без названия' }}</h2>

            <div>
                Направление:
                <strong>{{ $program->direction ?? 'не указано' }}</strong>
            </div>

            @if($program->courses->count())
                <table>
                    <thead>
                    <tr>
                        <th>ID курса</th>
                        <th>Курс</th>
                        <th>Учебный год</th>
                        <th>Семестр</th>
                        <th>Статус</th>
                        <th>Групп</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($program->courses as $course)
                        <tr>
                            <td>{{ $course->course_id }}</td>
                            <td>{{ $course->course_name ?? 'Без названия' }}</td>
                            <td>{{ $course->academic_year ?? '—' }}</td>
                            <td><td>{{ [
                        'autumn' => 'Осень/Зима',
                        'spring' => 'Весна/Лето',
                    ][$course->semester] ?? ($course->semester ?? '—') }}</td>
                <td></td>
                            <td>
                                <span class="status">{{ $course->status ?? '—' }}</span>
                            </td>
                            <td>{{ $course->groups->count() }}</td>
                            <td>
                                <a href="{{ route('courses.show', $course->course_id) }}">Открыть</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <p class="empty">Курсы по этой программе пока отсутствуют.</p>
            @endif
        </section>
    @empty
        <div class="card">
            <p class="empty">В базе пока нет образовательных программ.</p>
        </div>
    @endforelse
@endsection