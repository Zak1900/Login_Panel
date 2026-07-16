@extends('layouts.app_layouts')
@section('title', 'Редактирование пользователя')

@section('content')
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card p-4 shadow-sm" style="border-radius: 12px; border: none;">
            <h2 class="mb-4 fw-bold" style="font-size: 22px; color: #0f172a;">Редактирование пользователя</h2>

            @if ($errors->any())
                <div class="alert alert-danger" style="border-radius: 8px;">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('manager.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label for="name" class="form-label text-secondary fw-semibold" style="font-size: 13px;">Имя</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required style="border-radius: 6px;">
                </div>

                <div class="form-group mb-3">
                    <label for="login" class="form-label text-secondary fw-semibold" style="font-size: 13px;">Логин</label>
                    <input type="text" id="login" name="login" class="form-control" value="{{ old('login', $user->login) }}" required style="border-radius: 6px;">
                </div>

                <div class="form-group mb-3">
                    <label for="email" class="form-label text-secondary fw-semibold" style="font-size: 13px;">E-mail</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required style="border-radius: 6px;">
                </div>

                <div class="form-group mb-3">
                    <label for="role" class="form-label text-secondary fw-semibold" style="font-size: 13px;">Роль</label>
                    <select id="role" name="role" class="form-select" required style="border-radius: 6px;">
                        <option value="teacher" {{ $user->role->value === 'teacher' ? 'selected' : '' }}>Преподаватель</option>
                        <option value="student" {{ $user->role->value === 'student' ? 'selected' : '' }}>Студент</option>
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label for="password" class="form-label text-secondary fw-semibold" style="font-size: 13px;">Новый пароль (оставь пустым, если не хочешь менять)</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" style="border-radius: 6px;">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold" style="border-radius: 6px; background-color: #0d6efd;">Сохранить изменения</button>
                    <a href="{{ route('manager.dashboard') }}" class="btn btn-light fw-semibold" style="border-radius: 6px;">Отмена</a>
                </div>
            </form>
        </div>
    </div>
@endsection
