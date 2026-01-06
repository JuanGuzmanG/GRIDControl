<!-- JUAN JOSE GUZMAN GOMEZ -->

<?php
require_once __DIR__.'/../src/auth.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    if ($username !== '') {
        login_user($username);
        header('Location: grid.php');
        exit;
    }
    $error = 'Ingrese un nombre de usuario';
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Iniciar sesión - Educar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/login.css">
</head>
<body>
<div class="bg">
    <div class="blob b1"></div>
    <div class="blob b2"></div>
    <div class="blob b3"></div>
</div>

<main class="wrap">
    <section class="card" role="dialog" aria-labelledby="title">
        <header class="header">
            <div class="logo" aria-hidden="true">EDU</div>
            <div>
                <h1 id="title">Tabla Educar</h1>
                <p class="subtitle">Accede para personalizar tu GRID</p>
            </div>
        </header>

        <?php if ($error): ?>
            <div class="alert" role="alert"><?=htmlspecialchars($error)?></div>
        <?php endif; ?>

        <form method="post" novalidate onsubmit="return validateForm()">
            <label class="field">
                <span>Usuario</span>
                <input
                        type="text"
                        name="username"
                        id="username"
                        placeholder="Ejemplo: Sandra"
                        autocomplete="username"
                        required
                        maxlength="60"
                />
            </label>

            <button class="btn" type="submit">Entrar</button>
        </form>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', ()=> {
        document.querySelector('.card')?.classList.add('in');
        document.getElementById('username')?.focus();
    });

    function validateForm(){
        const input = document.getElementById('username');
        const v = (input.value || '').trim();
        if(!v){
            alert('Por favor ingrese un usuario');
            input.focus();
            return false;
        }
        return true;
    }
</script>
</body>
</html>
