<?php
require_once '../includes/auth.php';
requireAuth();

// Подключение к БД
require_once __DIR__ . '/../includes/config.php';
$db = getDB();

// Безопасное получение статистики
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
        $occupancy_rate = $tickets_sold > 0 ? round(($tickets_sold / 100) * 100) : 0; // Заглушка
    } else {
        // Значения по умолчанию если таблиц нет
        $events_count = 0;
        $tickets_sold = 0;
        $total_revenue = 0;
        $occupancy_rate = 0;
    }
    
} catch (PDOException $e) {
    // В случае ошибки используем значения по умолчанию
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
        /* Ваши стили остаются без изменений */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f5f7fa; color: #333; }
        .container { display: flex; min-height: 100vh; }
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
        }
        
        .container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Сайдбар */
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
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
        }
        
        .nav-item:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .nav-item.active {
            background: rgba(255,255,255,0.2);
            border-left: 4px solid #ff6b6b;
        }
        
        .nav-icon {
            width: 20px;
            text-align: center;
        }
        
        /* Основной контент */
        .main-content {
            flex: 1;
            padding: 30px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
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
        
        /* Статистика */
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
        
        /* Ближайшие мероприятия */
        .section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 1.4em;
            font-weight: 600;
            color: #333;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.3);
        }
        
        .events-list {
            display: grid;
            gap: 15px;
        }
        
        .event-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .event-item:hover {
            border-color: #667eea;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
        }
        
        .event-info h4 {
            margin-bottom: 5px;
            color: #333;
        }
        
        .event-meta {
            color: #666;
            font-size: 0.9em;
        }
        
        .event-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 500;
        }
        
        .status-published {
            background: #e8f5e8;
            color: #2e7d32;
        }
        
        .status-draft {
            background: #fff3e0;
            color: #f57c00;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Сайдбар -->
        <aside class="sidebar">
            <div class="logo">EventManager</div>
            <ul class="nav-menu">
                <li class="nav-item active">
                    <span class="nav-icon">📊</span>
                    <span>Главная</span>
                </li>
                <li class="nav-item">
                    <span class="nav-icon">🎭</span>
                    <span><a href="events.php" style="color: inherit; text-decoration: none;">Мероприятия</a></span>
                </li>
                <li class="nav-item">
                    <span class="nav-icon">🎫</span>
                    <span>Билеты</span>
                </li>
                <li class="nav-item">
                    <span class="nav-icon">📈</span>
                    <span>Аналитика</span>
                </li>
                <li class="nav-item">
                    <span class="nav-icon">⚙️</span>
                    <span>Настройки</span>
                </li>
                <li class="nav-item">
                    <span class="nav-icon">🔐</span>
                    <span><a href="../auth/logout.php" style="color: white; text-decoration: none;">Выйти</a></span>
                </li>
            </ul>
        </aside>

        <!-- Основной контент -->
        <main class="main-content">
            <!-- Шапка -->
            <header class="header">
                <h1>Добро пожаловать, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
                <div class="user-profile">
                    <div class="user-avatar"><?php echo mb_substr($_SESSION['user_name'], 0, 1); ?></div>
                    <div class="user-info">
                        <div class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                        <div class="user-role">Организатор</div>
                    </div>
                </div>
            </header>

            <!-- Статистика -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $events_count; ?></div>
                    <div class="stat-label">Всего мероприятий</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $tickets_sold; ?></div>
                    <div class="stat-label">Продано билетов</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($total_revenue, 0, '', ' '); ?> ₽</div>
                    <div class="stat-label">Общая выручка</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $occupancy_rate; ?>%</div>
                    <div class="stat-label">Заполняемость</div>
                </div>
            </div>

            <!-- Остальной код дашборда без изменений -->
            <section class="section">
                <div class="section-header">
                    <h2 class="section-title">Ближайшие мероприятия</h2>
                    <button class="btn btn-primary">+ Создать мероприятие</button>
                </div>
                
                <div class="events-list">
                    <div class="event-item">
                        <div class="event-info">
                            <h4>Концерт симфонического оркестра</h4>
                            <div class="event-meta">25 декабря 2024 • 19:00 • Большой зал филармонии</div>
                        </div>
                        <div class="event-status status-published">Опубликовано</div>
                    </div>
                    
                    <div class="event-item">
                        <div class="event-info">
                            <h4>Выставка современного искусства</h4>
                            <div class="event-meta">15 января 2025 • 10:00 • Галерея "Арт-пространство"</div>
                        </div>
                        <div class="event-status status-draft">Черновик</div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        // JavaScript код без изменений
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                
           //     const sectionName = this.querySelector('span:nth-child(2)').textContent;
             //   if (sectionName !== 'Главная' && sectionName !== 'Выйти') {
               //     alert('Раздел "' + sectionName + '" в разработке');
            //    }
            });
        });
    </script>
</body>
</html>