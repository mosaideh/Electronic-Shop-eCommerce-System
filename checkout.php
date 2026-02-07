<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

var_dump($_SERVER['REQUEST_METHOD']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fetch cart items from cookie
    $cartItems = json_decode($_COOKIE['cart'] ?? '[]', true);

    // Validate cart items
    if (empty($cartItems)) {
        header('Location: error.php?message=' . urlencode('Cart is empty'));
        exit;
    }

    // Ensure user is logged in
    if (!isset($_SESSION['user_id'])) {
        header('Location: error.php?message=' . urlencode('User not logged in'));
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Calculate total amount based on cart items
        $totalAmount = 0;
        foreach ($cartItems as $itemId) {
            $stmt = $pdo->prepare('SELECT price FROM items WHERE id = ?');
            $stmt->execute([$itemId]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($item) {
                $totalAmount += $item['price'];
            }
        }

        // Create a new order
        $stmt = $pdo->prepare('INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, ?)');
        $orderStatus = 'pending'; // Set initial status
        $stmt->execute([$_SESSION['user_id'], $totalAmount, $orderStatus]);
        $orderId = $pdo->lastInsertId();

        // Associate items with the order
        foreach ($cartItems as $itemId) {
            $stmt = $pdo->prepare('SELECT price FROM items WHERE id = ?');
            $stmt->execute([$itemId]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($item) {
                $stmt = $pdo->prepare('INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (?, ?, ?, ?)');
                $stmt->execute([$orderId, $itemId, 1, $item['price']]);
            }
        }

        // Commit transaction
        $pdo->commit();

        // Clear cart cookie
        setcookie('cart', json_encode([]), time() - 3600, '/'); // Expire cookie
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        // Log the error message
        error_log($e->getMessage());
        header('Location: error.php?message=' . urlencode('An error occurred: ' . $e->getMessage()));
        exit;
    }
} else {
    header('Location: confirmation.php');
    exit;
}
