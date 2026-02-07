<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

header('Content-Type: application/json');

$response = ['email' => '', 'uncompletedOrders' => []];

if ($session->get('user_id')) {
    $userId = $session->get('user_id');

    // Fetch user email
    $stmt = $pdo->prepare('SELECT email FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $response['email'] = $user['email'];
    }

    // Fetch uncompleted orders
    $stmt = $pdo->prepare('SELECT id, total_amount, status FROM orders WHERE user_id = ? AND status != "completed"');
    $stmt->execute([$userId]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($orders) {
        $response['uncompletedOrders'] = $orders;
    }
}

echo json_encode($response);
