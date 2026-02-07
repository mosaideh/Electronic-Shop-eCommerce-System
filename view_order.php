<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

// Get the order ID from the query string
$order_id = $_GET['id'] ?? 0;

// Fetch order details
$order = $pdo->prepare('SELECT * FROM orders WHERE id = ?');
$order->execute([$order_id]);
$order = $order->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die('Order not found');
}

// Fetch order items
$order_items = $pdo->prepare('SELECT order_items.*, items.name AS item_name
                               FROM order_items
                               JOIN items ON order_items.item_id = items.id
                               WHERE order_items.order_id = ?');
$order_items->execute([$order_id]);
$order_items = $order_items->fetchAll(PDO::FETCH_ASSOC);

// Handle "Mark as Complete" button click
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mark_complete'])) {
        $update = $pdo->prepare('UPDATE orders SET status = "completed" WHERE id = ?');
        $update->execute([$order_id]);

        // Redirect to avoid form resubmission
        header("Location: view_order.php?id=" . $order_id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/partials/header.php'; ?>

<body class="bg-gray-100 text-gray-900 font-sans leading-normal tracking-normal">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Order Details</h1>
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <p class="text-lg font-semibold"><strong>Order ID:</strong> <?= htmlspecialchars($order['id']) ?></p>
            <p class="text-lg font-semibold"><strong>User ID:</strong> <?= htmlspecialchars($order['user_id']) ?></p>
            <p class="text-lg font-semibold"><strong>Total Amount:</strong> $<?= htmlspecialchars(number_format($order['total_amount'], 2)) ?></p>
            <p class="text-lg font-semibold"><strong>Status:</strong> <?= htmlspecialchars($order['status']) ?></p>
            <p class="text-lg font-semibold"><strong>Created At:</strong> <?= htmlspecialchars(date('F j, Y, g:i a', strtotime($order['created_at']))) ?></p>

            <!-- Mark as Complete Button -->
            <?php if ($order['status'] === 'pending'): ?>
                <form action="view_order.php?id=<?= $order_id ?>" method="post" class="mt-4">
                    <button type="submit" name="mark_complete" class="bg-green-500 text-white px-4 py-2 rounded-lg shadow hover:bg-green-600">
                        Mark as Complete
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <h2 class="text-2xl font-semibold mb-4">Order Items</h2>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
                <thead class="bg-gray-200 border-b border-gray-300">
                    <tr>
                        <th class="py-2 px-4 text-left">Item Name</th>
                        <th class="py-2 px-4 text-left">Quantity</th>
                        <th class="py-2 px-4 text-left">Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                        <tr class="border-b border-gray-300">
                            <td class="py-2 px-4"><?= htmlspecialchars($item['item_name']) ?></td>
                            <td class="py-2 px-4"><?= htmlspecialchars($item['quantity']) ?></td>
                            <td class="py-2 px-4">$<?= htmlspecialchars(number_format($item['price'], 2)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>