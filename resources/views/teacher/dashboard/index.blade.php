@extends('layouts.app_layouts')

@section('title', 'Панель Преподавателя')

@section('content')
    <div class="dashboard-wrapper">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="welcome-banner d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2>Панель Преподавателя</h2>
                <p class="mb-0">Мониторинг успеваемости и управление списком ваших студентов.</p>
            </div>
            <button type="button" class="btn d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addStudentModal" style="background: #ff9800; border: none; padding: 10px 20px; border-radius: 10px; color: white; font-weight: 600;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Добавить студента
            </button>
        </div>

        @if(isset($currentRole) && $currentRole === 'student')
            <div class="content-section mt-4">
                <h3>Список: {{ $roleTitle }}</h3>
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя / Логин</th>
                        <th>Роль</th>
                        <th>Дата регистрации</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>
                                <span class="badge b-student">Студент</span>
                            </td>
                            <td>{{ $user->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">У вас пока нет зарегистрированных студентов</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="stats-grid mt-4">
                <div class="stat-card">
                    <div class="stat-title">Мои Студенты</div>
                    <div class="stat-value">{{ $stats['students_count'] ?? 0 }}</div>
                    <span class="card-badge positive">На курсах</span>
                </div>
            </div>

            <div class="content-section mt-4">
                <h3>Последние действия в системе</h3>
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Пользователь</th>
                        <th>Роль</th>
                        <th>Действие</th>
                        <th>Время</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>Вы (Преподаватель)</td>
                        <td><span class="badge b-teacher">Учитель</span></td>
                        <td>Добавили домашнее задание в класс</td>
                        <td>1 час назад</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        @endif

    </div>

    <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header bg-dark text-white border-0 py-3">
                    <h5 class="modal-title fw-bold fs-5" id="addStudentModalLabel">Регистрация нового студента</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('teacher.students.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="role" value="student">

                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold text-secondary small text-uppercase tracking-wider">Имя студента (ФИО или Логин)</label>
                            <input type="text" class="form-control border-light-subtle py-2.5" id="name" name="name" placeholder="Введите имя..." required>
                        </div>

                        <div class="mb-3">
                            <label for="login" class="form-label fw-semibold text-secondary small text-uppercase tracking-wider">Login пользователя </label>
                            <input type="text" class="form-control border-light-subtle py-2.5" id="login" name="login" placeholder="Введите Login..." required>
                        </div>


                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold text-secondary small text-uppercase tracking-wider">Email студента</label>
                            <input type="email" class="form-control border-light-subtle py-2.5" id="email" name="email" placeholder="student@mail.com" required>
                        </div>

                        <div class="mb-2">
                            <label for="password" class="form-label fw-semibold text-secondary small text-uppercase tracking-wider">Пароль</label>
                            <input type="password" class="form-control border-light-subtle py-2.5" id="password" name="password" required>
                        </div>
                    </div>

                    <div class="modal-footer border-0 bg-light p-3">
                        <button type="button" class="btn btn-light fw-semibold border px-4 py-2" data-bs-dismiss="modal">Отмена</button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px; background-color: #ff9800; border-color: #ff9800;">Создать студента</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
