<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';

$id = $_GET['id'] ?? 0;

// Initialize variables for error and success messages
$error = '';
$success = false;

if ($id) {
    try {
        $stmt = $pdo->prepare('DELETE FROM items WHERE id = ?');
        $stmt->execute([$id]);

        // Redirect to admin dashboard after successful deletion
        header('Location: admin.php');
        exit;
    } catch (PDOException $e) {
        $error = 'Error: ' . $e->getMessage();
    }
} else {
    $error = 'Invalid item ID.';
}
?>

<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/partials/header.php'; ?>

<body class="bg-gray-100 text-gray-900 font-sans leading-normal tracking-normal">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Delete Item</h1>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline"><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">Item successfully deleted.</span>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>