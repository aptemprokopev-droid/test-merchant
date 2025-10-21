<?php
require_once '../includes/auth.php';
requireAuth();

require_once __DIR__ . '/../includes/config.php';
$db = getDB();

// Получаем мероприятия текущего организатора
$stmt = $db->prepare("
    SELECT * FROM events 
    WHERE organizer_id = ? 
    ORDER BY created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$events = $stmt->fetchAll();

// Получаем типы билетов для каждого мероприятия
$ticket_types = [];
foreach ($events as $event) {
    $stmt = $db->prepare("SELECT * FROM ticket_types WHERE event_id = ?");
    $stmt->execute([$event['id']]);
    $ticket_types[$event['id']] = $stmt->fetchAll();
}

// Обработка удаления мероприятия
if (isset($_POST['delete_event'])) {
    $event_id = (int)$_POST['event_id'];
    
    $stmt = $db->prepare("SELECT id FROM events WHERE id = ? AND organizer_id = ?");
    $stmt->execute([$event_id, $_SESSION['user_id']]);
    
    if ($stmt->fetch()) {
        $delete_stmt = $db->prepare("DELETE FROM events WHERE id = ?");
        $delete_stmt->execute([$event_id]);
        header("Location: events.php?deleted=1");
        exit;
    }
}

// Обработка добавления типа билета
if (isset($_POST['add_ticket_type'])) {
    $event_id = (int)$_POST['event_id'];
    $name = trim($_POST['ticket_name']);
    $price = (float)$_POST['ticket_price'];
    $quantity = (int)$_POST['ticket_quantity'];
    $description = trim($_POST['ticket_description']);

    // Проверяем, что мероприятие принадлежит пользователю
    $stmt = $db->prepare("SELECT id FROM events WHERE id = ? AND organizer_id = ?");
    $stmt->execute([$event_id, $_SESSION['user_id']]);
    
    if ($stmt->fetch() && $price > 0 && $quantity > 0 && !empty($name)) {
        try {
            $stmt = $db->prepare("
                INSERT INTO ticket_types (event_id, name, price, quantity, description)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$event_id, $name, $price, $quantity, $description]);
            header("Location: events.php?ticket_added=1");
            exit;
        } catch (PDOException $e) {
            $error = 'Ошибка при добавлении типа билета';
        }
    } else {
        $error = 'Неверные данные';
    }
}

// Обработка удаления типа билета
if (isset($_POST['delete_ticket_type'])) {
    $ticket_type_id = (int)$_POST['ticket_type_id'];
    
    // Проверяем принадлежность типа билета пользователю
    $stmt = $db->prepare("
        SELECT tt.id FROM ticket_types tt
        JOIN events e ON tt.event_id = e.id
        WHERE tt.id = ? AND e.organizer_id = ?
    ");
    $stmt->execute([$ticket_type_id, $_SESSION['user_id']]);
    
    if ($stmt->fetch()) {
        $delete_stmt = $db->prepare("DELETE FROM ticket_types WHERE id = ?");
        $delete_stmt->execute([$ticket_type_id]);
        header("Location: events.php?ticket_deleted=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мероприятия - EventManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .ticket-type-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
        }
        .ticket-type-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .add-ticket-form {
            background: #e9ecef;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <!-- Заголовок и кнопка создания -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-calendar-alt me-2"></i>Мои мероприятия</h1>
            <a href="../dashboard/index.php" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createEventModal">
                <i class="fas fa-plus me-2"></i>Создать мероприятие
            </a>
        </div>

        <!-- Уведомления -->
        <?php if (isset($_GET['created'])): ?>
            <div class="alert alert-success">Мероприятие успешно создано!</div>
        <?php endif; ?>
        <?php if (isset($_GET['ticket_added'])): ?>
            <div class="alert alert-success">Тип билета добавлен!</div>
        <?php endif; ?>
        <?php if (isset($_GET['ticket_deleted'])): ?>
            <div class="alert alert-info">Тип билета удален!</div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Список мероприятий -->
        <div class="events-list">
            <?php if (empty($events)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-plus fa-3x text-muted mb-3"></i>
                    <h3>У вас пока нет мероприятий</h3>
                    <a href="../dashboard/index.php" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createEventModal">
                        Создать мероприятие
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($events as $event): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="mb-0"><?php echo htmlspecialchars($event['title']); ?></h3>
                                <div>
                                    <span class="badge bg-<?php echo $event['status'] === 'published' ? 'success' : 'warning'; ?>">
                                        <?php echo $event['status'] === 'published' ? 'Опубликовано' : 'Черновик'; ?>
                                    </span>
                                    <a href="edit_event.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-primary ms-2">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить мероприятие?')">
                                        <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                        <button type="submit" name="delete_event" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <p class="text-muted"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p><strong>📅 Дата:</strong> <?php echo date('d.m.Y H:i', strtotime($event['event_date'])); ?></p>
                                    <p><strong>📍 Место:</strong> <?php echo htmlspecialchars($event['venue_name']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>🏷️ Категория:</strong> <?php echo htmlspecialchars($event['category']); ?></p>
                                    <p><strong>📌 Адрес:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
                                </div>
                            </div>

                            <!-- Управление типами билетов -->
                            <div class="mt-4">
                                <h5><i class="fas fa-ticket-alt me-2"></i>Типы билетов</h5>
                                
                                <?php if (!empty($ticket_types[$event['id']])): ?>
                                    <?php foreach ($ticket_types[$event['id']] as $ticket): ?>
                                        <div class="ticket-type-card">
                                            <div class="ticket-type-header">
                                                <strong><?php echo htmlspecialchars($ticket['name']); ?></strong>
                                                <div>
                                                    <span class="badge bg-primary"><?php echo number_format($ticket['price'], 0, '', ' '); ?> ₽</span>
                                                    <span class="badge bg-secondary"><?php echo $ticket['quantity']; ?> шт.</span>
                                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить этот тип билета?')">
                                                        <input type="hidden" name="ticket_type_id" value="<?php echo $ticket['id']; ?>">
                                                        <button type="submit" name="delete_ticket_type" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                            <?php if (!empty($ticket['description'])): ?>
                                                <p class="mb-1"><?php echo htmlspecialchars($ticket['description']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>Нет добавленных типов билетов
                                    </div>
                                <?php endif; ?>

                                <!-- Форма добавления типа билета -->
                                <div class="add-ticket-form">
                                    <h6><i class="fas fa-plus-circle me-2"></i>Добавить тип билета</h6>
                                    <form method="POST" class="row g-2">
                                        <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                        
                                        <div class="col-md-3">
                                            <input type="text" name="ticket_name" class="form-control form-control-sm" 
                                                   placeholder="Название типа" required>
                                        </div>
                                        
                                        <div class="col-md-2">
                                            <input type="number" name="ticket_price" class="form-control form-control-sm" 
                                                   placeholder="Цена" min="0" step="0.01" required>
                                        </div>
                                        
                                        <div class="col-md-2">
                                            <input type="number" name="ticket_quantity" class="form-control form-control-sm" 
                                                   placeholder="Количество" min="1" required>
                                        </div>
                                        
                                        <div class="col-md-3">
                                            <input type="text" name="ticket_description" class="form-control form-control-sm" 
                                                   placeholder="Описание (опционально)">
                                        </div>
                                        
                                        <div class="col-md-2">
                                            <button type="submit" name="add_ticket_type" class="btn btn-sm btn-success w-100">
                                                <i class="fas fa-plus"></i> Добавить
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>