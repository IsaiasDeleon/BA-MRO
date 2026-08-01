<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/services/PasswordService.php';

function assertTrue(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$password = 'A-secure-test-password-2026';
$hash = hashPassword($password);

assertTrue(password_get_info($hash)['algo'] !== null, 'La contraseña debe almacenarse como hash.');
assertTrue(verifyStoredPassword($password, $hash), 'El hash correcto debe validarse.');
assertTrue(!verifyStoredPassword('incorrecta', $hash), 'Una contraseña incorrecta debe rechazarse.');

fwrite(STDOUT, "PasswordService OK\n");

