@extends('layouts.app')

@section('title', 'Создание курса — ИАС ДТ «Альтаир»')
@section('page_title', 'Создание курса')
@section('page_subtitle', 'Добавление нового образовательного курса')

@section('content')
<div class="nav">
    <a href="{{ route('courses.index') }}">← К списку курсов</a>
</div>

<section class="card">
    <form method="POST" action="{{ route('courses.store') }}">
        @csrf

        <div class="field">
            <div class="label">Образовательная программа</div>
            <select name="program_id" required>
                @foreach($programs as $program)
                <option value="{{ $program->program_id }}" @selected(old('program_id')==$program->program_id)>
                    {{ $program->program_name ?? ('Программа #' . $program->program_id) }}
                </option>
                @endforeach
            </select>
            @error('program_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Название курса</div>
            <input type="text" name="course_name" value="{{ old('course_name') }}" required>
            @error('course_name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Учебный год</div>
            <div class="value">Будет рассчитан автоматически при сохранении</div>
        </div>

        <div class="field">
            <div class="label">Семестр</div>
            <select name="semester" required>
                <option value="">Выберите семестр</option>
                <option value="autumn" @selected(old('semester')==='autumn' )>Осень/Зима</option>
                <option value="spring" @selected(old('semester')==='spring' )>Весна/Лето</option>
            </select>
            @error('semester') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Тип курса</div>
            <select name="course_type">
                <option value="">—</option>
                <option value="project_activity" @selected(old('course_type')==='project_activity' )>
                    Проектная деятельность
                </option>
                <option value="intensive" @selected(old('course_type')==='intensive' )>
                    Интенсив
                </option>
            </select>
            @error('course_type') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Плановый объём, академические часы</div>
            <input type="number" name="planned_hours" value="{{ old('planned_hours') }}" min="1" max="10000" required>
            @error('planned_hours') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Статус</div>
            <select name="status" required>
                <option value="draft" @selected(old('status')==='draft' )>draft</option>
                <option value="active" @selected(old('status')==='active' )>active</option>
                <option value="archived" @selected(old('status')==='archived' )>archived</option>
                <option value="completed" @selected(old('status')==='completed' )>completed</option>
            </select>
            @error('status') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Создать курс</button>
    </form>
</section>
@endsection