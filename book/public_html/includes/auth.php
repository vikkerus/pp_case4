<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function login($userId, $userRole) {
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_role'] = $userRole;
}

function logout() {
    session_destroy();
}

// Если не авторизован – редирект на страницу входа
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: /user/catalog.php');
        exit;
    }
}
?>