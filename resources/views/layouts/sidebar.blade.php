<aside class="sidebar">

    <div class="sidebar-logo">
        <span class="logo-icon">Z</span>
        <span class="logo-text">Learn System</span>
    </div>

    <nav class="sidebar-menu">

        @php
            $userRole = Auth::user() ? Auth::user()->role->value : '';
            $activeRole = request()->get('role');
        @endphp

        <a href="{{ route($userRole . '.dashboard') }}" class="menu-item {{ !$activeRole ? 'active' : '' }}">
            <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            Панель управления
        </a>

        @if($userRole === 'admin')
            <a href="{{ route('admin.dashboard', ['role' => 'manager']) }}" class="menu-item {{ $activeRole === 'manager' ? 'active' : '' }}">
                <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                </svg>
                Управление
            </a>
        @endif

        @if(in_array($userRole, ['admin', 'manager']))
            <a href="{{ route($userRole . '.dashboard', ['role' => 'teacher']) }}" class="menu-item {{ $activeRole === 'teacher' ? 'active' : '' }}">
                <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M12 13.49v.01m-6 5.621v-3.75a1.875 1.875 0 0 1 1.875-1.875h8.25A1.875 1.875 0 0 1 18 15.375v3.75M12 9.75a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" />
                </svg>
                Учителя
            </a>
        @endif

        @if(in_array($userRole, ['admin', 'manager', 'teacher']))
            <a href="{{ route($userRole . '.dashboard', ['role' => 'student']) }}" class="menu-item {{ $activeRole === 'student' ? 'active' : '' }}">
                <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
                Студенты
            </a>
        @endif

        <a href="#" class="menu-item">
            <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
            </svg>
            Курсы
        </a>

        <a href="#" class="menu-item">
            <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.43l-1.003.767a1.124 1.124 0 0 0-.417 1.03c.004.074.006.148.006.222 0 .074-.002.148-.006.222a1.124 1.124 0 0 0 .417 1.03l1.003.767a1.125 1.125 0 0 1 .26 1.43l-1.296 2.247a1.125 1.125 0 0 1-1.37.49l-1.216-.456a1.125 1.125 0 0 0-1.075.124c-.073.044-.146.086-.22.128c-.332.183-.582.495-.645.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281a1.125 1.125 0 0 0-.646-.87c-.074-.041-.146-.084-.22-.127a1.125 1.125 0 0 0-1.074-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.43l1.004-.767a1.122 1.122 0 0 0 .416-1.03c-.004-.074-.006-.148-.006-.222 0-.074.002-.148.006-.222a1.122 1.122 0 0 0-.416-1.03l-1.004-.767a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.49l1.216.456c.356.133.751.072 1.076-.124.072-.042.146-.084.218-.128c.332-.183.582-.495.646-.869l.214-1.28Z" />
            </svg>
            Настройки
        </a>
    </nav>

    <div class="sidebar-user">
        <div class="avatar">
            {{ Str::substr(Auth::user()->name ?? 'U', 0, 1) }}
        </div>
        <div class="user-info">
            <span class="user-name">{{ Auth::user()->name ?? 'Гость' }}</span>
            <span class="user-role">Роль: {{ Auth::user()->role ?? 'нет' }}</span>
        </div>
    </div>
</aside>

<style>
    /* Все твои стили без изменений — они идеальны */
    .sidebar * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
    }
    .sidebar {
        width: 260px;
        height: 100vh;
        background: #0f172a;
        color: #94a3b8;
        display: flex;
        flex-direction: column;
        padding: 24px;
        position: fixed;
        left: 0;
        top: 0;
        z-index: 1000;
        box-shadow: 4px 0 25px rgba(0, 0, 0, 0.05);
    }
    .sidebar-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 40px;
    }
    .sidebar-logo .logo-icon {
        background: #ff9800;
        color: white;
        font-weight: 900;
        font-size: 1.1rem;
        padding: 4px 10px;
        border-radius: 6px;
    }
    .sidebar-logo .logo-text {
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        letter-spacing: 0.5px;
    }
    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex-grow: 1;
    }
    .menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #94a3b8;
        text-decoration: none;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .menu-item:hover {
        background: rgba(255, 255, 255, 0.05);
        color: white;
    }
    .menu-item.active {
        background: linear-gradient(135deg, #1e52db 0%, #791ecc 100%);
        color: white;
    }
    .menu-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }
    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    .sidebar-user .avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #1e52db 0%, #791ecc 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 600;
        text-transform: uppercase;
    }
    .user-info {
        display: flex;
        flex-direction: column;
    }
    .user-name {
        color: white;
        font-size: 0.9rem;
        font-weight: 600;
    }
    .user-role {
        font-size: 0.75rem;
        color: #64748b;
        text-transform: capitalize;
    }
</style>
