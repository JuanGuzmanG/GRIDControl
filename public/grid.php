<!-- JUAN JOSE GUZMAN GOMEZ -->

<?php
declare(strict_types=1);
require_once __DIR__.'/../src/auth.php';
require_once __DIR__.'/../src/db.php';
require_once __DIR__.'/../src/preferences.php';
require_once __DIR__.'/../src/student_repository.php';

//valida usuario logeado
if (!current_username()) {
    header('Location: index.php'); exit;
}

$pdo = get_pdo();
$userId = get_user_id($pdo, current_username());

// Obtener preferencias guardadas como valores por defecto
$prefs = get_prefs($pdo, $userId) ?? [
        'columnas' => ['Codigo', 'Nombre1', 'Apellido1', 'Correo', 'Celular'],
        'orden_campo' => 'Codigo',
        'orden_direccion' => 'ASC',
        'filtro_campo' => null,
        'filtro_operador' => null,
        'filtro_valor' => null
];

// Usar valores del GET/POST si existen (filtros temporales), sino usar preferencias guardadas
$columns = $_GET['columnas'] ?? $prefs['columnas'];
if (!is_array($columns)) $columns = [$columns];

$orderBy = $_GET['orden_campo'] ?? $prefs['orden_campo'];
$orderDir = $_GET['orden_direccion'] ?? $prefs['orden_direccion'];
$fField  = $_GET['filtro_campo'] ?? $prefs['filtro_campo'];
$fOp     = $_GET['filtro_operador'] ?? $prefs['filtro_operador'];
$fVal    = $_GET['filtro_valor'] ?? $prefs['filtro_valor'];

$page = max(1, (int)($_GET['page'] ?? 1));
$pageSize = 15;

$data = list_estudiantes($pdo, $columns, $orderBy, $orderDir, $fField, $fOp, $fVal, $page, $pageSize);
$totalPages = max(1, (int)ceil(($data['total'] ?: 0) / $pageSize));

function checked(array $arr, string $v): string { return in_array($v, $arr, true) ? 'checked' : ''; }
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>GRID Estudiantes - Educar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <!-- Formulario temporal para filtros en tiempo real (GET) -->
    <form class="nav-inner" method="get" action="grid.php" id="filterForm">
        <div style="text-align: center;">
            <h2>JUAN JOSE GUZMAN GOMEZ</h2>
        </div>
        <div class="nav-grid">
            <!-- COLUMNAS: dropdown -->
            <div class="block">
                <h4>Columnas <span class="badge">GRID</span></h4>
                <div class="row">
                    <div class="dropdown" id="colsDropdown">
                        <button type="button" class="dropdown-toggle" aria-expanded="false">
                            Seleccionar columnas
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M6 9l6 6 6-6" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="dropdown-menu" role="menu" aria-label="Columnas disponibles">
                            <div class="chips">
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Codigo" <?=checked($columns,'Codigo')?>><span>Código</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Nombre1" <?=checked($columns,'Nombre1')?>><span>Primer Nombre</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Nombre2" <?=checked($columns,'Nombre2')?>><span>Segundo Nombre</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Apellido1" <?=checked($columns,'Apellido1')?>><span>Primer Apellido</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Apellido2" <?=checked($columns,'Apellido2')?>><span>Segundo Apellido</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="TipoSangre" <?=checked($columns,'TipoSangre')?>><span>Tipo Sangre</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Altura" <?=checked($columns,'Altura')?>><span>Altura</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Peso" <?=checked($columns,'Peso')?>><span>Peso</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="ColorOjos" <?=checked($columns,'ColorOjos')?>><span>Color Ojos</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="FechaNace" <?=checked($columns,'FechaNace')?>><span>Fecha Nacimiento</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="ColorPrefiere" <?=checked($columns,'ColorPrefiere')?>><span>Color Preferido</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Profesion" <?=checked($columns,'Profesion')?>><span>Profesión</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Nacionalidad" <?=checked($columns,'Nacionalidad')?>><span>Nacionalidad</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Correo" <?=checked($columns,'Correo')?>><span>Correo</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="URL" <?=checked($columns,'URL')?>><span>Página Web</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Celular" <?=checked($columns,'Celular')?>><span>Celular</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="EstadoCivil" <?=checked($columns,'EstadoCivil')?>><span>Estado Civil</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="CiudadTrabaja" <?=checked($columns,'CiudadTrabaja')?>><span>Ciudad Trabaja</span></label>
                                <label class="chip"><input type="checkbox" name="columnas[]" value="Observacion" <?=checked($columns,'Observacion')?>><span>Observación</span></label>
                            </div>
                            <div class="dropdown-actions">
                                <button type="button" class="btn btn-secondary" id="colsSelectAll">Seleccionar todo</button>
                                <button type="button" class="btn btn-secondary" id="colsClear">Limpiar</button>
                                <button type="button" class="btn" id="colsApply">Aplicar</button>
                            </div>
                        </div>
                    </div>
                    <span id="colsSummary" style="font-size:12px; color:var(--muted);"></span>
                </div>
            </div>

            <!-- ORDEN -->
            <div class="block">
                <h4>Orden</h4>
                <div class="row">
                    <select name="orden_campo" aria-label="Campo de orden" onchange="this.form.submit()">
                        <?php foreach (ALLOWED_FIELDS as $f): ?>
                            <option value="<?=$f?>" <?=$orderBy===$f?'selected':''?>><?=$f?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="orden_direccion" aria-label="Dirección de orden" onchange="this.form.submit()">
                        <option value="ASC" <?=$orderDir==='ASC'?'selected':''?>>ASC</option>
                        <option value="DESC" <?=$orderDir==='DESC'?'selected':''?>>DESC</option>
                    </select>
                </div>
            </div>

            <!-- FILTRO -->
            <div class="block">
                <h4>Filtro</h4>
                <div class="row" style="gap:10px;">
                    <select name="filtro_campo" id="filtroCampo" aria-label="Campo a filtrar" style="min-width:160px;" onchange="refreshOps();">
                        <option value="">(ninguno)</option>
                        <?php foreach (ALLOWED_FIELDS as $f): ?>
                            <option value="<?=$f?>" <?=$fField===$f?'selected':''?>><?=$f?></option>
                        <?php endforeach; ?>
                    </select>

                    <select name="filtro_operador" id="filtroOperador" aria-label="Operador del filtro" style="min-width:120px;">
                        <option value="" <?=($fOp===null || $fOp==='')?'selected':''?>>(ninguno)</option>
                        <option value="=" <?=($fOp==='=')?'selected':''?>>=</option>
                        <option value="!=" <?=($fOp==='!=')?'selected':''?>>!=</option>
                        <option value="LIKE" <?=($fOp==='LIKE')?'selected':''?>>LIKE</option>
                        <option value=">" <?=($fOp==='>')?'selected':''?>>> </option>
                        <option value=">=" <?=($fOp==='>=')?'selected':''?>>>=</option>
                        <option value="<" <?=($fOp==='<')?'selected':''?>>< </option>
                        <option value="<=" <?=($fOp==='<=')?'selected':''?>><=</option>
                    </select>

                    <label for="filtroValor"></label><input type="text" name="filtro_valor" id="filtroValor" value="<?=htmlspecialchars((string)($fVal ?? ''))?>" placeholder="valor...">

                    <button type="submit" class="btn btn-secondary" style="padding:8px 12px;">Filtrar</button>
                </div>
                <div class="help" id="helpText">
                    = compara igualdad exacta. LIKE usa % como comodín: %texto%, texto%, %texto.
                </div>
            </div>
        </div>

        <!-- ACCIONES centradas -->
        <div class="nav-actions">
            <span>Hola, <?=htmlspecialchars((string)current_username())?></span>
            <button type="button" class="btn" onclick="savePreferences()">💾 Guardar preferencias</button>
            <a class="btn-link" href="index.php" onclick="return confirm('¿Cerrar sesión?')">Cerrar sesión</a>
        </div>
    </form>
</div>

<div class="container">
    <div class="card table-wrap">
        <h3 style="margin:4px 0 12px;">Estudiantes (<?=$data['total']?> registros)</h3>
        <table>
            <thead>
            <tr>
                <?php foreach ($data['columns'] as $c): ?>
                    <th><?=htmlspecialchars($c)?></th>
                <?php endforeach; ?>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($data['rows'])): ?>
                <tr><td colspan="<?=count($data['columns'])?>" style="text-align:center; padding:20px; color:var(--muted);">No se encontraron resultados</td></tr>
            <?php else: ?>
                <?php foreach ($data['rows'] as $r): ?>
                    <tr>
                        <?php foreach ($data['columns'] as $c): ?>
                            <td><?=htmlspecialchars((string)($r[$c] ?? ''))?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>

        <div class="pager">
            <?php if ($page>1): ?>
                <a href="?<?=http_build_query(array_merge($_GET, ['page' => $page-1]))?>">Anterior</a>
            <?php endif; ?>
            <span>Página <?=$page?> de <?=$totalPages?></span>
            <?php if ($page<$totalPages): ?>
                <a href="?<?=http_build_query(array_merge($_GET, ['page' => $page+1]))?>">Siguiente</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // Dropdown Columnas
    const dd = document.getElementById('colsDropdown');
    const btn = dd.querySelector('.dropdown-toggle');
    const menu = dd.querySelector('.dropdown-menu');
    const summary = document.getElementById('colsSummary');
    const textFields = new Set(['Nombre1', 'Nombre2', 'Apellido1', 'Apellido2', 'Correo', 'URL', 'Celular', 'Observacion']);

    function updateSummary(){
        const checks = [...menu.querySelectorAll('input[type="checkbox"]')];
        const on = checks.filter(c=>c.checked).map(c=>c.nextElementSibling.textContent);
        summary.textContent = on.length ? `Mostrando: ${on.join(', ')}` : 'Sin columnas seleccionadas';
    }
    btn.addEventListener('click', ()=> {
        dd.classList.toggle('open');
        btn.setAttribute('aria-expanded', dd.classList.contains('open') ? 'true' : 'false');
    });
    document.addEventListener('click', (e)=>{
        if(!dd.contains(e.target)) { dd.classList.remove('open'); btn.setAttribute('aria-expanded','false'); }
    });
    menu.addEventListener('change', (e)=>{
        if(e.target.type==='checkbox'){ updateSummary(); }
    });
    document.getElementById('colsSelectAll').addEventListener('click', ()=>{
        menu.querySelectorAll('input[type="checkbox"]').forEach(c=>c.checked=true); updateSummary();
    });
    document.getElementById('colsClear').addEventListener('click', ()=>{
        menu.querySelectorAll('input[type="checkbox"]').forEach(c=>c.checked=false); updateSummary();
    });
    document.getElementById('colsApply').addEventListener('click', ()=>{
        dd.classList.remove('open');
        btn.setAttribute('aria-expanded','false');
        updateSummary();
        document.getElementById('filterForm').submit(); // Auto-submit al aplicar columnas
    });
    updateSummary();

    // Filtro: operadores válidos según campo + ayuda
    const campoSel = document.getElementById('filtroCampo');
    const opSel = document.getElementById('filtroOperador');
    const help = document.getElementById('helpText');

    function refreshOps() {
        const field = campoSel.value;
        const isText = textFields.has(field);
        const isNone = field === '';
        [...opSel.options].forEach(opt=>{
            const v = opt.value;
            if (v===''){ opt.disabled=false; return; }
            const isTextOp = (v==='='||v==='!='||v==='LIKE');
            const isNumOp  = (v==='='||v==='!='||v==='>'||v==='>='||v==='<'||v==='<=');
            const allow = isNone ? true : (isText ? isTextOp : isNumOp);
            opt.disabled = !allow;
        });
        if (opSel.selectedOptions.length && opSel.selectedOptions[0].disabled){ opSel.value=''; }
        if (isText) {
            help.textContent = '= compara igualdad exacta. LIKE usa % como comodín: %texto%, texto%, %texto.';
        } else if (isNone) {
            help.textContent = '= compara igualdad exacta. LIKE usa % para coincidencias parciales.';
        } else {
            help.textContent = '';
        }
    }
    campoSel?.addEventListener('change', refreshOps);
    refreshOps();

    // Guardar preferencias (POST a save_prefs.php)
    function savePreferences() {
        const form = document.getElementById('filterForm');
        const formData = new FormData(form);

        // Crear formulario temporal POST
        const postForm = document.createElement('form');
        postForm.method = 'POST';
        postForm.action = 'save_prefs.php';

        for (let [key, value] of formData.entries()) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            postForm.appendChild(input);
        }

        document.body.appendChild(postForm);
        postForm.submit();
    }
</script>
</body>
</html>
