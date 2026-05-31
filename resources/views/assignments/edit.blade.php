@extends('layouts.app')

@section('title', 'Редактирование задания — ИАС ДТ «Альтаир»')
@section('page_title', 'Редактирование задания')
@section('page_subtitle', $assignment->assignment_title)

@section('content')
    <div class="nav">
        <a href="{{ route('assignments.show', $assignment->assignment_id) }}">← К карточке задания</a>
    </div>

    <section class="card">
        <form method="POST" action="{{ route('assignments.update', $assignment->assignment_id) }}">
            @csrf
            @method('PUT')

            @include('assignments.partials.form', [
                'assignment' => $assignment,
                'group' => $group,
                'topics' => $topics,
                'actionText' => 'Сохранить изменения'
            ])
        </form>
    </section>
@endsection