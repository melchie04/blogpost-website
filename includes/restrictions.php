<?php

function restrictRole($notAllowedRoles)
{
    if ($_SESSION['user_role'] == $notAllowedRoles) {
        header("Location: ./");
        exit();
    }
}

function restrictAuth(bool $shouldBeLoggedIn)
{
    $isLoggedIn = isset($_SESSION['user_id']);

    if ($shouldBeLoggedIn) {
        if (!$isLoggedIn) {
            header("Location: ?page=signin");
            exit();
        }
    } else {
        if ($isLoggedIn) {
            header("Location: ./");
            exit();
        }
    }
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function hasRole($role)
{
    return $_SESSION['user_role'] == $role;
}

function isOwner($id)
{
    return $_SESSION['user_id'] == $id;
}
