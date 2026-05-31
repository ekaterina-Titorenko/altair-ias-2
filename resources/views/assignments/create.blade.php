@extends('layouts.app')

@section('title', 'Создание задания — ИАС ДТ «Альтаир»')
@section('page_title', 'Создание задания')
@section('page_subtitle', $group->group_name ?? 'Учебная группа')

@section('content')
    <div class="nav">
        <a href="{{ route('assignments.index', $group->group_id) }}">← К заданиям группы</a>
    </div>

    <section class="card">
        <h2>Новое задание</h2>

        <form method="POST" action="{{ route('assignments.store', $group->group_id) }}">
            @csrf

            @include('assignments.partials.form', [
                'assignment' => null,
                'group' => $group,
                'topics' => $topics,
                'actionText' => 'Создать задание'
            ])
        </form>
    </section>
@endsection