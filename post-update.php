<?php
restrictAuth(true);
restrictRole('subscriber');

$error = "";
$success = "";
$categories = getAllCategories($conn);

if (isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];
    $post = getPostById($conn, $post_id);
    if (!$post) {
        die("Post not found.");
    }
} else {
    die("No post ID provided.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_post'])) {
        $title = $_POST['title'];
        $category_id = $_POST['category'];
        $content = $_POST['content'];
        $image = $post['image'];

        if (empty(trim($title))) {
            $error = "The Title field is required.";
        } elseif (empty(trim($category_id))) {
            $error = "Please select a Category.";
        } elseif (empty(trim($content))) {
            $error = "The Content area cannot be empty.";
        } else {
            if (!empty($_FILES['image']['name'])) {
                $image = time() . "_" . $_FILES['image']['name'];
                $temp_location = $_FILES['image']['tmp_name'];
                $img_location = "assets/images/";
                move_uploaded_file($temp_location, $img_location . $image);
            }

            $result = updatePost($conn, $post_id, $title, $category_id, $content, $image);
            if ($result === true) {
                $success = "Post updated successfully!";
                $post = getPostById($conn, $post_id);
                header("refresh:2;url=?page=post-profile");
            } else {
                $error = "Database error: Could not save post.";
            }
        }
    }
}
?>

<div class="form-card big-card">
    <h2>Edit Post</h2>

    <?php include "includes/notification.php"; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" class="form-input" value="<?php echo htmlspecialchars($post['title']); ?>" required>

        <label for="category">Category</label>
        <select id="category" name="category" class="form-input">
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>"
                    <?php echo ($category['id'] == $post['category_id']) ? 'selected' : ''; ?>>
                    <?php echo $category['name']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="content">Content</label>
        <textarea id="content" name="content" class="form-input" rows="7" required><?php echo htmlspecialchars($post['content']); ?></textarea>

        <label for="image">Feature Image (Leave blank to keep current)</label>
        <input type="file" id="image" name="image" class="form-input" accept="image/*">
        <span class="current-file-text">
            <strong>Current:</strong> <?php echo htmlspecialchars($post['image']); ?>
        </span>

        <button type="submit" name="update_post">Save Post</button>
    </form>

    <div class="form-footer-link">
        <a href="?page=post-profile">Back to My Post</a>
    </div>
</div>