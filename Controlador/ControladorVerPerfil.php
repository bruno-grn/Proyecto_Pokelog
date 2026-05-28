<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/login.php"); exit();
}

$target_id = (int)($_GET['id'] ?? 0);
if ($target_id === 0) {
    header("Location: ControladorPerfil.php"); exit();
}

require_once __DIR__ . '/db.php';

$foto_dir = __DIR__ . '/../uploads/fotos/';
$foto_web = '../uploads/fotos/';

$stmt = mysqli_prepare($conn, "SELECT id, primer_nombre, foto FROM usuario WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $target_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $t_id, $t_nombre, $t_foto);
mysqli_stmt_fetch($stmt);
mysqli_stmt_free_result($stmt);
mysqli_stmt_close($stmt);

if (!$t_nombre) {
    mysqli_close($conn);
    header("Location: ControladorPerfil.php"); exit();
}

$trainer_nombre = htmlspecialchars($t_nombre);
$trainer_foto   = ($t_foto && file_exists($foto_dir . $t_foto))
                  ? $foto_web . htmlspecialchars($t_foto)
                  : '../uploads/default-avatar.webp';
$trainer_id     = $t_id;

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pokedex (
    usuario_id INT(11)           NOT NULL,
    numero     SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (usuario_id, numero),
    FOREIGN KEY (usuario_id) REFERENCES usuario(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$pq = mysqli_prepare($conn, "SELECT numero FROM pokedex WHERE usuario_id = ? ORDER BY numero ASC");
mysqli_stmt_bind_param($pq, 'i', $trainer_id);
mysqli_stmt_execute($pq);
mysqli_stmt_bind_result($pq, $poke_num);
$trainer_pokedex = [];
while (mysqli_stmt_fetch($pq)) {
    $trainer_pokedex[] = (int)$poke_num;
}
mysqli_stmt_free_result($pq);
mysqli_stmt_close($pq);

mysqli_close($conn);

require __DIR__ . '/../Vista/ver_perfil.php';