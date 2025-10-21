<?php
// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_NAME', 'u3230487_tickets_db');
define('DB_USER', 'u3230487_default');
define('DB_PASSWORD', 'kEje1agFPCkT92L6');

// Настройки сессии
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
session_start();

// Подключение к БД
function getDB() {
    static $db = null;
    if ($db === null) {
        try {
            $db = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER,
                DB_PASSWORD,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die("Ошибка подключения к БД: " . $e->getMessage());
        }
    }
    return $db;
}

// Функция для санитизации входных данных
function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}
?>