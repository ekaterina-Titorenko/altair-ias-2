@extends('layouts.app')

@section('title', 'Создание группы — ИАС ДТ «Альтаир»')
@section('page_title', 'Создание учебной группы')
@section('page_subtitle', $course->course_name ?? 'Курс')

@section('content')
<div class="nav">
    <a href="{{ route('courses.show', $course->course_id) }}">← К карточке курса</a>
</div>

<section class="card">
    <h2>Новая группа по курсу</h2>

    <div class="field">
        <div class="label">Курс</div>
        <div class="value">{{ $course->course_name ?? '—' }}</div>
    </div>

    <form method="POST" action="{{ route('groups.storeForCourse', $course->course_id) }}">
        @csrf
        <div class="field">
            <div class="label">Название группы</div>
            <div class="value">Будет сформировано автоматически при сохранении</div>
        </div>

        <div class="field">
            <div class="label">Максимальное количество обучающихся</div>
            <input type="number" name="max_students" value="{{ old('max_students', 20) }}" min="1" max="1000" required>
            @error('max_students') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Статус группы</div>
            <select name="status" required>
                <option value="forming" @selected(old('status')==='forming' )>Формируется</option>
                <option value="active" @selected(old('status')==='active' )>Активна</option>
                <option value="completed" @selected(old('status')==='completed' )>Завершена</option>
            </select>
            @error('status') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Создать группу</button>
    </form>
</section>
@endsection