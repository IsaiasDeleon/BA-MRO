<?php

declare(strict_types=1);

require_once __DIR__ . '/Environment.php';

function configureSecurityHeaders(): void
{
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(self), camera=(), microphone=()');
    header('Content-Type: application/json; charset=utf-8');
}

function configureCors(): void
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $allowed = array_values(array_filter(array_map(
        'trim',
        explode(',', env('APP_ORIGINS', 'https://ba-mro.mx') ?? '')
    )));

    if ($origin !== '' && in_array($origin, $allowed, true)) {
        header("Access-Control-Allow-Origin: {$origin}");
        header('Vary: Origin');
        header('Access-Control-Allow-Credentials: true');
    } elseif ($origin !== '' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        jsonResponse(['ok' => false, 'message' => 'Origen no permitido'], 403);
    }

    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
    header('Access-Control-Max-Age: 600');
}

function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name(env('SESSION_NAME', 'ba_mro_session') ?? 'ba_mro_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => (env('APP_ENV', 'production') === 'production')
            || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function jsonResponse(mixed $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function currentUser(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}

function requireAuthenticatedUser(): array
{
    $user = currentUser();
    if ($user === null) {
        jsonResponse(['ok' => false, 'message' => 'Autenticación requerida'], 401);
    }
    return $user;
}

function requireUserId(mixed $requestedId = null): int
{
    $user = requireAuthenticatedUser();
    $sessionId = (int) ($user['id'] ?? 0);
    if ($sessionId <= 0) {
        jsonResponse(['ok' => false, 'message' => 'Sesión inválida'], 401);
    }

    if ($requestedId !== null && (int) $requestedId !== $sessionId) {
        jsonResponse(['ok' => false, 'message' => 'No puedes acceder a los datos de otro usuario'], 403);
    }
    return $sessionId;
}

function requireCompanyUser(): array
{
    $user = requireAuthenticatedUser();
    $role = (int) ($user['tipoUser'] ?? 0);
    $companyId = (int) ($user['Empresa'] ?? 0);
    if (!in_array($role, [2, 3, 4], true) || $companyId <= 0) {
        jsonResponse(['ok' => false, 'message' => 'Permisos de proveedor requeridos'], 403);
    }
    return $user;
}

function requireAdminUser(): array
{
    $user = requireAuthenticatedUser();
    if ((int) ($user['tipoUser'] ?? 0) !== 4) {
        jsonResponse(['ok' => false, 'message' => 'Permisos de administrador requeridos'], 403);
    }
    return $user;
}
