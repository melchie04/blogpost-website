<?php

function getAllPosts($conn)
{
    $posts = [];
    $sql = "SELECT posts.*, categories.name as category_name, users.name as author_name 
            FROM posts 
            LEFT JOIN categories ON posts.category_id = categories.id
            LEFT JOIN users ON posts.author_id = users.id
            ORDER BY posts.created_at DESC";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $posts[] = $row;
        }
    }
    return $posts;
}

function getAllPostsByAuthorId($conn, $author_id)
{
    $posts = [];
    $sql = "SELECT posts.*, categories.name as category_name, users.name as author_name 
            FROM posts 
            LEFT JOIN categories ON posts.category_id = categories.id
            LEFT JOIN users ON posts.author_id = users.id
            WHERE author_id = ? 
            ORDER BY posts.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $author_id);

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }

    return $posts;
}

function getPostById($conn, $id)
{
    $sql = "SELECT * FROM posts WHERE id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    $stmt->execute();
    $result = $stmt->get_result();

    if ($post = $result->fetch_assoc()) {
        return $post;
    }

    return null;
}

function insertPost($conn, $title, $content, $author_id, $category_id, $image)
{
    $stmt = $conn->prepare("INSERT INTO posts (title, content, author_id, category_id, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiis", $title, $content, $author_id, $category_id, $image);
    return $stmt->execute();
}


function updatePost($conn, $post_id, $title, $category_id, $content, $image)
{
    $stmt = $conn->prepare("UPDATE posts SET title = ?, category_id = ?, content = ?, image = ? WHERE id = ?");
    $stmt->bind_param("sissi", $title, $category_id, $content, $image, $post_id);
    return $stmt->execute();
}

function deletePost($conn, $id)
{
    $stmtParent = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $stmtParent->bind_param("i", $id);
    return $stmtParent->execute();
}
