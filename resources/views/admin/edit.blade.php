@extends('layouts.app_layouts')
@section('title', 'EditUser')
@section('content')
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card p-4 shadow-sm">
            <h2 class="mb-4">Редактирование пользователя</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label for="name" class="form-label">Имя</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="login" class="form-label">Логин</label>
                    <input type="text" id="login" name="login" class="form-control" value="{{ old('login', $user->login) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="role" class="form-label">Роль</label>
                    <select id="role" name="role" class="form-select" required>
                        <option value="manager" {{ $user->role->value === 'manager' ? 'selected' : '' }}>Менеджер</option>
                        <option value="teacher" {{ $user->role->value === 'teacher' ? 'selected' : '' }}>Преподаватель</option>
                        <option value="student" {{ $user->role->value === 'student' ? 'selected' : '' }}>Студент</option>
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label for="password" class="form-label">Новый пароль (оставь пустым, если не хочешь менять)</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Сохранить изменения</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Отмена</a>
                </div>
            </form>
        </div>
    </div>
@endsection
