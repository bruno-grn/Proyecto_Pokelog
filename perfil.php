<?php
// ══════════════════════════════════════════════════════════════════════════════
//  perfil.php  —  VISTA
//  Renders the logged-in trainer's profile.
//  All variables are prepared by ControladorPerfil.php before this file loads.
//  Direct access is blocked — must come through the controller.
// ══════════════════════════════════════════════════════════════════════════════
if (!isset($uid)) { header("Location: ControladorPerfil.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Card — <?= $nombre ?></title>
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

        /* ── Shared panel style ── */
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

        /* ── Trainer card specifics ── */
        .trainer-id {
            display:block; text-align:center; margin-top:4px;
            font-family:'Press Start 2P',monospace;
            font-size:0.38rem; color:rgba(160,200,255,0.65);
        }

        .photo-section { display:flex; flex-direction:column; align-items:center; margin-bottom:16px; }

        .foto-wrapper { position:relative; width:100px; height:125px; cursor:pointer; margin-bottom:8px; }
        .foto-frame   { width:100px;height:125px; border:3px solid var(--poke-yellow); border-radius:6px; overflow:hidden; background:#1a2a4a; }
        .foto-frame img { width:100%;height:100%;object-fit:cover;display:block;transition:filter 0.2s; }
        .foto-overlay {
            position:absolute; inset:0; border-radius:4px;
            background:rgba(0,0,0,0.5);
            display:flex; flex-direction:column; align-items:center; justify-content:center;
            opacity:0; transition:opacity 0.2s; color:white; gap:5px; pointer-events:none;
        }
        .foto-overlay svg  { width:28px;height:28px;fill:white; }
        .foto-overlay span { font-family:'Press Start 2P',monospace; font-size:0.32rem; }
        .foto-wrapper:hover .foto-overlay { opacity:1; }
        .foto-wrapper:hover .foto-frame img { filter:brightness(0.6); }
        #foto-input { display:none; }

        #upload-panel { display:none; flex-direction:column; align-items:center; gap:7px; width:100%; }
        #preview-img  { width:72px;height:90px;object-fit:cover;border:2px solid var(--poke-yellow);border-radius:4px; }
        #preview-name { font-size:0.72rem;color:rgba(160,200,255,0.7);max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap; }
        .preview-btns { display:flex;gap:7px; }

        .campo { padding:9px 0; border-bottom:1px solid rgba(160,200,255,0.15); }
        .campo:last-of-type { border-bottom:none; }
        .etiqueta { font-family:'Press Start 2P',monospace;font-size:0.36rem;color:rgba(160,200,255,0.65);text-transform:uppercase;margin-bottom:4px; }
        .valor { font-size:1rem;font-weight:800;color:var(--poke-yellow);word-break:break-all; }

        /* ── Buttons ── */
        .btn {
            display:inline-block; padding:9px 16px;
            border:2px solid #fff; border-radius:6px;
            font-family:'Press Start 2P',monospace; font-size:0.47rem;
            cursor:pointer; letter-spacing:1px; color:#fff; text-decoration:none;
            transition:transform 0.1s, box-shadow 0.1s;
            background:var(--poke-red); box-shadow:0 3px 0 #7a0000;
        }
        .btn:hover   { background:#e00000; }
        .btn:active  { transform:translateY(2px); box-shadow:0 1px 0 #7a0000; }
        .btn-blue    { background:var(--poke-blue); box-shadow:0 3px 0 #1a3a80; }
        .btn-blue:hover  { background:#2d5cbf; }
        .btn-blue:active { box-shadow:0 1px 0 #1a3a80; }
        .btn-gray    { background:#445566; box-shadow:0 3px 0 #223344; border-color:#aabbcc; }
        .btn-gray:hover  { background:#556677; }
        .btn-gray:active { box-shadow:0 1px 0 #223344; }
        .botones { margin-top:18px;display:flex;justify-content:center;gap:8px;flex-wrap:wrap; }

        /* ── Messages ── */
        .msg { border-radius:5px;padding:7px 11px;margin-bottom:12px;font-size:0.8rem;text-align:center;width:100%; }
        .msg-error   { background:rgba(160,0,0,0.5);  border:2px solid #ff6666;color:#ffdddd; }
        .msg-success { background:rgba(0,70,170,0.5); border:2px solid #88aaff;color:#ddeeff; }

        /* ── Otros trainers ── */
        .trainers-grid {
            display:flex; flex-direction:column; gap:10px;
        }
        .trainer-row {
            display:flex; align-items:center; gap:12px;
            background:rgba(255,255,255,0.06);
            border:1px solid rgba(160,200,255,0.18);
            border-radius:6px; padding:8px 10px;
        }
        .trainer-row .t-avatar {
            width:48px; height:48px; border-radius:50%;
            border:2px solid var(--poke-yellow);
            object-fit:cover; flex-shrink:0;
        }
        .trainer-row .t-name {
            flex:1;
            font-family:'Press Start 2P',monospace;
            font-size:0.46rem; color:var(--poke-yellow);
        }
        .trainer-row .btn-ver {
            font-size:0.38rem; padding:6px 10px;
            background:var(--poke-blue); box-shadow:0 2px 0 #1a3a80;
            border:2px solid #fff; border-radius:5px;
            color:#fff; font-family:'Press Start 2P',monospace;
            text-decoration:none; white-space:nowrap;
            transition:background 0.15s, transform 0.1s;
        }
        .trainer-row .btn-ver:hover  { background:#2d5cbf; }
        .trainer-row .btn-ver:active { transform:translateY(1px); }

        .trainers-empty {
            font-family:'Press Start 2P',monospace; font-size:0.42rem;
            color:rgba(160,200,255,0.45); text-align:center; padding:14px 0;
        }

        /* ── Pokédex ── */
        .poke-add-row { display:flex; gap:8px; margin-bottom:14px; }
        .poke-add-row input[type="number"] {
            flex:1; padding:9px 10px;
            background:rgba(255,255,255,0.93);
            border:2px solid var(--poke-blue); border-radius:5px;
            font-family:'Nunito',sans-serif; font-size:0.95rem; font-weight:700;
            color:var(--poke-dark); outline:none;
            -moz-appearance:textfield;
        }
        .poke-add-row input[type="number"]::-webkit-inner-spin-button { -webkit-appearance:none; }
        .poke-add-row input[type="number"]:focus { border-color:var(--poke-yellow); }
        .poke-add-row button {
            padding:9px 14px;
            background:var(--poke-blue); border:2px solid #fff; border-radius:5px;
            box-shadow:0 3px 0 #1a3a80; color:#fff;
            font-family:'Press Start 2P',monospace; font-size:0.45rem;
            cursor:pointer; white-space:nowrap;
            transition:transform 0.1s, box-shadow 0.1s;
        }
        .poke-add-row button:hover  { background:#2d5cbf; }
        .poke-add-row button:active { transform:translateY(2px); box-shadow:0 1px 0 #1a3a80; }
        .poke-error { color:#ffaaaa; font-size:0.8rem; margin-bottom:10px; font-weight:700; }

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
        .poke-remove-btn { background:none; border:none; cursor:pointer; color:rgba(255,100,100,0.7); font-size:1.1rem; padding:2px 4px; line-height:1; flex-shrink:0; transition:color 0.15s, transform 0.1s; }
        .poke-remove-btn:hover { color:#ff4444; transform:scale(1.2); }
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

<!-- ═══════════ TRAINER CARD ═══════════ -->
<div class="panel">

    <div class="panel-title">
        TRAINER CARD
        <span class="trainer-id">ID #<?= str_pad($uid, 6, '0', STR_PAD_LEFT) ?></span>
    </div>

    <?php if ($upload_error):   ?><div class="msg msg-error">⚠ <?= htmlspecialchars($upload_error) ?></div><?php endif; ?>
    <?php if ($upload_success): ?><div class="msg msg-success">✔ <?= htmlspecialchars($upload_success) ?></div><?php endif; ?>

    <form method="POST" action="ControladorPerfil.php" enctype="multipart/form-data" id="foto-form">
        <div class="photo-section">
            <div class="foto-wrapper" onclick="document.getElementById('foto-input').click()" title="Cambiar foto">
                <div class="foto-frame">
                    <img src="<?= $foto_src ?>" alt="Foto de perfil" id="foto-actual">
                </div>
                <div class="foto-overlay">
                    <svg viewBox="0 0 24 24"><path d="M12 15.2A3.2 3.2 0 1 0 12 8.8a3.2 3.2 0 0 0 0 6.4zm0 1.8a5 5 0 1 1 0-10 5 5 0 0 1 0 10zM9 2L7.17 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-3.17L15 2H9z"/></svg>
                    <span>CAMBIAR</span>
                </div>
            </div>
            <input type="file" id="foto-input" name="nueva_foto" accept="image/jpeg,image/png,image/gif,image/webp">
            <div id="upload-panel">
                <img id="preview-img" src="" alt="Vista previa">
                <span id="preview-name"></span>
                <div class="preview-btns">
                    <button type="submit" class="btn btn-blue">► GUARDAR</button>
                    <button type="button" class="btn btn-gray" onclick="cancelarFoto()">✕ CANCELAR</button>
                </div>
            </div>
        </div>
    </form>

    <div class="campo">
        <div class="etiqueta">▶ Nombre</div>
        <div class="valor"><?= $nombre ?></div>
    </div>
    <div class="campo">
        <div class="etiqueta">▶ Email</div>
        <div class="valor"><?= $email ?></div>
    </div>

    <div class="botones">
        <a href="../loginout.php" class="btn">► LOG OUT</a>
    </div>
</div>

<!-- ═══════════ OTROS TRAINERS ═══════════ -->
<div class="panel">
    <div class="panel-title">Otros trainers como vos</div>

    <div class="trainers-grid">
        <?php if (empty($otros_trainers)): ?>
            <div class="trainers-empty">Todavia no hay otros trainers registrados.</div>
        <?php else: ?>
            <?php foreach ($otros_trainers as $t): ?>
                <div class="trainer-row">
                    <img class="t-avatar"
                         src="<?= htmlspecialchars($t['foto_src']) ?>"
                         alt="<?= htmlspecialchars($t['primer_nombre']) ?>">
                    <span class="t-name"><?= htmlspecialchars($t['primer_nombre']) ?></span>
                    <a href="ControladorVerPerfil.php?id=<?= (int)$t['id'] ?>" class="btn-ver">► VER</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ═══════════ POKÉDEX ═══════════ -->
<div class="panel">
    <div class="panel-title">POKÉDEX</div>

    <?php if ($poke_error): ?>
        <div class="poke-error">⚠ <?= htmlspecialchars($poke_error) ?></div>
    <?php endif; ?>

    <form method="POST" action="ControladorPerfil.php">
        <div class="poke-add-row">
            <input type="number" name="poke_numero" min="1" max="1025" placeholder="N° (ej: 25)">
            <button type="submit">► AGREGAR</button>
        </div>
    </form>

    <div id="poke-list">
        <?php if (empty($pokedex_nums)): ?>
            <div class="poke-empty">Tu Pokedex esta vacia.<br><br>Agrega un numero.</div>
        <?php else: ?>
            <?php foreach ($pokedex_nums as $num): ?>
                <div class="poke-entry" id="poke-<?= $num ?>">
                    <img src="" alt="" class="poke-sprite" data-num="<?= $num ?>">
                    <div class="poke-info">
                        <div class="poke-num">#<?= str_pad($num, 3, '0', STR_PAD_LEFT) ?></div>
                        <div class="poke-name poke-loading" id="poke-name-<?= $num ?>">Cargando...</div>
                    </div>
                    <form method="POST" action="ControladorPerfil.php" style="margin:0;">
                        <input type="hidden" name="poke_remove" value="<?= $num ?>">
                        <button type="submit" class="poke-remove-btn" title="Eliminar">✕</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
// ── Photo preview ─────────────────────────────────────────────────────────────
const input       = document.getElementById('foto-input');
const panel       = document.getElementById('upload-panel');
const previewImg  = document.getElementById('preview-img');
const previewName = document.getElementById('preview-name');
const fotoActual  = document.getElementById('foto-actual');
const originalSrc = fotoActual ? fotoActual.src : '';

if (input) {
    input.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
            previewName.textContent = '⚠ Imagen demasiado grande (max 2 MB)';
            input.value = ''; return;
        }
        const reader = new FileReader();
        reader.onload = e => {
            previewImg.src = e.target.result;
            fotoActual.src = e.target.result;
            previewName.textContent = file.name;
            panel.style.display = 'flex';
        };
        reader.readAsDataURL(file);
    });
}
function cancelarFoto() {
    input.value = '';
    panel.style.display = 'none';
    fotoActual.src = originalSrc;
}

// ── PokeAPI ───────────────────────────────────────────────────────────────────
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
