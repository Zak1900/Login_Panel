@extends('layouts.app_layouts')

@section('title', 'test')

@section('content')
    @extends('layouts.app_layouts')
    @section('title', 'Панель Студента')

    @section('content')
        <div class="dashboard-wrapper">
            <div class="welcome-banner">
                <h2>Моё Обучение</h2>
                <p>Привет! Рады видеть тебя. Твои курсы, расписание и прогресс в одном месте.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="card-title">Мой прогресс курса</div>
                    <div class="card-value">64%</div>
                    <span class="card-badge positive">Хороший темп!</span>
                </div>
                <div class="stat-card">
                    <div class="card-title">Пройдено уроков</div>
                    <div class="card-value">16 / 24</div>
                    <span class="card-badge">Осталось 8</span>
                </div>
                <div class="stat-card">
                    <div class="card-title">Активные задания</div>
                    <div class="card-value">2 ДЗ</div>
                    <span class="card-badge negative">Сдать до завтра</span>
                </div>
            </div>

            <div class="content-section">
                <h3>Текущие курсы и задания</h3>
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Курс</th>
                        <th>Преподаватель</th>
                        <th>Текущая тема</th>
                        <th>Задание</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><strong>Основы Laravel 11</strong></td>
                        <td>Алишер Рахимов</td>
                        <td>Работа с Middleware и сессиями</td>
                        <td><span class="badge b-task">Сделать проект</span></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endsection
@endsection
