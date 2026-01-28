<?php
// lib/auth.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function current_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(?array $user = null): bool
{
    $user = $user ?? current_user();
    if (!$user) return false;

    $type = (string)($user['user_type'] ?? '');
    $level = (int)($user['admin_level'] ?? 0);

    return ($type === 'admin') || ($level > 0);
}

function require_login(string $redirectUrl = ''): void
{
    if (is_logged_in()) return;

    if ($redirectUrl === '') {
        $redirectUrl = BASE_URL . 'user/login';
    }

    header('Location: ' . $redirectUrl);
    exit;
}

function require_admin(): void
{
    if (!is_logged_in()) {
        header('Location: ' . BASE_URL . 'user/login');
        exit;
    }

    if (!is_admin()) {
        header('Location: ' . BASE_URL);
        exit;
    }
}

function logout_user(): void
{
    // Unset app session values
    unset($_SESSION['user']);

    // Optional: clear everything
    // session_unset();

    // Regenerate session id for safety
    if (function_exists('session_regenerate_id')) {
        @session_regenerate_id(true);
    }
}
