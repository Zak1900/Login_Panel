<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в систему | Learn System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">

    <style>
        /* ==========================================================================
           1. СБРОС СТИЛЕЙ И ГЛОБАЛЬНЫЕ НАСТРОЙКИ
           ========================================================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            /* Мягкий размытый градиент на фоне как на картинке */
            background: radial-gradient(circle at 10% 20%, rgba(216, 230, 255, 0.6) 0%, rgba(244, 230, 255, 0.4) 90.1%);
            padding: 20px;
        }

        /* Переключатель языков в правом верхнем углу */
        .lang-switcher {
            position: absolute;
            top: 20px;
            right: 40px;
            display: flex;
            gap: 8px;
        }

        .lang-btn {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 6px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            color: #334155;
            transition: all 0.2s ease;
        }

        .lang-btn.active {
            background: #0f172a;
            color: white;
            border-color: #0f172a;
        }

        /* ==========================================================================
           2. ОСНОВНОЙ КОНТЕЙНЕР КАРТОЧКИ
           ========================================================================== */
        .auth-card {
            width: 100%;
            max-width: 960px;
            min-height: 540px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            display: flex;
            overflow: hidden; /* Чтобы углы левого блока скруглялись вместе с картой */
        }

        /* ==========================================================================
           3. ЛЕВАЯ ЧАСТЬ (ФИОЛЕТОВЫЙ ГРАДИЕНТ)
           ========================================================================== */
        .auth-left {
            flex: 1;
            /* Точный градиент из твоего дизайна */
            background: linear-gradient(135deg, #1e52db 0%, #791ecc 100%);
            color: white;
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .logo-block {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            background: #ff9800; /* Оранжевая иконка */
            color: white;
            font-weight: 900;
            font-size: 1.2rem;
            padding: 4px 12px;
            border-radius: 8px;
        }

        .logo-text {
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .promo-text h1 {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .promo-text p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            line-height: 1.5;
            max-width: 380px;
        }

        .auth-footer {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .auth-footer span {
            margin: 0 5px;
        }

        /* ==========================================================================
           4. ПРАВАЯ ЧАСТЬ (ФОРМА ВХОДА)
           ========================================================================== */
        .auth-right {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .form-header p {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 35px;
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .label-wrapper {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        label {
            font-size: 0.85rem;
            font-weight: 500;
            color: #334155;
        }

        label span {
            color: #ef4444; /* Красная звездочка для обязательных полей */
            margin-left: 3px;
        }

        .forgot-link {
            font-size: 0.85rem;
            color: #1e52db;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .input-control {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #0f172a;
            outline: none;
            transition: all 0.2s ease;
        }

        .input-control:focus {
            border-color: #1e52db;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(30, 82, 219, 0.1);
        }

        .btn-submit {
            width: 100%;
            background: #0f172a; /* Темная кнопка */
            color: white;
            border: none;
            padding: 16px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s ease;
        }

        .btn-submit:hover {
            background: #1e293b;
        }

        /* ==========================================================================
           5. АДАПТИВНОСТЬ ДЛЯ МОБИЛЬНЫХ УСТРОЙСТВ
           ========================================================================== */
        @media (max-width: 768px) {
            .auth-card {
                flex-direction: column;
                min-height: auto;
            }
            .auth-left {
                display: none; /* Скрываем левую панель на мобилках */
            }
            .auth-right {
                padding: 40px 20px;
            }
            .lang-switcher {
                right: 20px;
            }
        }
    </style>
</head>
<body>


<div class="auth-card">

    <div class="auth-left">
        <div class="logo-block">
            <span class="logo-icon">Z</span>
            <span class="logo-text">Learn System</span>
        </div>

        <div class="promo-text">
            <h1>Добро пожаловать в будущее управления</h1>
            <p>Современная ERP система для учебных центров нового поколения. Удобно, быстро и красиво.</p>
        </div>

        <div class="auth-footer">
            &copy; 2026 ApexCoders <span>&bull;</span> Все права защищены
        </div>
    </div>

    <div class="auth-right">
        <div class="form-header">
            <h2>Вход в систему</h2>
            <p>Введите ваши учетные данные для доступа к панели</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            @error('login')
            <div style="background-color: #ffeef0; color: #f43f5e; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; border: 1px solid #fca5a5;">
                {{ $message }}
            </div>
            @enderror

            <div class="form-group">
                <div class="label-wrapper">
                    <label for="login">Логин<span>*</span></label>
                </div>
                <input type="text" id="login" name="login" class="input-control" placeholder="admin" value="{{ old('login') }}" required autocomplete="username">
                @error('login')
                <div style="color: #f43f5e; font-size: 12px; margin-top: 5px;">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <div class="label-wrapper">
                    <label for="password">Пароль<span>*</span></label>
                    <a href="#" class="forgot-link">Забыли пароль?</a>
                </div>
                <input type="password" id="password" name="password" class="input-control" placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;" required autocomplete="current-password">
            </div>
            @error('password')
            <div style="color: #f43f5e; font-size: 12px; margin-top: 5px;">
                {{ $message }}
            </div>
            @enderror

            <button type="submit" class="btn-submit">Войти в аккаунт</button>
        </form>
    </div>

</div>

</body>
</html>
