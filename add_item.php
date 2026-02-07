<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

// Initialize variables
$categories = [];
$error = '';
$success = false;

// Fetch categories for dropdown
try {
    $categories = $pdo->query('SELECT id, name FROM categories')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Unable to fetch categories: ' . $e->getMessage();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? '';
    $category_id = $_POST['category_id'] ?? '';

    if ($name && $price && $category_id) {
        try {
            $stmt = $pdo->prepare('INSERT INTO items (name, price, category_id) VALUES (?, ?, ?)');
            $stmt->execute([$name, $price, $category_id]);

            // Redirect to admin dashboard after successful insertion
            header('Location: admin.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    } else {
        $error = 'All fields are required.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/partials/header.php'; ?>

<body class="bg-gray-100 text-gray-900 font-sans leading-normal tracking-normal">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Add New Item</h1>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline"><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="mb-4">
                    <label for="name" class="block text-lg font-semibold mb-2">Item Name:</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>
                <div class="mb-4">
                    <label for="price" class="block text-lg font-semibold mb-2">Price:</label>
                    <input type="number" id="price" name="price" step="0.01" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                </div>
                <div class="mb-4">
                    <label for="category" class="block text-lg font-semibold mb-2">Category:</label>
                    <select id="category" name="category_id" required class="w-full border border-gray-300 rounded-md px-3 py-2">
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= htmlspecialchars($category['id']) ?>" <?= isset($_POST['category_id']) && $_POST['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md shadow hover:bg-blue-600">
                    Add Item
                </button>
            </form>
        </div>
    </div>

</body>

</html>