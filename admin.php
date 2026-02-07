<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';
ob_start();

if (!$session->isAuthenticated() || !$session->isAdmin()) {
    header('Location: home.php');
    exit;
}


// Fetch categories for dropdown
$categories = $pdo->query('SELECT id, name FROM categories')->fetchAll(PDO::FETCH_ASSOC);

// Fetch items for listing
$items = $pdo->query('SELECT items.id, items.name, items.price, categories.name AS category_name
FROM items
JOIN categories ON items.category_id = categories.id')->fetchAll(PDO::FETCH_ASSOC);

// Fetch orders for listing
$orders = $pdo->query('SELECT orders.id, orders.user_id, orders.total_amount, orders.status, orders.created_at
FROM orders')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 text-gray-900 font-sans leading-normal tracking-normal">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

        <!-- Logout Button -->
        <div class="mb-6 text-right">
            <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600">Logout</a>
        </div>

        <!-- Add New Item -->
        <section class="mb-8">
            <h2 class="text-2xl font-semibold mb-4">Add New Item</h2>
            <form action="add_item.php" method="post" class="bg-white p-6 rounded-lg shadow-md">
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 font-medium mb-2">Item Name:</label>
                    <input type="text" id="name" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                </div>
                <div class="mb-4">
                    <label for="price" class="block text-gray-700 font-medium mb-2">Price:</label>
                    <input type="number" id="price" name="price" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                </div>
                <div class="mb-4">
                    <label for="category" class="block text-gray-700 font-medium mb-2">Category:</label>
                    <select id="category" name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Add Item</button>
            </form>
        </section>

        <!-- List Items -->
        <section class="mb-8">
            <h2 class="text-2xl font-semibold mb-4">Items</h2>
            <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
                <thead>
                    <tr class="w-full bg-gray-200 border-b border-gray-300">
                        <th class="py-2 px-4 text-left">ID</th>
                        <th class="py-2 px-4 text-left">Name</th>
                        <th class="py-2 px-4 text-left">Price</th>
                        <th class="py-2 px-4 text-left">Category</th>
                        <th class="py-2 px-4 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr class="border-b border-gray-300">
                            <td class="py-2 px-4"><?= htmlspecialchars($item['id']) ?></td>
                            <td class="py-2 px-4"><?= htmlspecialchars($item['name']) ?></td>
                            <td class="py-2 px-4"><?= htmlspecialchars($item['price']) ?></td>
                            <td class="py-2 px-4"><?= htmlspecialchars($item['category_name']) ?></td>
                            <td class="py-2 px-4">
                                <a href="edit_item.php?id=<?= $item['id'] ?>" class="text-blue-500 hover:underline">Edit</a>
                                <a href="delete_item.php?id=<?= $item['id'] ?>" class="text-red-500 hover:underline ml-4">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <!-- List Orders -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Orders</h2>
            <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
                <thead>
                    <tr class="w-full bg-gray-200 border-b border-gray-300">
                        <th class="py-2 px-4 text-left">ID</th>
                        <th class="py-2 px-4 text-left">User ID</th>
                        <th class="py-2 px-4 text-left">Total Amount</th>
                        <th class="py-2 px-4 text-left">Status</th>
                        <th class="py-2 px-4 text-left">Created At</th>
                        <th class="py-2 px-4 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr class="border-b border-gray-300">
                            <td class="py-2 px-4"><?= htmlspecialchars($order['id']) ?></td>
                            <td class="py-2 px-4"><?= htmlspecialchars($order['user_id']) ?></td>
                            <td class="py-2 px-4"><?= htmlspecialchars($order['total_amount']) ?></td>
                            <td class="py-2 px-4"><?= htmlspecialchars($order['status']) ?></td>
                            <td class="py-2 px-4"><?= htmlspecialchars($order['created_at']) ?></td>
                            <td class="py-2 px-4">
                                <a href="view_order.php?id=<?= $order['id'] ?>" class="text-blue-500 hover:underline">View Details</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>

</body>

</html>

<?php
ob_end_flush();
?>