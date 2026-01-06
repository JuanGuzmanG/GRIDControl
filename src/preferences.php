<?php
declare(strict_types=1);
require_once __DIR__.'/db.php';

/**
 * Obtiene o crea el ID (codigo) del usuario en la tabla usuarios
 */
function get_user_id(PDO $pdo, string $username): int {
    // Buscar usuario existente
    $stmt = $pdo->prepare('SELECT codigo FROM usuarios WHERE identifica = ?');
    $stmt->execute([$username]);
    $row = $stmt->fetch();

    if ($row && isset($row['codigo'])) {
        return (int)$row['codigo'];
    }

    // Si no existe, crear usuario nuevo
    $stmt = $pdo->prepare('INSERT INTO usuarios (identifica, contrasena, rol, nombre) VALUES (?, ?, 0, ?)');
    $stmt->execute([
        $username,
        hash('sha512', 'default123'), // Contraseña por defecto hasheada
        $username
    ]);

    return (int)$pdo->lastInsertId();
}

/**
 * Obtiene las preferencias guardadas del usuario
 */
function get_prefs(PDO $pdo, int $userId): ?array {
    $stmt = $pdo->prepare('SELECT preferencias FROM usuarios WHERE codigo = ?');
    $stmt->execute([$userId]);
    $row = $stmt->fetch();

    if ($row && $row['preferencias']) {
        try {
            $decoded = json_decode((string)$row['preferencias'], true, 512, JSON_THROW_ON_ERROR);
            return is_array($decoded) ? $decoded : null;
        } catch (JsonException $e) {
            return null;
        }
    }

    return null;
}

/**
 * Guarda las preferencias del usuario en formato JSON
 */
function save_prefs(PDO $pdo, int $userId, array $prefs): void {
    $json = json_encode($prefs, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $stmt = $pdo->prepare('UPDATE usuarios SET preferencias = ? WHERE codigo = ?');
    $stmt->execute([$json, $userId]);
}
