@extends('layouts.app')

@section('title', 'Учебные группы — ИАС ДТ «Альтаир»')
@section('page_title', 'Учебные группы')
@section('page_subtitle', 'Список учебных групп')

@section('content')
    <div class="card">
        <h2>Список учебных групп</h2>

        @if($groups->count())
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Группа</th>
                    <th>Курс</th>
                    <th>Программа</th>
                    <th>Статус</th>
                    <th>Лимит</th>
                    <th>Зачислено</th>
                    <th>Занятий</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($groups as $group)
                    <tr>
                        <td>{{ $group->group_id }}</td>
                        <td>{{ $group->group_name ?? '—' }}</td>
                        <td>{{ optional($group->course)->course_name ?? '—' }}</td>
                        <td>{{ optional(optional($group->course)->educationalProgram)->program_name ?? '—' }}</td>
                        <td><span class="status">{{ $group->status ?? '—' }}</span></td>
                        <td>{{ $group->max_students ?? '—' }}</td>
                        <td>{{ $group->enrollments->count() }}</td>
                        <td>{{ $group->lessons->count() }}</td>
                        <td>
                            <a href="{{ route('groups.show', $group->group_id) }}">Открыть</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p class="empty">Учебные группы в базе отсутствуют.</p>
        @endif
    </div>
@endsection