<?php
session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formToken()
{
    if (empty($_SESSION['form_token'])) {
        $_SESSION['form_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['form_token'];
}

function checkFormToken()
{
    $token = $_POST['token'] ?? '';
    if (!is_string($token) || !hash_equals(formToken(), $token)) {
        http_response_code(403);
        exit('This form expired. Go back and open the page again.');
    }
}

function requireAdmin()
{
    if (empty($_SESSION['is_admin'])) {
        http_response_code(403);
        exit('Sign in with an administrator account to manage stadiums.');
    }
}
