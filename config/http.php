<?php

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrfField(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrfToken()) . '">';
}

function validCsrf(mixed $token): bool
{
    return is_string($token) && hash_equals(csrfToken(), $token);
}

function validId(mixed $value): bool
{
    return filter_var($value, FILTER_VALIDATE_INT, ['options' => [
        'min_range' => 1,
        'max_range' => 2147483647,
    ]]) !== false;
}

function validDate(mixed $value): bool
{
    return is_string($value)
        && preg_match('/\A[1-9][0-9]{3}-(\d{2})-(\d{2})\z/', $value) === 1
        && checkdate((int) substr($value, 5, 2), (int) substr($value, 8, 2), (int) substr($value, 0, 4));
}

function abortRequest(int $status, string $message): never
{
    http_response_code($status);
    header('Content-Type: text/plain; charset=UTF-8');
    exit($message);
}

function redirectTo(string $destination): never
{
    header('Location: /index.php?' . $destination, true, 303);
    exit;
}
