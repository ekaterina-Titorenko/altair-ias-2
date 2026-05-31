@extends('layouts.app')

@section('title', 'Посещаемость — ИАС ДТ «Альтаир»')
@section('page_title', 'Журнал посещаемости')
@section('page_subtitle', $lesson->group->group_name ?? 'Занятие')

@section('content')
<div class="nav">
    <a href="{{ route('groups.show', $lesson->group_id) }}">← К карточке группы</a>
</div>

<section class="card">
    <h2>Занятие</h2>

    <div class="grid">
        <div class="field">
            <div class="label">Группа</div>
            <div class="value">{{ $lesson->group->group_name ?? '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Курс</div>
            <div class="value">{{ optional($lesson->group->course)->course_name ?? '—' }}</div>
        </div>
    </div>

    <div class="grid">
        <div class="field">
            <div class="label">Дата</div>
            <div class="value">{{ $lesson->lesson_date ? \Carbon\Carbon::parse($lesson->lesson_date)->format('d.m.Y') : '—' }}</div>
        </div>

        <div class="field">
            <div class="label">Время</div>
            <div class="value">{{ $lesson->start_time }} — {{ $lesson->end_time }}</div>
        </div>
    </div>

    <div class="field">
        <div class="label">Тема</div>
        <div class="value">{{ optional($lesson->topic)->topic_title ?? 'Без темы КТП' }}</div>
    </div>
</section>

<section class="card">
    <h2>Отметки посещаемости</h2>

    @if($lesson->group->enrollments->count())
    <form method="POST" action="{{ route('attendance.store', $lesson->lesson_id) }}">
        @csrf

        <table>
            <thead>
                <tr>
                    <th>Обучающийся</th>
                    <th>Статус</th>
                    <th>Комментарий</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lesson->group->enrollments as $enrollment)
                @php
                $person = optional(optional($enrollment->student)->person);
                $fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));

                $currentAttendance = $lesson->attendance
                ->firstWhere('enrollment_id', $enrollment->enrollment_id);

                $currentStatus = old(
                'attendance.' . $enrollment->enrollment_id . '.status',
                optional($currentAttendance)->attendance_status ?? 'present'
                );

                $currentComment = old(
                'attendance.' . $enrollment->enrollment_id . '.comment',
                optional($currentAttendance)->comment
                );
                @endphp

                <tr>
                    <td>
                        @if(optional($enrollment->student)->student_id)
                        <a href="{{ route('students.show', $enrollment->student->student_id) }}">
                            {{ $fio ?: '—' }}
                        </a>
                        @else
                        {{ $fio ?: '—' }}
                        @endif
                    </td>

                    <td>
                        <div class="attendance-toggle">
                            <label class="attendance-option present">
                                <input
                                    type="radio"
                                    name="attendance[{{ $enrollment->enrollment_id }}][status]"
                                    value="present"
                                    @checked($currentStatus==='present' )
                                    required
                                    data-enrollment-id="{{ $enrollment->enrollment_id }}"
                                    data-save-url="{{ route('attendance.saveOne', [$lesson->lesson_id, $enrollment->enrollment_id]) }}">
                                <span title="Присутствовал">✓</span>
                            </label>

                            <label class="attendance-option absent">
                                <input
                                    type="radio"
                                    name="attendance[{{ $enrollment->enrollment_id }}][status]"
                                    value="absent"
                                    @checked($currentStatus==='absent' )
                                    required
                                    data-enrollment-id="{{ $enrollment->enrollment_id }}"
                                    data-save-url="{{ route('attendance.saveOne', [$lesson->lesson_id, $enrollment->enrollment_id]) }}">
                                <span title="Отсутствовал">Н</span>
                            </label>

                            <label class="attendance-option excused">
                                <input
                                    type="radio"
                                    name="attendance[{{ $enrollment->enrollment_id }}][status]"
                                    value="excused"
                                    @checked($currentStatus==='excused' )
                                    required
                                    data-enrollment-id="{{ $enrollment->enrollment_id }}"
                                    data-save-url="{{ route('attendance.saveOne', [$lesson->lesson_id, $enrollment->enrollment_id]) }}">
                                <span title="Уважительная причина">У</span>
                            </label>
                        </div>
                    </td>

                    <td>
                        <input
                            type="text"
                            name="attendance[{{ $enrollment->enrollment_id }}][comment]"
                            value="{{ $currentComment }}"
                            placeholder="Комментарий при необходимости"
                            data-enrollment-id="{{ $enrollment->enrollment_id }}"
                            data-save-url="{{ route('attendance.saveOne', [$lesson->lesson_id, $enrollment->enrollment_id]) }}">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p>
            <button type="submit">Сохранить посещаемость</button>
        </p>
    </form>
    @else
    <p class="empty">В группе нет зачисленных обучающихся.</p>
    @endif
</section>
<div id="toast" class="toast"></div>
<script>
    let toastTimer = null;

    function showToast(message, isError = false) {
        const toast = document.getElementById('toast');

        if (!toast) {
            return;
        }

        toast.textContent = message;
        toast.classList.toggle('error', isError);
        toast.classList.add('show');

        clearTimeout(toastTimer);

        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 2200);
    }

    function saveAttendance(enrollmentId, saveUrl) {
        const statusInput = document.querySelector(`input[name="attendance[${enrollmentId}][status]"]:checked`);
        const commentInput = document.querySelector(`input[name="attendance[${enrollmentId}][comment]"]`);

        if (!statusInput || !saveUrl) {
            return;
        }

        fetch(saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                status: statusInput.value,
                comment: commentInput ? commentInput.value : null
            })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Ошибка сохранения');
                }

                return response.json();
            })
            .then(() => {
                showToast('Посещаемость сохранена');
            })
            .catch(() => {
                showToast('Не удалось сохранить посещаемость', true);
            });
    }

    document.querySelectorAll('.attendance-toggle input[type="radio"]').forEach(function (input) {
        input.addEventListener('change', function () {
            saveAttendance(this.dataset.enrollmentId, this.dataset.saveUrl);
        });
    });

    document.querySelectorAll('input[name^="attendance"][name$="[comment]"]').forEach(function (input) {
        let timer = null;

        input.addEventListener('input', function () {
            clearTimeout(timer);

            const enrollmentId = this.dataset.enrollmentId;
            const saveUrl = this.dataset.saveUrl;

            timer = setTimeout(function () {
                saveAttendance(enrollmentId, saveUrl);
            }, 600);
        });
    });
</script>
@endsection