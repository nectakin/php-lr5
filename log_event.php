<?php
header("Content-Type: application/json; charset=utf-8");
date_default_timezone_set('Europe/Kiev');

// Якщо GET — показуємо інфо, а не помилку
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        "status" => "OK",
        "message" => "log_event.php працює. Надсилайте POST-запит."
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// Якщо НЕ POST — теж попереджаємо
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Invalid method"], JSON_UNESCAPED_UNICODE);
    exit;
}

// Перевірка даних
$data = json_decode($_POST['data'] ?? '', true);
if (!$data) {
    echo json_encode(["error" => "No valid data"], JSON_UNESCAPED_UNICODE);
    exit;
}

// Файл для зберігання
$file = __DIR__ . "/events_immediate.json";

// Якщо нема файлу — створюємо порожній
if (!file_exists($file)) {
    file_put_contents($file, "[]");
}

// Зчитуємо масив
$arr = json_decode(file_get_contents($file), true);
$arr[] = $data;

// Записуємо назад
file_put_contents($file, json_encode($arr, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

// Відповідь
echo json_encode(["status" => "OK"], JSON_UNESCAPED_UNICODE);
