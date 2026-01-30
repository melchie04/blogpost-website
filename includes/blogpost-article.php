<?php if (empty($allPosts)): ?>
    <div class="no-posts-placeholder">
        <p>No posts found.</p>
    </div>
<?php else: ?>
    <?php foreach ($allPosts as $post): ?>
        <article id="post-<?php echo $post['id']; ?>" class="blog-container">
            <div class="blog-header">
                <span class="category"><?php echo htmlspecialchars($post['category_name'] ?? 'Uncategorized'); ?></span>
                <h1 class="blog-title"><?php echo "{$post['title']}"; ?></h1>
                <div class="meta">
                    By <span class="author"><?php echo htmlspecialchars($post['author_name'] ?? 'Anonymous'); ?></span> |
                    <span class="date"><?php echo date("F j, Y", strtotime($post['created_at'])); ?></span>
                </div>
            </div>

            <img src="<?php echo "assets/images/{$post['image']}"; ?>" alt="<?php echo "{$post['image']}"; ?>" class="blog-image">

            <div class="blog-content">
                <p><?php echo "{$post['content']}"; ?></p>
            </div>

            <?php if (isLoggedIn()): ?>
                <div class="blog-controls">
                    <?php if (isOwner($post['author_id'])): ?>
                        <a href="?page=post-update&post_id=<?php echo htmlspecialchars($post['id']); ?>" class="btn-update">Edit Post</a>
                    <?php endif; ?>
                    <?php if (isOwner($post['author_id']) || hasRole('admin')): ?>
                        <a href="?page=post-delete&post_id=<?php echo htmlspecialchars($post['id']); ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this post?')">Delete Post</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php include "includes/comment-section.php" ?>

        </article>
    <?php endforeach; ?>
<?php endif; ?>