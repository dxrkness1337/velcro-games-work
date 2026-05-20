<?php

/**
 * Authentication helpers for storefront and admin.
 */

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Require admin role; redirect guests and regular users to the storefront home page.
 */
function requireAdmin(string $deniedPath = '../index.php'): void
{
    if (isAdmin()) {
        return;
    }

    header('Location: ' . $deniedPath . '?error=access_denied');
    exit;
}

/**
 * Redirect already-authenticated admin away from login page.
 */
function redirectAdminIfAuthenticated(string $dashboardPath = 'dashboard.php'): void
{
    if (isAdmin()) {
        header('Location: ' . $dashboardPath);
        exit;
    }
}
