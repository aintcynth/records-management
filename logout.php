<?php
require_once __DIR__ . '/includes/session.inc.php';

// Clear all session variables
$_SESSION = [];

// Destroy the session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

// Destroy the session completely
session_destroy();

// Redirect relatively to the login page inside the same directory
header('Location: index.php');
exit();