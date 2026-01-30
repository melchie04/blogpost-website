<?php
restrictAuth(true);
restrictRole('subscriber');

if (isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];
} else {
    die("No post ID provided.");
}

$result = deletePost($conn, $post_id);
if ($result === true) {
    $previous_page = (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : './';
    header("Location: " . $previous_page);
    exit();
} else {
    die("Database error: " . $conn->error);
}
