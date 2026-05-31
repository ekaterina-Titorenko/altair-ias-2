@extends('layouts.app')

@section('title', 'Редактирование курса — ИАС ДТ «Альтаир»')
@section('page_title', 'Редактирование курса')
@section('page_subtitle', $course->course_name ?? 'Карточка курса')

@section('content')
<div class="nav">
    <a href="{{ route('courses.show', $course->course_id) }}">← К карточке курса</a>
</div>

<section class="card">
    <form method="POST" action="{{ route('courses.update', $course->course_id) }}">
        @csrf
        @method('PUT')

        <div class="field">
            <div class="label">Образовательная программа</div>
            <select name="program_id" required>
                @foreach($programs as $program)
                <option value="{{ $program->program_id }}" @selected(old('program_id', $course->program_id) == $program->program_id)>
                    {{ $program->program_name ?? ('Программа #' . $program->program_id) }}
                </option>
                @endforeach
            </select>
            @error('program_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Название курса</div>
            <input type="text" name="course_name" value="{{ old('course_name', $course->course_name) }}" required>
            @error('course_name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Учебный год</div>
            <div class="value">{{ $course->academic_year ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Семестр</div>
            <select name="semester" required>
                <option value="">Выберите семестр</option>
                <option value="autumn" @selected(old('semester', $course->semester) === 'autumn')>Осень/Зима</option>
                <option value="spring" @selected(old('semester', $course->semester) === 'spring')>Весна/Лето</option>
            </select>
            @error('semester') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Тип курса</div>
            <select name="course_type">
                <option value="">—</option>
                <option value="project_activity" @selected(old('course_type', $course->course_type) === 'project_activity')>
                    Проектная деятельность
                </option>
                <option value="intensive" @selected(old('course_type', $course->course_type) === 'intensive')>
                    Интенсив
                </option>
            </select>
            @error('course_type') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Плановый объём, академические часы</div>
            <input type="number" name="planned_hours" value="{{ old('planned_hours', $course->planned_hours) }}" min="1" max="10000" required>
            @error('planned_hours') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Статус</div>
            <select name="status" required>
                @foreach(['draft', 'active', 'archived', 'completed'] as $status)
                <option value="{{ $status }}" @selected(old('status', $course->status) === $status)>
                    {{ $status }}
                </option>
                @endforeach
            </select>
            @error('status') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Сохранить изменения</button>
    </form>
</section>
@endsection