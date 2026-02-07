<?php


require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

header('Content-Type: application/json');

$response = ['authenticated' => false, 'isAdmin' => false];

if ($session->get('user_id')) {
    $response['authenticated'] = true;
    $response['isAdmin'] = (bool)$session->get('is_admin');
}

echo json_encode($response);
