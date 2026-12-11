<?php
require_once __DIR__ . '/includes/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    die('Metode permintaan tidak diizinkan.');
}

$submittedToken = $_POST['csrf_token'] ?? null;
if (!is_string($submittedToken) || !hash_equals($_SESSION['csrf_token'], $submittedToken)) {
    http_response_code(403);
    die('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
}

$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', time() - 42000, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
session_destroy();

header('Location: index.php');
exit;
