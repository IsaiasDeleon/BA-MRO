<?php

declare(strict_types=1);

function normalizedCommerceAvailable(mysqli $conn): bool
{
    static $available = null;
    if ($available !== null) {
        return $available;
    }

    $cart = $conn->query("SHOW TABLES LIKE 'carrito_items'")->num_rows > 0;
    $wishlist = $conn->query("SHOW TABLES LIKE 'favoritos'")->num_rows > 0;
    return $available = $cart && $wishlist;
}

function commerceDefinition(string $type): array
{
    return match ($type) {
        'cart' => ['carrito_items', 'usuario_id', 'articulo_id'],
        'wishlist' => ['favoritos', 'usuario_id', 'articulo_id'],
        default => throw new InvalidArgumentException('Tipo de colección inválido.'),
    };
}

function countCommerceItems(mysqli $conn, string $type, int $userId): int
{
    [$table, $userColumn, $productColumn] = commerceDefinition($type);
    $stmt = $conn->prepare(
        "SELECT COUNT(*) total FROM {$table} item INNER JOIN articulos a ON a.id = item.{$productColumn} WHERE item.{$userColumn} = ? AND a.Estatus = '1'"
    );
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    return (int) ($stmt->get_result()->fetch_assoc()['total'] ?? 0);
}

function fetchCommerceProducts(mysqli $conn, string $type, int $userId): array
{
    [$table, $userColumn, $productColumn] = commerceDefinition($type);
    $stmt = $conn->prepare(
        "SELECT a.* FROM {$table} item INNER JOIN articulos a ON a.id = item.{$productColumn} WHERE item.{$userColumn} = ? AND a.Estatus = '1' ORDER BY item.created_at DESC"
    );
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function addCommerceItem(mysqli $conn, string $type, int $userId, int $productId): bool
{
    [$table, $userColumn, $productColumn] = commerceDefinition($type);
    $stmt = $conn->prepare(
        "INSERT IGNORE INTO {$table} ({$userColumn}, {$productColumn}) SELECT ?, id FROM articulos WHERE id = ? AND Estatus = '1'"
    );
    $stmt->bind_param('ii', $userId, $productId);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

function removeCommerceItem(mysqli $conn, string $type, int $userId, int $productId): bool
{
    [$table, $userColumn, $productColumn] = commerceDefinition($type);
    $stmt = $conn->prepare("DELETE FROM {$table} WHERE {$userColumn} = ? AND {$productColumn} = ?");
    $stmt->bind_param('ii', $userId, $productId);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

