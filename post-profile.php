<?php
restrictAuth(true);
restrictRole('subscriber');

$author_id = $_SESSION['user_id'];
$allPosts = getAllPostsByAuthorId($conn, $author_id);
?>

<div class="create-actions">
    <a href="?page=post-create" class="btn-create-post">
        + Create New Post
    </a>
</div>

<?php include "includes/blogpost-article.php"; ?>