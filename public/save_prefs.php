<?php
declare(strict_types=1);
require_once __DIR__.'/../src/auth.php';
require_once __DIR__.'/../src/db.php';
require_once __DIR__.'/../src/preferences.php';
require_once __DIR__.'/../src/student_repository.php';

if (!current_username()) {
    header('Location: index.php'); exit;
}

$pdo = get_pdo();
$userId = get_user_id($pdo, current_username());

$columnas = $_POST['columnas'] ?? [];
$columnas = array_filter($columnas, function ($c) {
    return in_array($c, ALLOWED_FIELDS);
});
if (empty($columnas)) $columnas = ['Codigo', 'Nombre1', 'Apellido1'];

$ordenCampo = $_POST['orden_campo'] ?? 'Codigo';
if (!in_array($ordenCampo, ALLOWED_FIELDS)) $ordenCampo = 'Codigo';

$ordenDir = strtoupper($_POST['orden_direccion'] ?? 'ASC');
if (!in_array($ordenDir, ['ASC', 'DESC'])) $ordenDir = 'ASC';

$filtroCampo = $_POST['filtro_campo'] ?? null;
if ($filtroCampo && !in_array($filtroCampo, ALLOWED_FIELDS)) $filtroCampo = null;

$filtroOp = $_POST['filtro_operador'] ?? null;
$filtroVal = $_POST['filtro_valor'] ?? null;

$prefs = [
    'columnas' => $columnas,
    'orden_campo' => $ordenCampo,
    'orden_direccion' => $ordenDir,
    'filtro_campo' => $filtroCampo,
    'filtro_operador' => $filtroOp,
    'filtro_valor' => $filtroVal
];

save_prefs($pdo, $userId, $prefs);
header('Location: grid.php');
exit;
