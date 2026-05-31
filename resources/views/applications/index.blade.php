@extends('layouts.app')

@section('title', 'Заявки — ИАС ДТ «Альтаир»')
@section('page_title', 'Заявки')
@section('page_subtitle', 'Список регистрационных заявок')

@section('content')
@php
function sort_link($column, $label, $sort, $direction) {
$nextDirection = ($sort === $column && $direction === 'asc') ? 'desc' : 'asc';

$params = array_merge(request()->query(), [
'sort' => $column,
'direction' => $nextDirection,
]);

$arrow = '';

if ($sort === $column) {
$arrow = $direction === 'asc' ? ' ↑' : ' ↓';
}

return '<a href="' . route('applications.index', $params) . '">' . $label . $arrow . '</a>';
}
@endphp

<div class="card">
    <h2>Список заявок</h2>

    @if($applications->count())
    <form method="POST" action="{{ route('enrollments.bulkAutoEnroll') }}">
        @csrf

        <div style="display: flex; gap: 10px; margin-bottom: 16px; flex-wrap: wrap;">
            <button type="submit" formaction="{{ route('enrollments.bulkAutoEnroll') }}">
                Зачислить
            </button>

            <button type="submit" formaction="{{ route('applications.bulkUpdateStatus') }}" name="status" value="rejected">
                Отклонить
            </button>

        </div>

        <table>
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" id="check-all">
                    </th>
                    <th>{!! sort_link('application_id', 'ID', $sort, $direction) !!}</th>
                    <th>Обучающийся</th>
                    <th>{!! sort_link('course', 'Курс', $sort, $direction) !!}</th>
                    <th>{!! sort_link('program', 'Программа', $sort, $direction) !!}</th>
                    <th>{!! sort_link('status', 'Статус', $sort, $direction) !!}</th>
                    <th>{!! sort_link('external_id', 'Внешний ID', $sort, $direction) !!}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $application)
                @php
                $person = optional(optional($application->student)->person);
                $fio = trim(($person->last_name ?? '') . ' ' . ($person->first_name ?? '') . ' ' . ($person->middle_name ?? ''));
                $canEnroll = !$application->enrollment && $application->application_status !== 'enrolled';

                $statusLabels = [
                'new' => 'Новая',
                'under_review' => 'На рассмотрении',
                'approved' => 'Одобрена',
                'rejected' => 'Отклонена',
                'withdrawn' => 'Отозвана',
                'enrolled' => 'Зачислена',
                'revision_required' => 'Требует доработки',
                ];
                @endphp
                <tr>
                    <td>
                        @if($canEnroll)
                        <input type="checkbox" name="application_ids[]" value="{{ $application->application_id }}" class="application-checkbox">
                        @else
                        —
                        @endif
                    </td>

                    <td>{{ $application->application_id }}</td>

                    <td>
                        @if(optional($application->student)->student_id)
                        <a href="{{ route('students.show', $application->student->student_id) }}">
                            {{ $fio ?: '—' }}
                        </a>
                        @else
                        —
                        @endif
                    </td>

                    <td>
                        @if(optional($application->course)->course_id)
                        <a href="{{ route('courses.show', $application->course->course_id) }}">
                            {{ $application->course->course_name ?? '—' }}
                        </a>
                        @else
                        —
                        @endif
                    </td>

                    <td>{{ optional(optional($application->course)->educationalProgram)->program_name ?? '—' }}</td>

                    <td>
                        <span class="status">
                            {{ $statusLabels[$application->application_status] ?? $application->application_status }}
                        </span>
                    </td>

                    <td>{{ $application->external_application_id ?? $application->external_id ?? '—' }}</td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </form>

    <script>
        document.getElementById('check-all')?.addEventListener('change', function() {
            document.querySelectorAll('.application-checkbox').forEach(function(checkbox) {
                checkbox.checked = this.checked;
            }, this);
        });
    </script>
    @else
    <p class="empty">Заявки в базе отсутствуют.</p>

    @endif
</div>
@endsection