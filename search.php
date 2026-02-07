<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';
ob_start();
?>

<?php
$stmt = $pdo->query('SELECT * FROM categories');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
$GLOBALS['categories'] = $categories;
?>

<?php
$itemsPerPage = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);

$query = isset($_GET['query']) ? $_GET['query'] : '';
$offset = ($page - 1) * $itemsPerPage;

$items = [];
$totalPages = 1;

try {
    if ($query) {
        // Prepare statements to prevent SQL injection and catch any errors
        $stmt = $pdo->prepare('SELECT * FROM items WHERE name LIKE CONVERT(:query USING latin1) COLLATE latin1_swedish_ci LIMIT :offset, :itemsPerPage');
        $stmt->bindValue(':query', '%' . $query . '%', PDO::PARAM_STR);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':itemsPerPage', $itemsPerPage, PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalItemsStmt = $pdo->prepare('SELECT COUNT(*) FROM items WHERE name LIKE CONVERT(:query USING latin1) COLLATE latin1_swedish_ci');
        $totalItemsStmt->execute([':query' => '%' . $query . '%']);
        $totalItems = $totalItemsStmt->fetchColumn();
        $totalPages = ceil($totalItems / $itemsPerPage);
    }
} catch (PDOException $e) {
    $items = [];
    $totalPages = 0;

    $items = null;
}

$GLOBALS['query'] = $query;
$GLOBALS['items'] = $items;
$GLOBALS['totalPages'] = $totalPages;
$GLOBALS['page'] = $page;
?>

<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/partials/header.php'; ?>

<body class="bg-white text-gray-600 work-sans leading-normal text-base tracking-normal">
    <?php require __DIR__ . '/partials/nav.php'; ?>
    <?php require __DIR__ . '/partials/content/search.php'; ?>
    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
<?php
ob_end_flush();
?>