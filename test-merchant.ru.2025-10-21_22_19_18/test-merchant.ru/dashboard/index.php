<?php
require_once '../includes/auth.php';
requireAuth();

require_once __DIR__ . '/../includes/config.php';
$db = getDB();

// Получаем базовую статистику для главной
try {
    // Проверяем существование таблицы events
    $stmt = $db->query("SELECT COUNT(*) as count FROM information_schema.tables 
                       WHERE table_schema = DATABASE() AND table_name = 'events'");
    $table_exists = $stmt->fetch()['count'] > 0;
    
    if ($table_exists) {
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM events WHERE organizer_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $events_count = $stmt->fetch()['count'];
        
        // Статистика по билетам
        $stmt = $db->prepare("
            SELECT COALESCE(SUM(t.quantity), 0) as tickets_sold,
                   COALESCE(SUM(t.price * t.quantity), 0) as total_revenue
            FROM tickets t
            INNER JOIN events e ON t.event_id = e.id
            WHERE e.organizer_id = ? AND t.status = 'paid'
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $stats = $stmt->fetch();
        
        $tickets_sold = $stats['tickets_sold'];
        $total_revenue = $stats['total_revenue'];
        $occupancy_rate = $tickets_sold > 0 ? round(($tickets_sold / 100) * 100) : 0;
        
    } else {
        $events_count = 0;
        $tickets_sold = 0;
        $total_revenue = 0;
        $occupancy_rate = 0;
    }
    
} catch (PDOException $e) {
    $events_count = 0;
    $tickets_sold = 0;
    $total_revenue = 0;
    $occupancy_rate = 0;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - EventManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            overflow-x: hidden;
        }
        
        .app-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Фиксированный сайдбар */
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 1000;
        }
        
        .logo {
            text-align: center;
            padding: 20px;
            font-size: 24px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 30px;
        }
        
        .nav-menu {
            list-style: none;
        }
        
        .nav-item {
            padding: 15px 25px;
            margin: 5px 0;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid transparent;
        }
        
        .nav-item:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .nav-item.active {
            background: rgba(255,255,255,0.2);
            border-left-color: #ff6b6b;
        }
        
        .nav-link {
            color: inherit;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
        }
        
        .nav-icon {
            width: 20px;
            text-align: center;
        }
        
        /* Основной контент */
        .main-content {
            flex: 1;
            margin-left: 250px;
            min-height: 100vh;
        }
        
        .content-area {
            padding: 30px;
        }
        
        /* Заголовок */
        .header {
            background: white;
            padding: 20px 30px;
            border-bottom: 1px solid #e0e0e0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #667eea;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }
        
        /* Контент секций */
        .section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9em;
        }
        
        /* Анимации */
        .tab-content {
            display: none;
            animation: fadeIn 0.3s ease;
        }
        
        .tab-content.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Загрузчик */
        .loader {
            display: none;
            text-align: center;
            padding: 40px;
        }
        
        .loader .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                margin-left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .app-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Фиксированный сайдбар -->
        <aside class="sidebar">
            <div class="logo">EventManager</div>
            <ul class="nav-menu">
                <li class="nav-item active" data-tab="dashboard">
                    <a href="#" class="nav-link" onclick="loadTab('dashboard')">
                        <span class="nav-icon">📊</span>
                        <span>Главная</span>
                    </a>
                </li>
                <li class="nav-item" data-tab="events">
                    <a href="#" class="nav-link" onclick="loadTab('events')">
                        <span class="nav-icon">🎭</span>
                        <span>Мероприятия</span>
                    </a>
                </li>
                <li class="nav-item" data-tab="tickets">
                    <a href="#" class="nav-link" onclick="loadTab('tickets')">
                        <span class="nav-icon">🎫</span>
                        <span>Билеты</span>
                    </a>
                </li>
                <li class="nav-item" data-tab="analytics">
                    <a href="#" class="nav-link" onclick="loadTab('analytics')">
                        <span class="nav-icon">📈</span>
                        <span>Аналитика</span>
                    </a>
                </li>
                <li class="nav-item" data-tab="settings">
                    <a href="#" class="nav-link" onclick="loadTab('settings')">
                        <span class="nav-icon">⚙️</span>
                        <span>Настройки</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../auth/logout.php" class="nav-link">
                        <span class="nav-icon">🔐</span>
                        <span>Выйти</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Основной контент -->
        <main class="main-content">
            <!-- Шапка -->
            <header class="header">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="mb-0" id="currentTabTitle">Главная</h1>
                    <div class="user-profile">
                        <div class="user-avatar"><?php echo mb_substr($_SESSION['user_name'], 0, 1); ?></div>
                        <div class="user-info">
                            <div class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                            <div class="user-role">Организатор</div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Область контента -->
            <div class="content-area">
                <!-- Загрузчик -->
                <div class="loader" id="loader">
                    <div class="spinner"></div>
                    <p>Загрузка...</p>
                </div>

                <!-- Вкладки контента -->
                <div id="tab-dashboard" class="tab-content active">
                    <?php include 'sections/dashboard.php'; ?>
                </div>

                <div id="tab-events" class="tab-content">
                    <?php include 'sections/events.php'; ?>
                </div>

                <div id="tab-tickets" class="tab-content">
                    <?php include 'sections/tickets.php'; ?>
                </div>

                <div id="tab-analytics" class="tab-content">
                    <?php include 'sections/analytics.php'; ?>
                </div>

                <div id="tab-settings" class="tab-content">
                    <?php include 'sections/settings.php'; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Модальные окна -->
    <div class="modal fade" id="createEventModal" tabindex="-1" aria-hidden="true">
        <!-- Содержимое модального окна создания мероприятия -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Функция загрузки вкладки
        function loadTab(tabName) {
            // Показываем loader
            document.getElementById('loader').style.display = 'block';
            
            // Скрываем все вкладки
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Убираем активный класс у всех пунктов меню
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Активируем текущий пункт меню
            document.querySelector(`.nav-item[data-tab="${tabName}"]`).classList.add('active');
            
            // Обновляем заголовок
            const titles = {
                'dashboard': 'Главная',
                'events': 'Мероприятия',
                'tickets': 'Билеты',
                'analytics': 'Аналитика',
                'settings': 'Настройки'
            };
            document.getElementById('currentTabTitle').textContent = titles[tabName];
            
            // Имитация загрузки (в реальности будет AJAX)
            setTimeout(() => {
                document.getElementById('loader').style.display = 'none';
                document.getElementById(`tab-${tabName}`).classList.add('active');
                
                // Если это вкладка мероприятий, инициализируем модальное окно
                if (tabName === 'events') {
                    if (typeof initEventsPage === 'function') {
                        initEventsPage();
                    }
                }
            }, 300);
        }

        // Обработчики для навигации
        document.addEventListener('DOMContentLoaded', function() {
            // Обработка начальной загрузки
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');
            
            if (tab && ['events', 'tickets', 'analytics', 'settings'].includes(tab)) {
                loadTab(tab);
            }
            
            // Обработка кнопки "Назад" в браузере
            window.addEventListener('popstate', function(event) {
                if (event.state && event.state.tab) {
                    loadTab(event.state.tab);
                }
            });
        });

        // Функции для конкретных вкладок
        function initEventsPage() {
            // Инициализация страницы мероприятий
            console.log('Events page initialized');
        }

        // Глобальные функции
        function showModal(modalId) {
            const modal = new bootstrap.Modal(document.getElementById(modalId));
            modal.show();
        }
    </script>
</body>
</html>