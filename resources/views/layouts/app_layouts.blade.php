<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <title>@yield('title')</title>

    <style>
        /* 1. ИСПРАВЛЕНИЕ СДВИГА: Сдвигаем всё тело контента вправо от сайдбара и вниз от хедера */
        body {
            background-color: #f8fafc !important; /* Светло-серый фон для всей системы */
            font-family: 'Inter', sans-serif;
        }

        .main-content-wrapper {
            margin-left: 260px; /* Точная ширина твоего сайдбара */
            padding-top: 80px;  /* Точная высота твоего хедера */
            min-height: 100vh;
        }

        .dashboard-wrapper {
            padding: 40px; /* Внутренние отступы, чтобы контент "дышал" */
        }

        /* 2. СТИЛИ ДЛЯ КАРТОЧЕК СТАТИСТИКИ */
        .welcome-banner h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #0f172a;
        }

        .welcome-banner p {
            color: #64748b;
            font-size: 0.95rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin: 30px 0;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }

        .card-title {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-value {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
            margin: 10px 0 5px 0;
        }

        .card-badge {
            font-size: 0.8rem;
            font-weight: 600;
        }
        .card-badge.positive { color: #10b981; }
        .card-badge.warning { color: #f59e0b; }
        .card-badge.negative { color: #ef4444; }

        /* 3. СТИЛИ ДЛЯ ТАБЛИЦ */
        .content-section {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }

        .content-section h3 {
            font-size: 1.15rem;
            color: #0f172a;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            padding: 12px 16px;
            color: #64748b;
            font-size: 0.85rem;
            font-weight: 600;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
            text-align: left;
        }

        .data-table td {
            padding: 16px;
            color: #334155;
            font-size: 0.95rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .data-table tr:hover td {
            background: #f8fafc;
        }

        /* Компоненты статусов */
        .badge {
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .b-manager { background-color: #e0f2fe !important; color: #0369a1 !important; }
        .b-teacher { background-color: #f3e8ff !important; color: #6b21a8 !important; }
    </style>
</head>
<body>

@include('layouts.header')
@include('layouts.sidebar')

<main class="main-content-wrapper">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
