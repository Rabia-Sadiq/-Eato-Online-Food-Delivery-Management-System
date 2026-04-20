<?php
// Common bootstrap for all pages

session_start();

require_once __DIR__ . '/config.php';

/**
 * Check if a user is logged in with the given role.
 *
 * @param string|array $roles
 * @param string $redirect
 */
function require_login($roles, string $redirect = 'customer_login.php'): void
{
    if (!isset($_SESSION['user'])) {
        header('Location: ' . BASE_URL . $redirect);
        exit;
    }

    $roles = (array)$roles;
    if (!in_array($_SESSION['user']['role'], $roles, true)) {
        header('Location: ' . BASE_URL . $redirect);
        exit;
    }
}

function is_logged_in(string $role = null): bool
{
    if (!isset($_SESSION['user'])) {
        return false;
    }
    if ($role === null) {
        return true;
    }
    return $_SESSION['user']['role'] === $role;
}

