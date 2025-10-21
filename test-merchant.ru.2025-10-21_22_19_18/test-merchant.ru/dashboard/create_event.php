<?php
require_once '../includes/auth.php';
requireAuth();

require_once __DIR__ . '/../includes/config.php';
$db = getDB();

$errors = [];
$success = false;

// Обработка формы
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
    <title>Создание мероприятия - EventManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1><i class="fas fa-plus-circle me-2"></i>Создание мероприятия</h1>
                    <a href="events.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Назад к списку
                    </a>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Название мероприятия *</label>
                                        <input type="text" class="form-control" name="title" required 
                                               value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Категория</label>
                                        <select class="form-select" name="category">
                                            <option value="">Выберите категорию</option>
                                            <option value="concert" <?php echo ($_POST['category'] ?? '') === 'concert' ? 'selected' : ''; ?>>Концерт</option>
                                            <option value="theater" <?php echo ($_POST['category'] ?? '') === 'theater' ? 'selected' : ''; ?>>Театр</option>
                                            <option value="sport" <?php echo ($_POST['category'] ?? '') === 'sport' ? 'selected' : ''; ?>>Спорт</option>
                                            <option value="conference" <?php echo ($_POST['category'] ?? '') === 'conference' ? 'selected' : ''; ?>>Конференция</option>
                                            <option value="other" <?php echo ($_POST['category'] ?? '') === 'other' ? 'selected' : ''; ?>>Другое</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Описание</label>
                                <textarea class="form-control" name="description" rows="4"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Дата и время *</label>
                                        <input type="datetime-local" class="form-control" name="event_date" required 
                                               value="<?php echo htmlspecialchars($_POST['event_date'] ?? ''); ?>">
                                    </div>
                                </div>
                                

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Название площадки</label>
                                        <input type="text" class="form-control" name="venue_name" 
                                               value="<?php echo htmlspecialchars($_POST['venue_name'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Адрес</label>
                                        <input type="text" class="form-control" name="location" 
                                               value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i>Создать мероприятие
                                </button>
                                <a href="events.php" class="btn btn-outline-secondary">
                                    Отмена
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>