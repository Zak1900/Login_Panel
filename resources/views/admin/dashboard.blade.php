@extends('layouts.app_layouts')

@section('title', 'Панель Администратора')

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
                <h2>Панель Администратора</h2>
                <p class="mb-0">Полный контроль над системой, пользователями и аналитикой центра.</p>
            </div>
            <button type="button" class="btn btn-add-user d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Добавить пользователя
            </button>
        </div>

        @if(isset($currentRole) && $currentRole)

            <div class="content-section mt-4">
                <h3>Список: {{ $roleTitle }}</h3>
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя (Логин)</th>
                        <th>Дата регистрации</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" style="margin-right: 10px" class="btn btn-success btn-sm">Изменить</a>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить пользователя {{ $user->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Нет зарегистрированных пользователей с этой ролью</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

        @else

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-title">Всего пользователей</div>
                    <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
                    <span class="card-badge positive">+12% за месяц</span>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Активные курсы</div>
                    <div class="stat-value">42</div>
                    <span class="card-badge">В процессе</span>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Общий доход</div>
                    <div class="stat-value">$15,400</div>
                    <span class="card-badge positive">План выполнен</span>
                </div>
            </div>

            <div class="content-section">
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
                        <td>Иван Иванов</td>
                        <td><span class="badge b-manager">Менеджер</span></td>
                        <td>Создал новый курс "Laravel Advanced"</td>
                        <td>10 минут назад</td>
                    </tr>
                    <tr>
                        <td>Али Сидоров</td>
                        <td><span class="badge b-teacher">Учитель</span></td>
                        <td>Добавил домашнее задание</td>
                        <td>1 час назад</td>
                    </tr>
                    </tbody>
                </table>
            </div>

        @endif

    </div>

    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header bg-dark text-white border-0 py-3">
                    <h5 class="modal-title fw-bold fs-5" id="addUserModalLabel">Создание нового аккаунта</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="role" class="form-label fw-semibold text-secondary small text-uppercase tracking-wider">Роль</label>
                            <select class="form-select border-light-subtle py-2.5" id="role" name="role" required>
                                <option value="" disabled selected>Выберите роль...</option>
                                <option value="manager">Менеджер</option>
                                <option value="teacher">Учитель</option>
                                <option value="student">Студент</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold text-secondary small text-uppercase tracking-wider">Имя пользователя </label>
                            <input type="text" class="form-control border-light-subtle py-2.5" id="name" name="name" placeholder="Введите имя..." required>
                        </div>

                        <div class="mb-3">
                            <label for="login" class="form-label fw-semibold text-secondary small text-uppercase tracking-wider">Login пользователя </label>
                            <input type="text" class="form-control border-light-subtle py-2.5" id="login" name="login" placeholder="Введите Login..." required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold text-secondary small text-uppercase tracking-wider">Email</label>
                            <input type="email" class="form-control border-light-subtle py-2.5" id="email" name="email" placeholder="example@mail.com" required>
                        </div>

                        <div class="mb-2">
                            <label for="password" class="form-label fw-semibold text-secondary small text-uppercase tracking-wider">Пароль</label>
                            <input type="password" class="form-control border-light-subtle py-2.5" id="password" name="password" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light p-3">
                        <button type="button" class="btn btn-light fw-semibold border px-4 py-2" data-bs-dismiss="modal">Отмена</button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px;">Сохранить аккаунт</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
