@extends('layouts.app')

@section('title', 'Аналитика — ИАС ДТ «Альтаир»')
@section('page_title', 'Аналитика')
@section('page_subtitle', 'Управленческий дашборд информационно-аналитической системы ДТ «Альтаир»')

@section('content')
    <section class="stats">
        <div class="card"><div class="number">{{ $summary['programs'] }}</div><div class="label">Программы</div></div>
        <div class="card"><div class="number">{{ $summary['courses'] }}</div><div class="label">Курсы</div></div>
        <div class="card"><div class="number">{{ $summary['groups'] }}</div><div class="label">Группы</div></div>
        <div class="card"><div class="number">{{ $summary['applications'] }}</div><div class="label">Заявки</div></div>
        <div class="card"><div class="number">{{ $summary['students'] }}</div><div class="label">Обучающиеся</div></div>
        <div class="card"><div class="number">{{ $summary['teachers'] }}</div><div class="label">Преподаватели</div></div>
        <div class="card"><div class="number">{{ $summary['enrollments'] }}</div><div class="label">Зачисления</div></div>
        <div class="card"><div class="number">{{ $summary['certificates'] }}</div><div class="label">Сертификаты</div></div>
    </section>

    <div class="grid">
        <section class="card">
            <h2>Заявки по статусам</h2>

            @php
                $maxApplications = max($applicationsByStatus->max('total') ?? 1, 1);
            @endphp

            <table>
                <thead>
                <tr>
                    <th>Статус</th>
                    <th>Количество</th>
                    <th>Доля</th>
                </tr>
                </thead>
                <tbody>
                @foreach($applicationsByStatus as $item)
                    @php
                        $width = round(($item->total / $maxApplications) * 100);
                    @endphp
                    <tr>
                        <td><span class="status">{{ $item->application_status ?? '—' }}</span></td>
                        <td>{{ $item->total }}</td>
                        <td>
                            <div class="bar-wrap">
                                <div class="bar" style="width: {{ $width }}%"></div>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>

        <section class="card">
            <h2>Группы по статусам</h2>

            @php
                $maxGroups = max($groupsByStatus->max('total') ?? 1, 1);
            @endphp

            <table>
                <thead>
                <tr>
                    <th>Статус</th>
                    <th>Количество</th>
                    <th>Доля</th>
                </tr>
                </thead>
                <tbody>
                @foreach($groupsByStatus as $item)
                    @php
                        $width = round(($item->total / $maxGroups) * 100);
                    @endphp
                    <tr>
                        <td><span class="status">{{ $item->status ?? '—' }}</span></td>
                        <td>{{ $item->total }}</td>
                        <td>
                            <div class="bar-wrap">
                                <div class="bar" style="width: {{ $width }}%"></div>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>
    </div>

    <div class="grid">
        <section class="card">
            <h2>Топ курсов по количеству заявок</h2>

            <table>
                <thead>
                <tr>
                    <th>Курс</th>
                    <th>Заявок</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($coursesByApplications as $course)
                    <tr>
                        <td>{{ $course->course_name ?? '—' }}</td>
                        <td>{{ $course->applications_count }}</td>
                        <td><a href="{{ route('courses.show', $course->course_id) }}">Открыть</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>

        <section class="card">
            <h2>Топ групп по числу обучающихся</h2>

            <table>
                <thead>
                <tr>
                    <th>Группа</th>
                    <th>Зачислено</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($groupsByEnrollments as $group)
                    <tr>
                        <td>{{ $group->group_name ?? '—' }}</td>
                        <td>{{ $group->enrollments_count }}</td>
                        <td><a href="{{ route('groups.show', $group->group_id) }}">Открыть</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>
    </div>
@endsection