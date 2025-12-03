<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Simpan flash message ke session.
 * $type: success | error | info | warning
 */
function set_flash(string $type, string $message): void
{
    if (!isset($_SESSION['flash_messages'])) {
        $_SESSION['flash_messages'] = [];
    }
    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => $message,
    ];
}

/**
 * Ambil semua flash message lalu hapus dari session.
 */
function get_flashes(): array
{
    if (!isset($_SESSION['flash_messages'])) {
        return [];
    }
    $flashes = $_SESSION['flash_messages'];
    unset($_SESSION['flash_messages']);
    return $flashes;
}