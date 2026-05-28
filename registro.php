<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Entrenador — Registro</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --poke-blue:   #3B6FD4;
            --poke-yellow: #FFCB05;
            --poke-red:    #CC0000;
            --poke-dark:   #1a1a2e;
            --poke-dialog: rgba(8, 18, 60, 0.82);
        }
        * { box-sizing:border-box; margin:0; padding:0; }

        .bg { position:fixed; inset:0; z-index:-1; }
        .bg img { width:100%;height:100%;object-fit:cover;object-position:center;display:block; }
        .bg::after {
            content:''; position:absolute; inset:0;
            background:linear-gradient(180deg,rgba(10,25,80,0.22) 0%,rgba(5,12,40,0.42) 100%);
        }

        body {
            min-height:100vh; display:flex; flex-direction:column;
            align-items:center; justify-content:center;
            font-family:'Nunito',sans-serif; padding:30px 20px;
        }

        .title-wrap { text-align:center; margin-bottom:22px; }
        .title-wrap h1 {
            font-family:'Press Start 2P',monospace;
            font-size:clamp(0.55rem,2vw,0.85rem);
            color:var(--poke-yellow);
            line-height:2;
        }

        .dialog-box {
            width:min(380px,100%);
            background:var(--poke-dialog);
            border:3px solid #a0c8ff;
            border-radius:8px;
            box-shadow:0 8px 32px rgba(0,0,0,0.6);
            padding:26px 24px 22px;
            backdrop-filter:blur(6px);
        }

        .field-group { margin-bottom:14px; text-align:left; }
        label {
            display:block; font-family:'Press Start 2P',monospace;
            font-size:0.42rem; color:var(--poke-yellow); margin-bottom:6px;
        }
        input[type="text"], input[type="password"] {
            width:100%; padding:9px 12px;
            background:rgba(255,255,255,0.93);
            border:2px solid var(--poke-blue); border-radius:5px;
            font-family:'Nunito',sans-serif; font-size:0.95rem; font-weight:700;
            color:var(--poke-dark); outline:none; transition:border-color 0.2s;
        }
        input[type="text"]:focus, input[type="password"]:focus { border-color:var(--poke-yellow); }

        .btn-submit {
            display:block; width:100%; margin-top:18px; padding:12px;
            background:var(--poke-blue); border:2px solid #fff; border-radius:6px;
            box-shadow:0 4px 0 #1a3a80; color:#fff;
            font-family:'Press Start 2P',monospace; font-size:0.52rem;
            cursor:pointer; letter-spacing:1px;
            transition:transform 0.1s, box-shadow 0.1s;
        }
        .btn-submit:hover  { background:#2d5cbf; }
        .btn-submit:active { transform:translateY(3px); box-shadow:0 1px 0 #1a3a80; }

        .msg { border-radius:5px; padding:8px 12px; margin-bottom:14px; font-size:0.82rem; text-align:center; }
        .msg-error   { background:rgba(160,0,0,0.5);   border:2px solid #ff6666; color:#ffdddd; }
        .msg-success { background:rgba(0,70,170,0.5);  border:2px solid #88aaff; color:#ddeeff; }
        .msg-success a { color:var(--poke-yellow); font-weight:800; text-decoration:none; }

        .divider { border:none; border-top:1px solid rgba(160,200,255,0.2); margin:16px 0 12px; }
        .login-link { text-align:center; font-size:0.87rem; color:rgba(255,255,255,0.8); }
        .login-link a { color:var(--poke-yellow); font-weight:800; text-decoration:none; }
        .login-link a:hover { text-decoration:underline; }
    </style>
</head>
<body>

<div class="bg">
    <picture>
        <source srcset="../uploads/pokemon-bg.webp" type="image/webp">
        <img src="../uploads/pokemon-bg.png" alt="">
    </picture>
</div>

<div class="title-wrap">
    <h1>Nuevo Entrenador,<br>crea tu cuenta.</h1>
</div>

<div class="dialog-box">
<?php
// Read feedback written by ControladorLogin.php into session
if (!isset($_SESSION)) session_start();
$error   = $_SESSION['registro_error']   ?? '';
$success = $_SESSION['registro_success'] ?? false;
$fields  = $_SESSION['registro_fields']  ?? [];
unset($_SESSION['registro_error'], $_SESSION['registro_success'], $_SESSION['registro_fields']);
?>

    <?php if ($error):   ?><div class="msg msg-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?>
        <div class="msg msg-success">
            Cuenta creada, Entrenador.<br><br>
            <a href="../login.php">► Inicia sesion aca</a>
        </div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form action="../Contralador/ControladorRegistro.php" method="POST">
        <div class="field-group">
            <label for="primer_nombre">▶ Nombre del Entrenador</label>
            <input type="text" id="primer_nombre" name="primer_nombre"
                   value="<?= htmlspecialchars($fields['nombre'] ?? '') ?>"
                   placeholder="Ash">
        </div>
        <div class="field-group">
            <label for="email">▶ Email</label>
            <input type="text" id="email" name="email"
                   value="<?= htmlspecialchars($fields['email'] ?? '') ?>"
                   placeholder="trainer@pokemon.com">
        </div>
        <div class="field-group">
            <label for="contraseña">▶ Contraseña</label>
            <input type="password" id="contraseña" name="contraseña" placeholder="Minimo 8 caracteres">
        </div>
        <div class="field-group">
            <label for="confirmar_contraseña">▶ Confirmar contraseña</label>
            <input type="password" id="confirmar_contraseña" name="confirmar_contraseña" placeholder="Repeti tu contraseña">
        </div>
        <input type="submit" class="btn-submit" value="► REGISTRARSE">
    </form>
    <?php endif; ?>

    <hr class="divider">
    <div class="login-link">
        Ya tenés cuenta? <a href="../login.php">Iniciá sesión</a>
    </div>
</div>

</body>
</html>
