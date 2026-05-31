<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ИАС ДТ «Альтаир»')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            color: #1f2937;
        }

        header {
            background: #111827;
            color: white;
            padding: 20px 40px;
        }

        main {
            padding: 30px 40px;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 40px;
        }

        .menu {
            display: flex;
            gap: 18px;
            align-items: center;
            min-height: 52px;
        }

        .menu a {
            color: #374151;
            font-size: 14px;
            font-weight: 600;
        }

        .menu a:hover {
            color: #111827;
        }

        .nav {
            margin-bottom: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
            margin-bottom: 18px;
        }

        .number {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .label {
            color: #6b7280;
            font-size: 14px;
        }

        .field {
            margin-bottom: 10px;
        }

        .value {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }

        th,
        td {
            border-bottom: 1px solid #e5e7eb;
            padding: 10px;
            text-align: left;
            font-size: 14px;
            vertical-align: top;
        }

        th {
            background: #f9fafb;
            color: #374151;
        }

        .bar-wrap {
            background: #e5e7eb;
            border-radius: 999px;
            height: 10px;
            overflow: hidden;
        }

        .bar {
            background: #111827;
            height: 10px;
        }

        .status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 999px;
            background: #e5e7eb;
            font-size: 12px;
        }

        .empty {
            color: #6b7280;
            font-style: italic;
        }

        .certificate-preview {
            border: 2px solid #111827;
            background: #fff;
            padding: 36px;
            text-align: center;
            margin-bottom: 18px;
        }

        .certificate-title {
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .certificate-number {
            color: #6b7280;
            margin-bottom: 24px;
        }

        .certificate-name {
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }

        .certificate-course {
            font-size: 18px;
            margin: 14px 0;
        }

        input,
        select,
        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            margin-top: 6px;
        }

        button {
            background: #111827;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 14px;
            cursor: pointer;
        }

        button:hover {
            background: #374151;
        }

        .error {
            color: #b91c1c;
            font-size: 13px;
            margin-top: 4px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            background: #dcfce7;
            color: #166534;
        }

        .attendance-toggle {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .attendance-option {
            display: inline-flex;
        }

        .attendance-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .attendance-option span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #ffffff;
            color: #374151;
            font-weight: bold;
            cursor: pointer;
            user-select: none;
        }

        .attendance-option input:checked+span {
            background: #111827;
            color: #ffffff;
            border-color: #111827;
        }

        .attendance-option.present input:checked+span {
            background: #166534;
            border-color: #166534;
        }

        .attendance-option.absent input:checked+span {
            background: #991b1b;
            border-color: #991b1b;
        }

        .attendance-option.excused input:checked+span {
            background: #92400e;
            border-color: #92400e;
        }

        .toast {
            position: fixed;
            right: 24px;
            bottom: 24px;
            min-width: 220px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #111827;
            color: white;
            font-size: 14px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
            opacity: 0;
            transform: translateY(12px);
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease;
            z-index: 9999;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        .toast.error {
            background: #991b1b;
        }
    </style>
</head>

<body>
    <header>
        <h1>@yield('page_title', 'Информационно-аналитическая система ДТ «Альтаир»')</h1>
        <div>@yield('page_subtitle', 'Рабочий прототип')</div>
    </header>

    <div class="topbar">
        <nav class="menu">
            <a href="{{ route('dashboard') }}">Рабочий стол</a>
            <a href="{{ route('analytics.index') }}">Аналитика</a>
            <a href="{{ route('courses.index') }}">Курсы</a>
            <a href="{{ route('groups.index') }}">Группы</a>
            <a href="{{ route('applications.index') }}">Заявки</a>
            <a href="{{ route('students.index') }}">Обучающиеся</a>
            <a href="{{ route('teachers.index') }}">Преподаватели</a>
            <a href="{{ route('certificates.index') }}">Сертификаты</a>
        </nav>
    </div>

    <main>
        @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>

</html>