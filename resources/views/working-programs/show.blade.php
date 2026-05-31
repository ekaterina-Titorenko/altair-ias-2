@extends('layouts.app')

@section('title', 'РПД/КТП — ИАС ДТ «Альтаир»')
@section('page_title', 'Рабочая программа / КТП')
@section('page_subtitle', $course->course_name ?? 'Курс')

@section('content')
    <div class="nav">
        <a href="{{ route('courses.show', $course->course_id) }}">← К карточке курса</a>
    </div>

    <section class="card">
        <h2>Курс</h2>

        <div class="grid">
            <div>
                <div class="field">
                    <div class="label">Название курса</div>
                    <div class="value">{{ $course->course_name ?? '—' }}</div>
                </div>

                <div class="field">
                    <div class="label">Образовательная программа</div>
                    <div class="value">{{ optional($course->educationalProgram)->program_name ?? '—' }}</div>
                </div>
            </div>

            <div>
                <div class="field">
                    <div class="label">Плановый объём курса</div>
                    <div class="value">{{ $course->planned_hours ?? '—' }} ак. ч.</div>
                </div>

                <div class="field">
                    <div class="label">Учебный год</div>
                    <div class="value">{{ $course->academic_year ?? '—' }}</div>
                </div>
            </div>
        </div>
    </section>

    @if(!$course->workingProgram)
        <section class="card">
            <h2>Создать рабочую программу</h2>

            <form method="POST" action="{{ route('working-programs.store', $course->course_id) }}">
                @csrf

                <div class="field">
                    <div class="label">Название РПД/КТП</div>
                    <input type="text" name="title" value="{{ old('title', 'Рабочая программа: ' . $course->course_name) }}" required>
                    @error('title') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <div class="label">Цель программы</div>
                    <textarea name="goal" rows="4">{{ old('goal') }}</textarea>
                    @error('goal') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <div class="label">Ожидаемые результаты</div>
                    <textarea name="expected_results" rows="4">{{ old('expected_results') }}</textarea>
                    @error('expected_results') <div class="error">{{ $message }}</div> @enderror
                </div>

                <button type="submit">Создать РПД/КТП</button>
            </form>
        </section>
    @else
        @php
            $wp = $course->workingProgram;
            $topicsHours = $wp->topics->sum('planned_hours');
            $difference = (int) $wp->total_hours - (int) $topicsHours;
        @endphp

        <section class="card">
            <h2>Описание рабочей программы</h2>

            <form method="POST" action="{{ route('working-programs.update', $course->course_id) }}">
                @csrf
                @method('PUT')

                <div class="field">
                    <div class="label">Название РПД/КТП</div>
                    <input type="text" name="title" value="{{ old('title', $wp->title) }}" required>
                    @error('title') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <div class="label">Цель программы</div>
                    <textarea name="goal" rows="4">{{ old('goal', $wp->goal) }}</textarea>
                    @error('goal') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <div class="label">Ожидаемые результаты</div>
                    <textarea name="expected_results" rows="4">{{ old('expected_results', $wp->expected_results) }}</textarea>
                    @error('expected_results') <div class="error">{{ $message }}</div> @enderror
                </div>

                <button type="submit">Сохранить описание</button>
            </form>
        </section>

        <section class="card">
            <h2>Контроль часов</h2>

            <div class="grid">
                <div class="field">
                    <div class="label">Плановый объём курса</div>
                    <div class="value">{{ $wp->total_hours }} ак. ч.</div>
                </div>

                <div class="field">
                    <div class="label">Сумма часов по темам</div>
                    <div class="value">{{ $topicsHours }} ак. ч.</div>
                </div>
            </div>

            @if($difference === 0)
                <div class="alert">Сумма часов по темам соответствует плановому объёму курса.</div>
            @elseif($difference > 0)
                <div class="error">Не распределено {{ $difference }} ак. ч.</div>
            @else
                <div class="error">Превышение планового объёма на {{ abs($difference) }} ак. ч.</div>
            @endif
        </section>

        <section class="card">
            <h2>Темы КТП</h2>

            @if($wp->topics->count())
                <table>
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>Тема</th>
                        <th>Раздел</th>
                        <th>Описание</th>
                        <th>Теория</th>
                        <th>Практика</th>
                        <th>Всего</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($wp->topics as $topic)
                        <tr>
                            <td>{{ $topic->topic_order }}</td>
                            <td>{{ $topic->topic_title }}</td>
                            <td>{{ $topic->subject_area ?? '—' }}</td>
                            <td>{{ $topic->topic_description ?? '—' }}</td>
                            <td>{{ $topic->theory_hours ?? 0 }}</td>
                            <td>{{ $topic->practice_hours ?? 0 }}</td>
                            <td>{{ $topic->planned_hours }}</td>
                            <td>
                                <form method="POST" action="{{ route('working-programs.topics.delete', [$course->course_id, $topic->topic_id]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <p class="empty">Темы пока не добавлены.</p>
            @endif
        </section>

        <section class="card">
            <h2>Добавить тему</h2>

            <form method="POST" action="{{ route('working-programs.topics.store', $course->course_id) }}">
                @csrf

                <div class="field">
                    <div class="label">Название темы</div>
                    <input type="text" name="topic_title" value="{{ old('topic_title') }}" required>
                    @error('topic_title') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <div class="label">Раздел / предметная область</div>
                    <input type="text" name="subject_area" value="{{ old('subject_area') }}">
                    @error('subject_area') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <div class="label">Описание темы</div>
                    <textarea name="topic_description" rows="3">{{ old('topic_description') }}</textarea>
                    @error('topic_description') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="grid">
                    <div class="field">
                        <div class="label">Теоретические часы</div>
                        <input type="number" name="theory_hours" value="{{ old('theory_hours', 0) }}" min="0" max="10000">
                        @error('theory_hours') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <div class="label">Практические часы</div>
                        <input type="number" name="practice_hours" value="{{ old('practice_hours', 0) }}" min="0" max="10000">
                        @error('practice_hours') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>

                @error('planned_hours') <div class="error">{{ $message }}</div> @enderror

                <button type="submit">Добавить тему</button>
            </form>
        </section>
    @endif
@endsection