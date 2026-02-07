<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Destroy the session
session_destroy();

// Redirect to the login page or homepage
header('Location: home.php');
exit;
