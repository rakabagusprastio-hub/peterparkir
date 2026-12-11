<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function require_login($loginPath)
{
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . $loginPath);
        exit;
    }
}
