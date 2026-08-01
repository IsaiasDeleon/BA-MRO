<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/Environment.php';

function decryptLegacyPassword(string $encryptedPassword): string|false
{
    $secretKey = env('LEGACY_PASSWORD_KEY');
    if (!$secretKey) {
        return false;
    }

    $decoded = base64_decode($encryptedPassword, true);
    if ($decoded === false || !str_contains($decoded, '::')) {
        return false;
    }

    [$encryptedData, $iv] = explode('::', $decoded, 2);
    return openssl_decrypt($encryptedData, 'aes-256-cbc', $secretKey, 0, $iv);
}

function verifyStoredPassword(string $plainPassword, string $storedPassword): bool
{
    if (password_get_info($storedPassword)['algo'] !== null) {
        return password_verify($plainPassword, $storedPassword);
    }

    $legacyPassword = decryptLegacyPassword($storedPassword);
    if ($legacyPassword !== false) {
        return hash_equals($legacyPassword, $plainPassword);
    }

    // Compatibilidad temporal con las pocas cuentas antiguas guardadas sin hash.
    return hash_equals($storedPassword, $plainPassword);
}

function hashPassword(string $password): string
{
    return password_hash($password, PASSWORD_DEFAULT);
}

