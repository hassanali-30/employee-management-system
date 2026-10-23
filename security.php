<?php
declare(strict_types=1);

function csrf_token(): string {
    $token = $_SESSION['csrf_token'] ?? null;
    if (!is_string($token) || preg_match('/\A[0-9a-f]{64}\z/D', $token) !== 1) {
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
    }

    return $token;
}

function csrf_input(): string {
    return '<input type="hidden" name="csrf_token" value="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8')
        . '">';
}

function require_valid_csrf(array $request): void {
    $submittedToken = $request['csrf_token'] ?? null;
    $storedToken = $_SESSION['csrf_token'] ?? null;

    if (!is_string($submittedToken)
        || !is_string($storedToken)
        || !hash_equals($storedToken, $submittedToken)) {
        throw new RuntimeException('Invalid CSRF token.');
    }
}

function rotate_csrf_token(): string {
    unset($_SESSION['csrf_token']);
    return csrf_token();
}
