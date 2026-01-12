<?php
// app/Core/functions.php

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'ADMIN';
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login');
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        die("Accès refusé. Administrateur uniquement.");
    }
}

function sanitize($data) {
    if (is_null($data)) return '';
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($page, $params = []) {
    $url = BASE_URL . "index.php?page=" . $page;
    if (!empty($params)) {
        foreach ($params as $key => $val) {
            $url .= "&$key=$val";
        }
    }
    header("Location: " . $url);
    exit();
}

// Flash messages
function setFlash($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

function getFlash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

// View Renderer Helper
function view($viewPath, $data = []) {
    extract($data);
    require_once "../app/Views/$viewPath.php";
}
?>
