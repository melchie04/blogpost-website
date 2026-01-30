<?php
session_start();
include "./config/db.php";
include "core/users.php";
include "core/categories.php";
include "core/posts.php";
include "core/comments.php";
include "includes/restrictions.php";

$page = $_GET['page'] ?? 'post-index';
$pagePath = $page . ".php";

if (!file_exists($pagePath)) {
    $pagePath = "404.php";
}

ob_start();
include $pagePath;
$content = ob_get_clean();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLOGPOST</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/form-card.css">
    <link rel="stylesheet" href="assets/css/notification.css">
    <link rel="stylesheet" href="assets/css/blogpost-article.css">
    <link rel="stylesheet" href="assets/css/category.css">
</head>

<body>

    <?php include "includes/header.php" ?>

    <main>
        <?php echo $content; ?>
    </main>

    <?php include "includes/footer.php" ?>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/notification.js"></script>
    <script src="assets/js/category.js"></script>
</body>

</html>