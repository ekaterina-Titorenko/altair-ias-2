@extends('layouts.app')

@section('title', 'Зачисление в группу — ИАС ДТ «Альтаир»')
@section('page_title', 'Зачисление обучающегося в группу')
@section('page_subtitle', 'На основании регистрационной заявки')

@section('content')
<div class="nav">
    <a href="{{ route('applications.show', $application->application_id) }}">← К карточке заявки</a>
</div>

@php
$person = optional(optional($application->student)->person);
$fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));
@endphp

<section class="card">
    <h2>Заявка</h2>

    <div class="grid">
        <div class="field">
            <div class="label">ID заявки</div>
            <div class="value">{{ $application->application_id }}</div>
        </div>

        <div class="field">
            <div class="label">Статус заявки</div>
            <div class="value">
                <span class="status">{{ $application->application_status }}</span>
            </div>
        </div>
    </div>

    <div class="field">
        <div class="label">Обучающийся</div>
        <div class="value">{{ $fio ?: '—' }}</div>
    </div>

    <div class="field">
        <div class="label">Курс</div>
        <div class="value">{{ optional($application->course)->course_name ?? '—' }}</div>
    </div>
</section>

@if($application->enrollment)
<section class="card">
    <h2>Зачисление уже выполнено</h2>
    <p>По этой заявке уже создана запись зачисления.</p>

    <p>
        <a href="{{ route('groups.show', $application->enrollment->group_id) }}">
            Открыть группу
        </a>
    </p>
</section>
@else
<section class="card">
    <h2>Выбор учебной группы</h2>

    <form method="POST" action="{{ route('enrollments.storeFromApplication', $application->application_id) }}">
        @csrf

        <div class="field">
            <div class="label">Группа</div>
            <select name="group_id" required>
                <option value="">Выберите группу</option>

                @foreach($application->course->groups as $group)
                @php
                $occupied = $group->enrollments->count();
                $limit = (int) $group->max_students;
                $free = max(0, $limit - $occupied);
                $isAvailable = $group->status === 'forming' && $free > 0;
                @endphp

                <option value="{{ $group->group_id }}" @disabled(!$isAvailable) @selected(old('group_id')==$group->group_id)>
                <option value="{{ $group->group_id }}" @disabled($free <=0) @selected(old('group_id')==$group->group_id)>
                    {{ $group->group_name ?? 'Группа #' . $group->group_id }}
                    — статус: {{ $group->status }}
                    — мест свободно: {{ $free }} из {{ $limit }}
                </option>
                @endforeach
            </select>
            @error('group_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Зачислить в группу</button>
    </form>
</section>
@endif
@endsection