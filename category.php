<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';
ob_start();
?>

<?php
$stmt = $pdo->query('SELECT * FROM categories');
$categories =  $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php
$itemsPerPage = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);

$offset = ($page - 1) * $itemsPerPage;

$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($categoryId <= 0) {
    echo "Invalid category ID.";
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM categories WHERE id = :id');
$stmt->execute(['id' => $categoryId]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$category) {
    echo "Category not found.";
    exit;
}

$totalItemsStmt = $pdo->prepare('SELECT COUNT(*) FROM items WHERE category_id = :category_id');
$totalItemsStmt->execute(['category_id' => $categoryId]);
$totalItems = $totalItemsStmt->fetchColumn();

$stmt = $pdo->prepare('SELECT `id`,`name`,`price`,`image_url` FROM items WHERE category_id = :category_id LIMIT :offset, :itemsPerPage');
$stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':itemsPerPage', $itemsPerPage, PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalPages = ceil($totalItems / $itemsPerPage);

?>

<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/partials/header.php'; ?>

<body class="bg-white text-gray-600 work-sans leading-normal text-base tracking-normal">
    <?php require __DIR__ . '/partials/nav.php'; ?>
    <?php require __DIR__ . '/partials/content/category.php'; ?>
    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>

<?php
// End output buffering and flush
ob_end_flush();
?>