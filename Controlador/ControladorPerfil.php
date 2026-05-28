<?php

session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/login.php");
    exit();
}

require_once __DIR__ . '/db.php';

$uid      = (int)$_SESSION['usuario']['id'];
$foto_dir = __DIR__ . '/../uploads/fotos/';
$foto_web = '../uploads/fotos/';

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pokedex (
    usuario_id INT(11)         NOT NULL,
    numero     SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (usuario_id, numero),
    FOREIGN KEY (usuario_id) REFERENCES usuario(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$upload_error = $upload_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['nueva_foto'])) {
    $file     = $_FILES['nueva_foto'];
    $maxBytes = 2 * 1024 * 1024;
    $allowed  = ['image/jpeg','image/png','image/gif','image/webp'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $upload_error = 'Error al subir (código ' . $file['error'] . ').';
    } elseif ($file['size'] > $maxBytes) {
        $upload_error = 'La imagen no puede superar 2 MB.';
    } elseif (!in_array(mime_content_type($file['tmp_name']), $allowed, true)) {
        $upload_error = 'Solo JPG, PNG, GIF o WEBP.';
    } else {
        if (!is_dir($foto_dir)) mkdir($foto_dir, 0755, true);

        $cur = mysqli_prepare($conn, "SELECT foto FROM usuario WHERE id = ?");
        mysqli_stmt_bind_param($cur, 'i', $uid);
        mysqli_stmt_execute($cur);
        $curRow = mysqli_fetch_assoc(mysqli_stmt_get_result($cur));
        mysqli_stmt_close($cur);
        if ($curRow['foto'] && file_exists($foto_dir . $curRow['foto'])) {
            unlink($foto_dir . $curRow['foto']);
        }

        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = $uid . '_' . time() . '.' . $ext;

        if (move_uploaded_file($file['tmp_name'], $foto_dir . $filename)) {
            $upd = mysqli_prepare($conn, "UPDATE usuario SET foto = ? WHERE id = ?");
            mysqli_stmt_bind_param($upd, 'si', $filename, $uid);
            mysqli_stmt_execute($upd);
            mysqli_stmt_close($upd);
            $_SESSION['usuario']['foto'] = $filename;
            $upload_success = 'Foto actualizada.';
        } else {
            $upload_error = 'No se pudo guardar. Verificá permisos de uploads/fotos/.';
        }
    }
}

$poke_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['poke_numero'])) {
    $num = (int)trim($_POST['poke_numero']);
    if ($num < 1 || $num > 1025) {
        $poke_error = 'Numero invalido (1-1025).';
    } else {
        $ins = mysqli_prepare($conn, "INSERT IGNORE INTO pokedex (usuario_id, numero) VALUES (?, ?)");
        mysqli_stmt_bind_param($ins, 'ii', $uid, $num);
        mysqli_stmt_execute($ins);
        mysqli_stmt_close($ins);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['poke_remove'])) {
    $rem = (int)$_POST['poke_remove'];
    $del = mysqli_prepare($conn, "DELETE FROM pokedex WHERE usuario_id = ? AND numero = ?");
    mysqli_stmt_bind_param($del, 'ii', $uid, $rem);
    mysqli_stmt_execute($del);
    mysqli_stmt_close($del);
}

$stmt = mysqli_prepare($conn, "SELECT primer_nombre, email, foto FROM usuario WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $uid);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$user) { session_destroy(); header("Location: ../Vista/login.php"); exit(); }

$_SESSION['usuario']['nombre'] = $user['primer_nombre'];
$_SESSION['usuario']['email']  = $user['email'];
$_SESSION['usuario']['foto']   = $user['foto'];

$nombre  = htmlspecialchars($user['primer_nombre']);
$email   = htmlspecialchars($user['email']);
$foto_db = $user['foto'];
$foto_src = ($foto_db && file_exists($foto_dir . $foto_db))
            ? $foto_web . htmlspecialchars($foto_db)
            : '../uploads/default-avatar.webp';

$pq = mysqli_prepare($conn, "SELECT numero FROM pokedex WHERE usuario_id = ? ORDER BY numero ASC");
mysqli_stmt_bind_param($pq, 'i', $uid);
mysqli_stmt_execute($pq);
$pokedex_nums = [];
$pq_result = mysqli_stmt_get_result($pq);
while ($row = mysqli_fetch_assoc($pq_result)) {
    $pokedex_nums[] = (int)$row['numero'];
}
mysqli_free_result($pq_result);
mysqli_stmt_close($pq);

$oq = mysqli_prepare($conn, "SELECT id, primer_nombre, foto FROM usuario WHERE id != ? ORDER BY primer_nombre ASC");
mysqli_stmt_bind_param($oq, 'i', $uid);
mysqli_stmt_execute($oq);
$otros_trainers = [];
$oq_result = mysqli_stmt_get_result($oq);
while ($row = mysqli_fetch_assoc($oq_result)) {
    $row['foto_src'] = ($row['foto'] && file_exists($foto_dir . $row['foto']))
                       ? $foto_web . $row['foto']
                       : '../uploads/default-avatar.webp';
    $otros_trainers[] = $row;
}
mysqli_free_result($oq_result);
mysqli_stmt_close($oq);

mysqli_close($conn);

require __DIR__ . '/../perfil.php';