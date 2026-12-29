<?php
declare(strict_types=1);

require_once __DIR__ . '/../security.php';

function assert_true(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

function assert_rejected(array $request, string $message): void {
    try {
        require_valid_csrf($request);
    } catch (RuntimeException $exception) {
        return;
    }

    assert_true(false, $message);
}

$_SESSION = [];

$schema = file_get_contents(__DIR__ . '/../database.sql');
assert_true(
    !preg_match('/INSERT\\s+INTO\\s+Users\\s*\\(username,\\s*password_hash\\)/i', $schema),
    'database setup must not seed a shared default administrator password'
);

$token = csrf_token();
assert_true(preg_match('/\A[0-9a-f]{64}\z/D', $token) === 1, 'token must contain 256 bits of random data');
assert_true(csrf_token() === $token, 'token must remain stable during a session');
assert_true(str_contains(csrf_input(), $token), 'hidden input must contain the current token');

require_valid_csrf(['csrf_token' => $token]);
assert_rejected([], 'missing token must be rejected');
assert_rejected(['csrf_token' => 'invalid'], 'incorrect token must be rejected');
assert_rejected(['csrf_token' => ['not-a-string']], 'non-string token must be rejected');

$rotatedToken = rotate_csrf_token();
assert_true($rotatedToken !== $token, 'token must rotate after authentication');
assert_rejected(['csrf_token' => $token], 'old token must be rejected after rotation');

fwrite(STDOUT, "Security tests passed.\n");
