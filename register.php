<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

header('Content-Type: application/json');

$response = ['success' => false];

try {
    $data = json_decode(file_get_contents('php://input'), true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON');
    }

    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    if ($email && $password) {
        // Validate the email address
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['error'] = 'Invalid email format';
        } else {
            // Check if the email already exists in the database
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
            $stmt->execute([$email]);

            if ($stmt->fetchColumn() == 0) {
                // Hash the password and insert the new user into the database
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');

                if ($stmt->execute([$email, $hashedPassword])) {
                    $response['success'] = true;
                } else {
                    $response['error'] = 'Failed to insert user into database';
                }
            } else {
                $response['error'] = 'Email already registered';
            }
        }
    } else {
        $response['error'] = 'Email and password are required';
    }
} catch (Exception $e) {
    // Log the error for debugging
    error_log($e->getMessage());
    $response['error'] = $e->getMessage();
}

echo json_encode($response);
