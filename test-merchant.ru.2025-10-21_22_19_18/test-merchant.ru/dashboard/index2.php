<?php
require_once '../includes/auth.php';
requireAuth();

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
        $occupancy_rate = $tickets_sold > 0 ? round(($tickets_sold / 100) * 100) : 0;
        
        // Получаем последние мероприятия
        $stmt = $db->prepare("
            SELECT * FROM events 
            WHERE organizer_id = ? 
            ORDER BY created_at DESC 
            LIMIT 5
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $recent_events = $stmt->fetchAll();
        
    } else {
        // Значения по умолчанию если таблиц нет
        $events_count = 0;
        $tickets_sold = 0;
        $total_revenue = 0;
        $occupancy_rate = 0;
        $recent_events = [];
    }
    
} catch (PDOException $e) {
    // В случае ошибки используем значения по умолчанию
    $events_count = 0;
    $tickets_sold = 0;
    $total_revenue = 0;
    $occupancy_rate = 0;
    $recent_events = [];
}

// Обработка создания мероприятия (БЕЗ цены и количества)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_event'])) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $venue_name = trim($_POST['venue_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $category = trim($_POST['category'] ?? '');

    if (!empty($title) && !empty($event_date)) {
        try {
            $stmt = $db->prepare("
                INSERT INTO events 
                (organizer_id, title, description, event_date, venue_name, location, category, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'draft')
            ");
            
            $stmt->execute([
                $_SESSION['user_id'],
                $title,
                $description,
                $event_date,
                $venue_name,
                $location,
                $category
            ]);
            
            header("Location: index.php?created=1");
            exit;
            
        } catch (PDOException $e) {
            $error_message = 'Ошибка при создании мероприятия: ' . $e->getMessage();
        }
    } else {
        $error_message = 'Заполните все обязательные поля';
    }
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
        
        /* Стили для мероприятий */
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
        
        /* Модальное окно */
        .modal-content {
            border-radius: 15px;
            border: none;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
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

            <!-- Уведомления -->
            <?php if (isset($_GET['created'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Мероприятие успешно создано!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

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

            <!-- Ближайшие мероприятия -->
            <section class="section">
                <div class="section-header">
                    <h2 class="section-title">Ближайшие мероприятия</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createEventModal">
                        <i class="fas fa-plus me-2"></i>Создать мероприятие
                    </button>
                </div>
                
                <div class="events-list">
                    <?php if (empty($recent_events)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-plus fa-2x text-muted mb-3"></i>
                            <p class="text-muted">У вас пока нет мероприятий</p>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createEventModal">
                                Создать первое мероприятие
                            </button>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recent_events as $event): ?>
                            <div class="event-item">
                                <div class="event-info">
                                    <h4><?php echo htmlspecialchars($event['title']); ?></h4>
                                    <div class="event-meta">
                                        <?php echo date('d.m.Y H:i', strtotime($event['event_date'])); ?> • 
                                        <?php echo htmlspecialchars($event['venue_name']); ?>
                                    </div>
                                </div>
                                <div class="event-status status-<?php echo $event['status']; ?>">
                                    <?php 
                                    $statuses = [
                                        'draft' => 'Черновик',
                                        'published' => 'Опубликовано', 
                                        'cancelled' => 'Отменено'
                                    ];
                                    echo $statuses[$event['status']];
                                    ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Другие секции дашборда -->
            <section class="section">
                <div class="section-header">
                    <h2 class="section-title">Быстрые действия</h2>
                </div>
                <div class="d-grid gap-2 d-md-flex">
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createEventModal">
                        <i class="fas fa-plus me-2"></i>Новое мероприятие
                    </button>
                    <a href="events.php" class="btn btn-outline-secondary">
                        <i class="fas fa-list me-2"></i>Все мероприятия
                    </a>
                    <button class="btn btn-outline-info">
                        <i class="fas fa-chart-line me-2"></i>Статистика
                    </button>
                </div>
            </section>
        </main>
    </div>

    <!-- Модальное окно создания мероприятия -->
    <div class="modal fade" id="createEventModal" tabindex="-1" aria-labelledby="createEventModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createEventModalLabel">
                        <i class="fas fa-plus-circle me-2"></i>Создание мероприятия
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createEventForm" method="POST">
                        <input type="hidden" name="create_event" value="1">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Название мероприятия *</label>
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Категория</label>
                                    <select class="form-select" name="category">
                                        <option value="">Выберите категорию</option>
                                        <option value="concert">Концерт</option>
                                        <option value="theater">Театр</option>
                                        <option value="sport">Спорт</option>
                                        <option value="conference">Конференция</option>
                                        <option value="other">Другое</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Описание</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Опишите ваше мероприятие..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Дата и время *</label>
                                    <input type="datetime-local" class="form-control" name="event_date" required>
                                </div>
                            </div>


                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Название площадки</label>
                                    <input type="text" class="form-control" name="venue_name" placeholder="Например: Концертный зал">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Адрес</label>
                                    <input type="text" class="form-control" name="location" placeholder="Адрес проведения">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" form="createEventForm" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Создать мероприятие
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Обработка модального окна
        const eventModal = new bootstrap.Modal(document.getElementById('createEventModal'));
        
        // Можно добавить дополнительную логику здесь
        document.getElementById('createEventForm').addEventListener('submit', function() {
            // Можно добавить прелоадер или валидацию
        });

        // Простая логика для навигации
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                
                const sectionName = this.querySelector('span:nth-child(2)').textContent;
                if (sectionName !== 'Главная' && sectionName !== 'Выйти' && !this.querySelector('a')) {
                    alert('Раздел "' + sectionName + '" в разработке');
                }
            });
        });

        // Анимация кнопок
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>