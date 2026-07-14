<header class="main-header">
    <div class="header-title">
        <h1>Панель управления</h1>

    </div>

    <div class="header-actions">
        <div class="header-lang">
            <button class="l-btn active">RU</button>
            <button class="l-btn">EN</button>
        </div>

        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="logout-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" /></svg>
                Выйти
            </button>
        </form>
    </div>
</header>

<style>
    /* Стили для Хедера */
    .main-header {
        margin-left: 260px; /* Отступ равен ширине сайдбара */
        height: 80px;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px); /* Модный эффект размытия заднего плана */
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 40px;
        position: fixed;
        top: 0;
        right: 0;
        left: 0;
        z-index: 100;
    }

    .header-title h1 {
        font-size: 1.3rem;
        font-weight: 700;
        color: #0f172a;
    }

    .header-title p {
        font-size: 0.8rem;
        color: #64748b;
        margin-top: 2px;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .header-lang {
        display: flex;
        gap: 4px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 8px;
    }

    .l-btn {
        background: transparent;
        border: none;
        padding: 6px 12px;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
        color: #64748b;
        transition: all 0.2s ease;
    }

    .l-btn.active {
        background: white;
        color: #0f172a;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .logout-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #ef4444; /* Красный цвет для выхода */
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .logout-btn:hover {
        background: #fef2f2;
        border-color: #fca5a5;
    }

    .logout-btn svg {
        width: 16px;
        height: 16px;
    }
</style>
