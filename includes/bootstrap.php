<?php
/** Loaded at the top of every page: starts the session and sets up shared helpers. */

declare(strict_types=1);

require_once __DIR__ . '/products.php';
require_once __DIR__ . '/cart.php';

session_start();
$_SESSION['cart'] ??= [];

/** Escapes text for safe use in HTML. */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * A secret token per visitor. Forms send it back, so other websites can't
 * submit forms to our cart on someone's behalf (CSRF protection).
 */
function csrf_token(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    return hash_equals(csrf_token(), (string) ($_POST['csrf'] ?? ''));
}

/** A message shown once after a redirect, like "Toegevoegd aan je winkelmandje". */
function flash(?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return null;
    }
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}
