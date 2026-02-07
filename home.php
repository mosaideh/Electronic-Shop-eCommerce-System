<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/bootstrap/bootstrap.php';
ob_start();
?>

<?php
$stmt = $pdo->query('SELECT * FROM categories');
$categories =  $stmt->fetchAll(PDO::FETCH_ASSOC);
$GLOBALS['categories'] = $categories;
?>

<?php
$itemsPerPage = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);

$offset = ($page - 1) * $itemsPerPage;

$totalItemsStmt = $pdo->query('SELECT COUNT(*) FROM items');
$totalItems = $totalItemsStmt->fetchColumn();

$stmt = $pdo->prepare('SELECT `id`,`name`,`price`,`image_url` FROM items LIMIT :offset, :itemsPerPage');
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':itemsPerPage', $itemsPerPage, PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalPages = ceil($totalItems / $itemsPerPage);

$GLOBALS['items'] = $items;
$GLOBALS['totalPages'] = $totalPages;
$GLOBALS['page'] = $page;
?>

<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/partials/header.php'; ?>

<body class="bg-white text-gray-600 work-sans leading-normal text-base tracking-normal">
    <?php
    require __DIR__ . '/partials/nav.php';
    require __DIR__ . '/partials/carousel.php';
    require __DIR__ . '/partials/content/home.php';
    require __DIR__ . '/partials/footer.php';
    ?>
</body>

</html>
<?php
ob_end_flush();
?>