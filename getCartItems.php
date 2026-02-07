<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

// Retrieve IDs from POST data
$data = json_decode(file_get_contents('php://input'), true);
$ids = $data['ids'] ?? [];

// Prepare response
$response = ['items' => []];

if (!empty($ids)) {
    // Prepare SQL query to fetch items
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $response['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Output JSON response
header('Content-Type: application/json');
echo json_encode($response);
