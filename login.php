<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokémon Trainer — Ingresar</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --poke-blue:   #3B6FD4;
            --poke-yellow: #FFCB05;
            --poke-red:    #CC0000;
            --poke-dark:   #1a1a2e;
            --poke-dialog: rgba(8, 18, 60, 0.82);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }

        .bg { position: fixed; inset: 0; z-index: -1; }
        .bg img { width:100%; height:100%; object-fit:cover; object-position:center; display:block; }
        .bg::after {
            content:''; position:absolute; inset:0;
            background: linear-gradient(180deg, rgba(10,25,80,0.22) 0%, rgba(5,12,40,0.42) 100%);
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Nunito', sans-serif;
            padding: 20px;
        }

        .title-wrap { text-align:center; margin-bottom:22px; }

        .pokeball-icon {
            display:block; width:48px; height:48px;
            margin:0 auto 10px;
            filter: drop-shadow(0 3px 8px rgba(0,0,0,0.5));
        }

        .title-wrap h1 {
            font-family: 'Press Start 2P', monospace;
            font-size: clamp(0.55rem, 2vw, 0.85rem);
            color: var(--poke-yellow);
            line-height: 2;
        }

        .dialog-box {
            width: min(360px, 100%);
            background: var(--poke-dialog);
            border: 3px solid #a0c8ff;
            border-radius: 8px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.6);
            padding: 26px 24px 22px;
            backdrop-filter: blur(6px);
        }

        .field-group { margin-bottom: 14px; text-align: left; }

        label {
            display: block;
            font-family: 'Press Start 2P', monospace;
            font-size: 0.44rem;
            color: var(--poke-yellow);
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 9px 12px;
            background: rgba(255,255,255,0.93);
            border: 2px solid var(--poke-blue);
            border-radius: 5px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--poke-dark);
            outline: none;
            transition: border-color 0.2s;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: var(--poke-yellow);
        }

        .btn-submit {
            display: block; width: 100%;
            margin-top: 18px; padding: 12px;
            background: var(--poke-red);
            border: 2px solid #fff;
            border-radius: 6px;
            box-shadow: 0 4px 0 #7a0000;
            color: #fff;
            font-family: 'Press Start 2P', monospace;
            font-size: 0.55rem;
            cursor: pointer; letter-spacing: 1px;
            transition: transform 0.1s, box-shadow 0.1s;
        }
        .btn-submit:hover  { background: #e00000; }
        .btn-submit:active { transform:translateY(3px); box-shadow:0 1px 0 #7a0000; }

        .error-msg {
            background: rgba(160,0,0,0.5);
            border: 2px solid #ff6666;
            border-radius: 5px;
            color: #ffdddd;
            font-size: 0.82rem;
            padding: 8px 12px;
            margin-bottom: 14px;
            text-align: center;
        }

        .divider { border:none; border-top:1px solid rgba(160,200,255,0.2); margin:16px 0 12px; }
        .register-link { text-align:center; font-size:0.87rem; color:rgba(255,255,255,0.8); }
        .register-link a { color:var(--poke-yellow); font-weight:800; text-decoration:none; }
        .register-link a:hover { text-decoration:underline; }
    </style>
</head>
<body>

<div class="bg">
    <picture>
        <source srcset="uploads/pokemon-bg.webp" type="image/webp">
        <img src="uploads/pokemon-bg.png" alt="">
    </picture>
</div>

<div class="title-wrap">
    <svg class="pokeball-icon" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
        <circle cx="50" cy="50" r="47" fill="white" stroke="#111" stroke-width="5"/>
        <path d="M3 50 Q3 3 50 3 Q97 3 97 50 Z" fill="#CC0000"/>
        <rect x="0" y="44" width="100" height="12" fill="#111"/>
        <circle cx="50" cy="50" r="14" fill="white" stroke="#111" stroke-width="5"/>
        <circle cx="50" cy="50" r="7" fill="#e8e8e8"/>
    </svg>
    <h1>Bienvenido Entrenador,<br>por favor ingresá.</h1>
</div>

<div class="dialog-box">

    <?php if (!empty($_GET['error'])): ?>
    <div class="error-msg">
        <?php
            $err = $_GET['error'];
            if ($err === 'passwords_no_coinciden')     echo 'Las contraseñas no coinciden :(';
            elseif ($err === 'credenciales_invalidas') echo 'Email o contraseña incorrectos :<';
            elseif ($err === 'campos_vacios')          echo 'Por favor completá todos los campos :)';
            else echo htmlspecialchars($err);
        ?>
    </div>
    <?php endif; ?>

        <form action="login_proceso.php" method="POST">

        <div class="field-group">
            <label for="email">▶ Email</label>
            <!-- type="text" avoids the browser's native "@" popup -->
            <input type="text" id="email" name="email" placeholder="trainer@pokemon.com">
        </div>

        <div class="field-group">
            <label for="contraseña">▶ Contraseña</label>
            <input type="password" id="contraseña" name="contraseña" placeholder="••••••••">
        </div>

        <div class="field-group">
            <label for="confirmar_contraseña">▶ Confirmar contraseña</label>
            <input type="password" id="confirmar_contraseña" name="confirmar_contraseña" placeholder="••••••••">
        </div>

        <input type="submit" class="btn-submit" value="► INGRESAR">
    </form>

    <hr class="divider">
    <div class="register-link">
        No tenés cuenta? <a href="Vista/registro.php">Registrate, Entrenador.</a>
    </div>

</div>

</body>
</html>
