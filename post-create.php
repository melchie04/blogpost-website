<?php
restrictAuth(true);
restrictRole('subscriber');

$error = "";
$success = "";
$categories = getAllCategories($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['create_post'])) {
        $title = $_POST['title'];
        $category_name = $_POST['category'] ?? '';
        $content = $_POST['content'];
        $image = $_FILES['image']['name'];

        if (empty(trim($title))) {
            $error = "The Title field is required.";
        } elseif (empty(trim($category_name))) {
            $error = "Please select a Category.";
        } elseif (empty(trim($content))) {
            $error = "The Content area cannot be empty.";
        } elseif (empty(trim($image))) {
            $error = "You must upload a featured image.";
        } else {
            $temp_location = $_FILES['image']['tmp_name'];
            $img_location = "assets/images/";

            if (move_uploaded_file($temp_location, $img_location . $image)) {
                $author_id = $_SESSION['user_id'];
                $category_id = getCategoryID($conn, $category_name);

                $result = insertPost($conn, $title, $content, $author_id, $category_id, $image);
                if ($result === true) {
                    $success = "Post created successfully!";
                    header("refresh:2;url=?page=post-profile");
                } else {
                    $error = "Database error: Could not save post.";
                }
            } else {
                $error = "Failed to upload image to the server.";
            }
        }
    }
}
?>

<div class="form-card big-card">
    <h2>Create New Post</h2>

    <?php include "includes/notification.php"; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" class="form-input" placeholder="Enter a catchy title" required>

        <label for="category">Category</label>
        <select id="category" name="category" class="form-input">
            <option value="" disabled selected>Select a category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo "{$category['name']}" ?>"><?php echo "{$category['name']}" ?></option>
            <?php endforeach; ?>
        </select>

        <label for="content">Content</label>
        <textarea id="content" name="content" class="form-input" rows="7" placeholder="What's on your mind?" required></textarea>

        <label for="image">Feature Image</label>
        <input type="file" id="image" name="image" class="form-input" accept="image/*" required>

        <button type="submit" name="create_post">Publish Post</button>
    </form>

    <div class="form-footer-link">
        <a href="?page=post-profile">Back to My Post</a>
    </div>
</div>