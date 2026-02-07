<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

header('Content-Type: application/json');

$itemId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($itemId <= 0) {
    echo json_encode(['error' => 'Invalid item ID']);
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM items WHERE id = :id');
$stmt->execute(['id' => $itemId]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    echo json_encode(['error' => 'Item not found']);
    exit;
}

echo json_encode($item);
