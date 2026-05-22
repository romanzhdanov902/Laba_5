<?php
require_once 'script.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->query("SELECT * FROM subscriptions ORDER BY id DESC");
    $items = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'items' => $items
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $plan = trim($_POST['plan'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;

    if ($name === '' || $phone === '' || $email === '' || $plan === '') {
        echo json_encode([
            'success' => false,
            'message' => 'Заполните все обязательные поля.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Некорректный email.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO subscriptions (name, phone, email, plan, message, newsletter)
        VALUES (:name, :phone, :email, :plan, :message, :newsletter)
    ");

    $stmt->execute([
        ':name' => $name,
        ':phone' => $phone,
        ':email' => $email,
        ':plan' => $plan,
        ':message' => $message,
        ':newsletter' => $newsletter
    ]);

    $stmt = $pdo->query("SELECT * FROM subscriptions ORDER BY id DESC");
    $items = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'message' => 'Данные успешно сохранены.',
        'items' => $items
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

echo json_encode([
    'success' => false,
    'message' => 'Метод запроса не поддерживается.'
], JSON_UNESCAPED_UNICODE);



