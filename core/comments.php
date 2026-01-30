<?php

function getCommentsByPostId($conn, $post_id)
{
    $comments = [];
    $sql = "SELECT comments.*, users.name as user_name
            FROM comments 
            LEFT JOIN users ON comments.user_id = users.id 
            WHERE post_id = ? AND parent_id = 0
            ORDER BY created_at ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $post_id);

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }

    return $comments;
}

function getRepliesByCommentId($conn, $post_id, $parent_id)
{
    $replies = [];
    $sql = "SELECT comments.*, users.name as user_name
            FROM comments 
            LEFT JOIN users ON comments.user_id = users.id 
            WHERE post_id = ? AND parent_id = ?
            ORDER BY created_at ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $post_id, $parent_id);

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $replies[] = $row;
    }

    return $replies;
}

function insertComment($conn, $post_id, $user_id, $parent_id, $content)
{
    $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, parent_id, content) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $post_id, $user_id, $parent_id, $content);
    return $stmt->execute();
}

function updateComment($conn, $comment_id, $user_id, $content)
{
    $stmt = $conn->prepare("UPDATE comments SET content = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $content, $comment_id, $user_id);
    return $stmt->execute();
}

function deleteComment($conn, $comment_id, $user_id)
{
    $checkStmt = $conn->prepare("SELECT parent_id FROM comments WHERE id = ?");
    $checkStmt->bind_param("i", $comment_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $comment = $result->fetch_assoc();

    if (!$comment) return false;

    $conn->begin_transaction();

    try {
        if ($comment['parent_id'] == 0) {
            $stmtReplies = $conn->prepare("DELETE FROM comments WHERE parent_id = ?");
            $stmtReplies->bind_param("i", $comment_id);
            $stmtReplies->execute();
        }

        $stmtParent = $conn->prepare("DELETE FROM comments WHERE id = ? AND user_id = ?");
        $stmtParent->bind_param("ii", $comment_id, $user_id);
        $stmtParent->execute();

        if ($stmtParent->affected_rows > 0) {
            $conn->commit();
            return true;
        } else {
            $conn->rollback();
            return false;
        }
    } catch (Exception $e) {
        $conn->rollback();
        return false;
    }
}
