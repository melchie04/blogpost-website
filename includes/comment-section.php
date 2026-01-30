<?php
$comments = getCommentsByPostId($conn, $post['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    if (isset($_POST['create_comment'])) {
        $post_id = $_POST['post_id'];
        $parent_id = isset($_POST['parent_id']) ? (int)$_POST['parent_id'] : 0;
        $content = $_POST['content'] ?? '';

        if (!empty(trim($content))) {
            $result = insertComment($conn, $post_id, $user_id, $parent_id, $content);
            if ($result === false) {
                die("Database error: " . $conn->error);
            }
        }

        header("Location: " . $_SERVER['REQUEST_URI'] . "#post-" . $_POST['post_id']);
        exit();
    }
    if (isset($_POST['delete_comment'])) {
        $comment_id = $_POST['comment_id'];
        $result = deleteComment($conn, $comment_id, $user_id);

        if ($result === false) {
            die("Database error: " . $conn->error);
        }

        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }
    if (isset($_POST['edit_comment'])) {
        $comment_id = $_POST['comment_id'];
        $content = $_POST['content'] ?? '';

        if (!empty(trim($content))) {
            $result = updateComment($conn, $comment_id, $user_id, $content);
            if ($result === false) {
                die("Database error: " . $conn->error);
            }
        }

        header("Location: " . $_SERVER['REQUEST_URI'] . "#post-" . $_POST['post_id']);
        exit();
    }
}
?>

<hr>

<section class="comments-section">
    <h3>Comments</h3>
    <?php if (empty($comments)): ?>
        <p class="no-comments">No comments yet.</p>
    <?php else: ?>
        <?php foreach ($comments as $comment): ?>
            <div class="comment" id="comment-<?php echo $comment['id']; ?>">
                <div class="comment-bubble">
                    <div class="comment-info">
                        <span class="comment-user"><?php echo htmlspecialchars($comment['user_name'] ?? 'Anonymous'); ?></span>
                        <span class="comment-date"><?php echo date('M j, Y | g:i A', strtotime($comment['created_at'])); ?></span>
                    </div>
                    <span class="comment-text">
                        <?php echo htmlspecialchars($comment['content']); ?>
                    </span>
                    <?php if (isLoggedIn()): ?>
                        <div class="comment-actions">
                            <button onclick="toggleForm('reply-form-<?php echo $comment['id']; ?>')">Reply</button>
                            <?php if (isOwner($comment['user_id'])): ?>
                                <button onclick="toggleForm('edit-form-<?php echo $comment['id']; ?>')">Edit</button>
                            <?php endif; ?>
                            <?php if (isOwner($comment['user_id']) || hasRole('admin')): ?>
                                <form method="POST">
                                    <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                                    <button type="submit"
                                        name="delete_comment"
                                        class="text-delete"
                                        onclick="return confirm('Are you sure you want to delete this comment?')">
                                        Delete
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <form id="reply-form-<?php echo $comment['id']; ?>" class="hidden-form" method="POST">
                            <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                            <input type="hidden" name="parent_id" value="<?php echo $comment['id']; ?>">
                            <textarea name="content" placeholder="Write a reply to Alex..." rows="3"></textarea>
                            <div class="hidden-actions">
                                <button type="button" onclick="toggleForm('reply-form-<?php echo $comment['id']; ?>')" class="btn-small btn-cancel">Cancel</button>
                                <button type="submit" name="create_comment" class="btn-small">Post</button>
                            </div>
                        </form>
                        <form id="edit-form-<?php echo $comment['id']; ?>" class="hidden-form" method="POST">
                            <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                            <textarea name="content" rows="3"><?php echo htmlspecialchars($comment['content']); ?></textarea>
                            <div class="hidden-actions">
                                <button type="button" onclick="toggleForm('edit-form-<?php echo $comment['id']; ?>')" class="btn-small btn-cancel">Cancel</button>
                                <button type="submit" name="edit_comment" class="btn-small">Save</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>

                <?php $replies = getRepliesByCommentId($conn, $post['id'], $comment['id']); ?>

                <?php foreach ($replies as $reply): ?>
                    <div class="comment-bubble reply-bubble" id="reply-<?php echo $reply['id']; ?>">
                        <div class="comment-info">
                            <span class="comment-user"><?php echo htmlspecialchars($reply['user_name'] ?? 'Anonymous'); ?></span>
                            <span class="comment-date"><?php echo date('M j, Y | g:i A', strtotime($reply['created_at'])); ?></span>
                        </div>
                        <span class="comment-text">
                            <?php echo htmlspecialchars($reply['content']); ?>
                        </span>
                        <?php if (isLoggedIn()): ?>
                            <div class="comment-actions">
                                <button onclick="toggleForm('reply-form-<?php echo $reply['id']; ?>')">Reply</button>
                                <?php if (isOwner($reply['user_id'])): ?>
                                    <button onclick="toggleForm('edit-form-<?php echo $reply['id']; ?>')">Edit</button>
                                <?php endif; ?>
                                <?php if (isOwner($reply['user_id']) || hasRole('admin')): ?>
                                    <form method="POST">
                                        <input type="hidden" name="comment_id" value="<?php echo $reply['id']; ?>">
                                        <button type="submit"
                                            name="delete_comment"
                                            class="text-delete"
                                            onclick="return confirm('Are you sure you want to delete this comment?')">
                                            Delete
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                            <form id="reply-form-<?php echo $reply['id']; ?>" class="hidden-form" method="POST">
                                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                <input type="hidden" name="parent_id" value="<?php echo $comment['id']; ?>">
                                <textarea name="content" placeholder="Write a reply to Jane..." rows="3"></textarea>
                                <div class="hidden-actions">
                                    <button type="button" onclick="toggleForm('reply-form-<?php echo $reply['id']; ?>')" class="btn-small btn-cancel">Cancel</button>
                                    <button type="submit" name="create_comment" class="btn-small">Post</button>
                                </div>
                            </form>
                            <form id="edit-form-<?php echo $reply['id']; ?>" class="hidden-form" method="POST">
                                <input type="hidden" name="comment_id" value="<?php echo $reply['id']; ?>">
                                <textarea name="content" rows="3"><?php echo htmlspecialchars($reply['content']); ?></textarea>
                                <div class="hidden-actions">
                                    <button type="button" onclick="toggleForm('edit-form-<?php echo $reply['id']; ?>')" class="btn-small btn-cancel">Cancel</button>
                                    <button type="submit" name="edit_comment" class="btn-small">Save</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<hr>

<form id="main-comment-form" class="comment-form" method="POST">
    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
    <label for="content">Leave a comment:</label>
    <textarea id="content" name="content" placeholder="Write your comment here..." rows="4" required></textarea>
    <button type="submit" name="create_comment" class="btn-insert">Insert Comment</button>
</form>