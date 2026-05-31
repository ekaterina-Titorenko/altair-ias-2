<div class="field">
    <div class="label">Занятие из расписания</div>
    <select name="lesson_id">
        <option value="">Без привязки к занятию</option>
        @foreach($group->lessons as $lesson)
        <option value="{{ $lesson->lesson_id }}" @selected(old('lesson_id', optional($assignment)->lesson_id ?? ($selectedLessonId ?? null)) == $lesson->lesson_id)>
            {{ \Carbon\Carbon::parse($lesson->lesson_date)->format('d.m.Y') }}
            {{ $lesson->start_time }}–{{ $lesson->end_time }}
            @if($lesson->topic)
            — {{ $lesson->topic->topic_title }}
            @endif
        </option>
        @endforeach
    </select>
    @error('lesson_id') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <div class="label">Тема КТП</div>
    <select name="topic_id">
        <option value="">Без привязки к теме</option>
        @foreach($topics as $topic)
        <option value="{{ $topic->topic_id }}" @selected(old('topic_id', optional($assignment)->topic_id) == $topic->topic_id)>
            {{ $topic->topic_order }}. {{ $topic->topic_title }}
        </option>
        @endforeach
    </select>
    @error('topic_id') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <div class="label">Название задания</div>
    <input type="text" name="assignment_title" value="{{ old('assignment_title', optional($assignment)->assignment_title) }}" required>
    @error('assignment_title') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <div class="label">Тип задания</div>
    <select name="assignment_type" required>
        @foreach([
        'homework' => 'Домашняя работа',
        'classwork' => 'Работа на занятии',
        'test' => 'Тест',
        'project' => 'Проект',
        'final_work' => 'Итоговая работа',
        ] as $value => $label)
        <option value="{{ $value }}" @selected(old('assignment_type', optional($assignment)->assignment_type) === $value)>
            {{ $label }}
        </option>
        @endforeach
    </select>
    @error('assignment_type') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <div class="label">Описание</div>
    <textarea name="description" rows="4">{{ old('description', optional($assignment)->description) }}</textarea>
    @error('description') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="grid">
    <div class="field">
        <div class="label">Максимальный балл</div>
        <input
            type="number"
            step="0.01"
            name="max_score"
            id="max_score"
            value="{{ old('max_score', optional($assignment)->max_score) }}"
            min="0"
            max="1000">
        @error('max_score') <div class="error">{{ $message }}</div> @enderror
    </div>
    <section class="card" style="box-shadow: none; border: 1px solid #e5e7eb;">
        <h3>Шкала оценивания</h3>

        <p class="empty">
            Если оставить поля пустыми, система рассчитает стандартную шкалу автоматически:
            5 — от 85%, 4 — от 70%, 3 — от 50%, 2 — ниже порога для 3.
        </p>

        <div class="grid">
            <div class="field">
                <div class="label">Оценка 5 от, баллов</div>
                <<input
                    type="number"
                    step="0.01"
                    name="grade_5_from"
                    id="grade_5_from"
                    value="{{ old('grade_5_from', optional($assignment)->grade_5_from) }}"
                    min="0"
                    max="1000">
                    @error('grade_5_from') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <div class="label">Оценка 4 от, баллов</div>
                <input
                    type="number"
                    step="0.01"
                    name="grade_4_from"
                    id="grade_4_from"
                    value="{{ old('grade_4_from', optional($assignment)->grade_4_from) }}"
                    min="0"
                    max="1000">
                @error('grade_4_from') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="field">
            <div class="label">Оценка 3 от, баллов</div>
            <input
                type="number"
                step="0.01"
                name="grade_3_from"
                id="grade_3_from"
                value="{{ old('grade_3_from', optional($assignment)->grade_3_from) }}"
                min="0"
                max="1000">
            @error('grade_3_from') <div class="error">{{ $message }}</div> @enderror
        </div>
    </section>

    <div class="field">
        <div class="label">Срок сдачи</div>
        <input
            type="text"
            name="due_date"
            value="{{ old('due_date', optional($assignment)->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('d.m.Y H:i') : '') }}"
            placeholder="ДД.ММ.ГГГГ ЧЧ:ММ"
            pattern="\d{2}\.\d{2}\.\d{4} \d{2}:\d{2}">
        @error('due_date') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label>
        <input type="checkbox" name="is_required" value="1" @checked(old('is_required', optional($assignment)->is_required ?? true))>
        Обязательное задание
    </label>
    @error('is_required') <div class="error">{{ $message }}</div> @enderror
</div>

<button type="submit">{{ $actionText }}</button>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const maxScoreInput = document.getElementById('max_score');
        const grade5Input = document.getElementById('grade_5_from');
        const grade4Input = document.getElementById('grade_4_from');
        const grade3Input = document.getElementById('grade_3_from');

        if (!maxScoreInput || !grade5Input || !grade4Input || !grade3Input) {
            return;
        }

        function calculateScale(force = false) {
            const maxScore = parseFloat(maxScoreInput.value);

            if (Number.isNaN(maxScore) || maxScore <= 0) {
                return;
            }

            if (force || grade5Input.value === '') {
                grade5Input.value = (maxScore * 0.85).toFixed(2);
            }

            if (force || grade4Input.value === '') {
                grade4Input.value = (maxScore * 0.70).toFixed(2);
            }

            if (force || grade3Input.value === '') {
                grade3Input.value = (maxScore * 0.50).toFixed(2);
            }
        }

        maxScoreInput.addEventListener('input', function () {
            calculateScale(true);
        });

        maxScoreInput.addEventListener('change', function () {
            calculateScale(true);
        });
    });
</script>