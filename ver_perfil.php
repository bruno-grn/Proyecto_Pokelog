<?php

if (!isset($trainer_id)) { header("Location: ControladorPerfil.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer: <?= $trainer_nombre ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --poke-blue:   #3B6FD4;
            --poke-yellow: #FFCB05;
            --poke-red:    #CC0000;
            --poke-dark:   #1a1a2e;
            --poke-dialog: rgba(8, 18, 60, 0.84);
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
            font-family:'Nunito',sans-serif; padding:30px 20px; gap:20px;
        }

        .panel {
            width:min(360px,100%);
            background:var(--poke-dialog);
            border:3px solid #a0c8ff;
            border-radius:8px;
            box-shadow:0 8px 32px rgba(0,0,0,0.65);
            padding:22px 22px 20px;
            backdrop-filter:blur(6px);
        }

        .panel-title {
            font-family:'Press Start 2P',monospace;
            font-size:clamp(0.5rem,2vw,0.72rem);
            color:var(--poke-yellow);
            text-align:center;
            margin-bottom:16px;
            padding-bottom:12px;
            border-bottom:1px solid rgba(160,200,255,0.2);
        }
        .trainer-id {
            display:block; text-align:center; margin-top:4px;
            font-family:'Press Start 2P',monospace;
            font-size:0.38rem; color:rgba(160,200,255,0.65);
        }

        .foto-frame {
            width:100px; height:125px;
            border:3px solid var(--poke-yellow);
            border-radius:6px; overflow:hidden; background:#1a2a4a;
            margin:0 auto 16px;
        }
        .foto-frame img { width:100%;height:100%;object-fit:cover;display:block; }

        .campo { padding:9px 0; border-bottom:1px solid rgba(160,200,255,0.15); }
        .campo:last-of-type { border-bottom:none; }
        .etiqueta { font-family:'Press Start 2P',monospace;font-size:0.36rem;color:rgba(160,200,255,0.65);text-transform:uppercase;margin-bottom:4px; }
        .valor { font-size:1rem;font-weight:800;color:var(--poke-yellow);word-break:break-all; }

        .btn-back {
            display:inline-block; margin-top:18px; padding:9px 16px;
            border:2px solid #fff; border-radius:6px;
            font-family:'Press Start 2P',monospace; font-size:0.47rem;
            cursor:pointer; letter-spacing:1px; color:#fff; text-decoration:none;
            background:var(--poke-blue); box-shadow:0 3px 0 #1a3a80;
            transition:transform 0.1s, background 0.15s;
        }
        .btn-back:hover  { background:#2d5cbf; }
        .btn-back:active { transform:translateY(2px); box-shadow:0 1px 0 #1a3a80; }
        .botones { margin-top:4px; display:flex; justify-content:center; }

        #poke-list { display:flex; flex-direction:column; gap:10px; }
        .poke-entry {
            display:flex; align-items:center; gap:12px;
            background:rgba(255,255,255,0.06);
            border:1px solid rgba(160,200,255,0.18);
            border-radius:6px; padding:8px 10px;
        }
        .poke-entry img { width:56px;height:56px;image-rendering:auto;flex-shrink:0; }
        .poke-entry .poke-info { flex:1; }
        .poke-entry .poke-num  { font-family:'Press Start 2P',monospace; font-size:0.38rem; color:rgba(160,200,255,0.6); margin-bottom:3px; }
        .poke-entry .poke-name { font-family:'Press Start 2P',monospace; font-size:0.52rem; color:var(--poke-yellow); text-transform:capitalize; }
        .poke-entry .poke-loading { font-family:'Press Start 2P',monospace; font-size:0.42rem; color:rgba(200,200,255,0.5); animation:blink 1s step-start infinite; }
        @keyframes blink { 50%{opacity:0} }
        .poke-empty { font-family:'Press Start 2P',monospace; font-size:0.42rem; color:rgba(160,200,255,0.45); text-align:center; padding:16px 0; }
    </style>
</head>
<body>

<div class="bg">
    <picture>
        <source srcset="../uploads/pokemon-bg.webp" type="image/webp">
        <img src="../uploads/pokemon-bg.png" alt="">
    </picture>
</div>

<div class="panel">

    <div class="panel-title">
        TRAINER CARD
        <span class="trainer-id">ID #<?= str_pad($trainer_id, 6, '0', STR_PAD_LEFT) ?></span>
    </div>

    <div class="foto-frame">
        <img src="<?= $trainer_foto ?>" alt="<?= $trainer_nombre ?>">
    </div>

    <div class="campo">
        <div class="etiqueta">▶ Nombre</div>
        <div class="valor"><?= $trainer_nombre ?></div>
    </div>

    <div class="botones">
        <a href="ControladorPerfil.php" class="btn-back">◄ VOLVER</a>
    </div>

</div>

<div class="panel">
    <div class="panel-title">Pokedex de <?= $trainer_nombre ?></div>

    <div id="poke-list">
        <?php if (empty($trainer_pokedex)): ?>
            <div class="poke-empty">Este trainer no tiene Pokemon todavia.</div>
        <?php else: ?>
            <?php foreach ($trainer_pokedex as $num): ?>
                <div class="poke-entry">
                    <img src="" alt="" class="poke-sprite" data-num="<?= $num ?>">
                    <div class="poke-info">
                        <div class="poke-num">#<?= str_pad($num, 3, '0', STR_PAD_LEFT) ?></div>
                        <div class="poke-name poke-loading" id="poke-name-<?= $num ?>">Cargando...</div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
document.querySelectorAll('.poke-sprite').forEach(async img => {
    const num    = img.dataset.num;
    const nameEl = document.getElementById('poke-name-' + num);
    try {
        const res  = await fetch('https://pokeapi.co/api/v2/pokemon/' + num);
        if (!res.ok) throw new Error();
        const data = await res.json();
        img.src = data.sprites.other['official-artwork'].front_default || data.sprites.front_default;
        img.alt = data.name;
        nameEl.textContent = data.name.charAt(0).toUpperCase() + data.name.slice(1);
        nameEl.classList.remove('poke-loading');
    } catch {
        nameEl.textContent = 'Desconocido';
        nameEl.classList.remove('poke-loading');
    }
});
</script>

</body>
</html>
