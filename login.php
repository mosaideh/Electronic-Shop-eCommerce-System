<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

header('Content-Type: application/json');

$response = ['authenticated' => false, 'isAdmin' => false];

try {
    $data = json_decode(file_get_contents('php://input'), true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON');
    }

    $email = $data['username'] ?? '';
    $password = $data['password'] ?? '';

    // Validate the email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['error'] = 'Invalid email format';
    } elseif (!$password) {
        $response['error'] = 'Password is required';
    } else {
        // Check if the email exists in the database
        $stmt = $pdo->prepare('SELECT id, email, password_hash AS password, is_admin FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Set session variables
            $session->set('user_id', $user['id']);
            $session->set('is_admin', $user['is_admin']);
            $response['authenticated'] = true;
            $response['isAdmin'] = (bool)$user['is_admin'];
        } else {
            $response['error'] = 'Invalid email or password';
        }
    }
} catch (Exception $e) {
    // Log the error for debugging
    error_log($e->getMessage());
    $response['error'] = 'An error occurred during login';
}

echo json_encode($response);
