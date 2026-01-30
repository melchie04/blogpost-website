<?php

function getAllCategories($conn)
{
    $categories = [];
    $sql = "SELECT * FROM categories ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }
    }
    return $categories;
}

function getCategoryId($conn, $name)
{
    $sql = "SELECT id FROM categories WHERE name = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $name);

    $stmt->execute();
    $result = $stmt->get_result();

    if ($category = $result->fetch_assoc()) {
        return $category['id'];
    }

    return null;
}

function insertCategory($conn, $name)
{
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    return $stmt->execute();
}

function updateCategory($conn, $id, $name)
{
    $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
    $stmt->bind_param("si", $name, $id);
    return $stmt->execute();
}

function deleteCategory($conn, $id)
{
    $stmtParent = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmtParent->bind_param("i", $id);
    return $stmtParent->execute();
}
