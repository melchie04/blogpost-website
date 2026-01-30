<?php
restrictAuth(true);
restrictRole('author');
restrictRole('subscriber');

$categories = getAllCategories($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_category'])) {
        $name = $_POST['name'];
        $id = $_POST['category_id'];

        if (!empty(trim($name))) {
            if (!empty($id)) {
                $result = updateCategory($conn, $id, $name);
                if ($result === false) {
                    die("Database error: " . $conn->error);
                }
                header("Location: " . $_SERVER['REQUEST_URI']);
                exit();
            } else {
                $result = insertCategory($conn, $name);
                if ($result === false) {
                    die("Database error: " . $conn->error);
                }
                header("Location: " . $_SERVER['REQUEST_URI']);
                exit();
            }
        }
    }
    if (isset($_POST['delete_category'])) {
        $category_id = $_POST['category_id'];
        $result = deleteCategory($conn, $category_id);
        if ($result === false) {
            die("Database error: " . $conn->error);
        }
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }
}
?>

<section class="category-container">
    <div class="category-header">
        <h2>Manage Categories</h2>
        <button class="btn btn-add" onclick="toggleCategoryForm('Add')">Add New Category</button>
    </div>

    <div class="table-card">
        <table class="category-table">
            <thead>
                <tr>
                    <th>Category Name</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($category['name']) ?></td>
                            <td>
                                <div class="actions-cell">
                                    <button class="btn btn-edit" onclick="toggleCategoryForm('Edit', '<?php echo $category['name'] ?>', <?php echo $category['id'] ?>)">Edit</button>
                                    <form method="POST">
                                        <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                        <button type="submit"
                                            name="delete_category"
                                            class="btn btn-delete"
                                            onclick="return confirm('Are you sure you want to delete this category?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr><?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td>No categories found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="categoryFormCard" class="category-form">
        <div class="form-card-header">
            <h3 id="formTitle">Add Category</h3>
        </div>

        <form method="POST">
            <input type="hidden" name="category_id" id="categoryId">

            <div class="form-group">
                <label for="categoryName">Category Name</label>
                <input type="text" name="name" id="categoryName" placeholder="Enter name (e.g., Lifestyle)" required>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-cancel" onclick="toggleCategoryForm()">Cancel</button>
                <button type="submit" name="save_category" class="btn btn-save" id="submitBtn">Save Category</button>
            </div>
        </form>
    </div>
</section>