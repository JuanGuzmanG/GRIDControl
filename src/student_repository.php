<?php
declare(strict_types=1);
require_once __DIR__.'/db.php';

// TODOS los campos permitidos de la tabla estudiantes
const ALLOWED_FIELDS = [
    'Codigo',
    'Nombre1',
    'Nombre2',
    'Apellido1',
    'Apellido2',
    'TipoSangre',
    'Altura',
    'Peso',
    'ColorOjos',
    'FechaNace',
    'ColorPrefiere',
    'Profesion',
    'Nacionalidad',
    'Correo',
    'URL',
    'Foto',
    'Celular',
    'EstadoCivil',
    'CiudadTrabaja',
    'Observacion'
];

function list_estudiantes(
    PDO $pdo,
    array $columns,
    ?string $orderBy,
    string $orderDir,
    ?string $filterField,
    ?string $filterOp,
    ?string $filterVal,
    int $page,
    int $pageSize
): array {
    // Validar columnas
    $columns = array_filter($columns, fn($c) => in_array($c, ALLOWED_FIELDS, true));
    if (empty($columns)) {
        $columns = ['Codigo', 'Nombre1', 'Apellido1'];
    }

    // Validar orden
    $orderBy = in_array($orderBy, ALLOWED_FIELDS, true) ? $orderBy : 'Codigo';
    $orderDir = strtoupper($orderDir) === 'DESC' ? 'DESC' : 'ASC';

    // Construir SELECT con columnas escapadas
    $cols = implode(', ', array_map(fn($c) => "`$c`", $columns));

    // WHERE clause
    $where = '';
    $params = [];
    if ($filterField && in_array($filterField, ALLOWED_FIELDS, true) && $filterOp && $filterVal !== null && $filterVal !== '') {
        $validOps = ['=', '!=', 'LIKE', '>', '>=', '<', '<='];
        if (in_array($filterOp, $validOps, true)) {
            if ($filterOp === 'LIKE') {
                $where = " WHERE `$filterField` LIKE ?";
                $params[] = $filterVal;
            } else {
                $where = " WHERE `$filterField` $filterOp ?";
                $params[] = $filterVal;
            }
        }
    }

    // Contar total de registros
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM estudiantes$where");
    $stmt->execute($params);
    $total = (int)($stmt->fetch()['total'] ?? 0);

    // Paginación - VALIDAR como enteros y usar directamente en SQL
    $offset = max(0, ($page - 1) * $pageSize);
    $limit = max(1, $pageSize);

    // Construir SQL con LIMIT y OFFSET como valores directos
    $sql = "SELECT $cols FROM estudiantes$where ORDER BY `$orderBy` $orderDir LIMIT $limit OFFSET $offset";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return [
        'columns' => $columns,
        'rows' => $stmt->fetchAll(),
        'total' => $total
    ];
}
