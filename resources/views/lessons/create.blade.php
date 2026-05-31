@extends('layouts.app')

@section('title', 'Добавление занятия — ИАС ДТ «Альтаир»')
@section('page_title', 'Добавление занятия')
@section('page_subtitle', $group->group_name ?? 'Учебная группа')

@section('content')
<div class="nav">
    <a href="{{ route('groups.show', $group->group_id) }}">← К карточке группы</a>
</div>

<section class="card">
    <h2>Новое занятие</h2>

    <div class="grid">
        <div class="field">
            <div class="label">Группа</div>
            <div class="value">{{ $group->group_name ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Курс</div>
            <div class="value">{{ optional($group->course)->course_name ?? '—' }}</div>
        </div>
    </div>

    <form method="POST" action="{{ route('lessons.storeForGroup', $group->group_id) }}">
        @csrf

        <div class="field">
            <div class="label">Тема из КТП</div>
            <select name="topic_id">
                <option value="">Без привязки к теме</option>
                @foreach($topics as $topic)
                <option value="{{ $topic->topic_id }}" @selected(old('topic_id')==$topic->topic_id)>
                    {{ $topic->topic_order }}. {{ $topic->topic_title }}
                </option>
                @endforeach
            </select>
            @error('topic_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="grid">
            <div class="field">
                <div class="label">Дата занятия</div>
                <input
                    type="text"
                    name="lesson_date"
                    value="{{ old('lesson_date') }}"
                    placeholder="ДД.ММ.ГГГГ"
                    pattern="\d{2}\.\d{2}\.\d{4}"
                    required>
                @error('lesson_date') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <div class="label">Формат занятия</div>
                <select name="lesson_format" required>
                    <option value="offline" @selected(old('lesson_format')==='offline' )>Очно</option>
                    <option value="online" @selected(old('lesson_format')==='online' )>Онлайн</option>
                    <option value="hybrid" @selected(old('lesson_format')==='hybrid' )>Смешанный формат</option>
                </select>
                @error('lesson_format') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="grid">
            <div class="field">
                <div class="label">Время начала</div>

                    <input
                        type="text"
                        name="start_time"
                        value="{{ old('start_time') }}"
                        placeholder="HH:MM"
                        pattern="^([01]\d|2[0-3]):[0-5]\d$"
                        required>
                @error('start_time') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <div class="label">Время окончания</div>
                    <input
                        type="text"
                        name="end_time"
                        value="{{ old('end_time') }}"
                        placeholder="HH:MM"
                        pattern="^([01]\d|2[0-3]):[0-5]\d$"
                        required>
                @error('end_time') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <div class="label">Правило длительности</div>
                <div class="value">Длительность занятия должна быть кратна 45 минутам: 45, 90, 135, 180 минут и т.д.</div>
            </div>
        </div>

        <div class="field">
            <div class="label">Ссылка на онлайн-занятие</div>
            <input type="text" name="online_url" value="{{ old('online_url') }}" placeholder="https://...">
            @error('online_url') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="label">Статус занятия</div>
            <select name="lesson_status" required>
                <option value="planned" @selected(old('lesson_status')==='planned' )>Запланировано</option>
                <option value="completed" @selected(old('lesson_status')==='completed' )>Проведено</option>
                <option value="cancelled" @selected(old('lesson_status')==='cancelled' )>Отменено</option>
                <option value="rescheduled" @selected(old('lesson_status')==='rescheduled' )>Перенесено</option>
            </select>
            @error('lesson_status') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Добавить занятие</button>
    </form>
</section>
@endsection