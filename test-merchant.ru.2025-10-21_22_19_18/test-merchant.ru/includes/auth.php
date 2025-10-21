<?php
require_once '../includes/config.php';

// Проверка авторизации
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Редирект если не авторизован
function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Регистрация нового организатора
function registerOrganizer($email, $password, $name, $phone = '') {
    $db = getDB();
    
    // Проверка что email свободен
    $stmt = $db->prepare("SELECT id FROM organizers WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'error' => 'Email уже занят'];
    }
    
    // Хеширование пароля
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    // Создание пользователя
    $stmt = $db->prepare("INSERT INTO organizers (email, password_hash, name, phone) VALUES (?, ?, ?, ?)");
    $stmt->execute([$email, $passwordHash, $name, $phone]);
    
    return ['success' => true, 'userId' => $db->lastInsertId()];
}

// Авторизация организатора
function loginOrganizer($email, $password) {
    $db = getDB();
    
    // Поиск пользователя
    $stmt = $db->prepare("SELECT id, email, password_hash, name FROM organizers WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        return ['success' => false, 'error' => 'Пользователь не найден'];
    }
    
    // Проверка пароля
    if (!password_verify($password, $user['password_hash'])) {
        return ['success' => false, 'error' => 'Неверный пароль'];
    }
    
    // Успешная авторизация
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['name'];
    
    return ['success' => true, 'user' => $user];
}

// Выход из системы
function logout() {
    $_SESSION = [];
    session_destroy();
}
?>