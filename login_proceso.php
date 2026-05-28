<?php
session_start();

$email                = trim($_POST['email']                ?? '');
$contraseña           = $_POST['contraseña']                ?? '';
$confirmar_contraseña = $_POST['confirmar_contraseña']      ?? '';

if ($email === '' || $contraseña === '' || $confirmar_contraseña === '') {
    header("Location: Vista/login.php?error=campos_vacios");
    exit();
}

if ($contraseña !== $confirmar_contraseña) {
    header("Location: Vista/login.php?error=passwords_no_coinciden");
    exit();
}

require_once __DIR__ . '/Controlador/db.php';

$stmt = mysqli_prepare($conn, "SELECT id, primer_nombre, email, contraseña FROM usuario WHERE email = ?");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result  = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
mysqli_close($conn);

if (!$usuario) {
    header("Location: Vista/login.php?error=credenciales_invalidas");
    exit();
}

if (!password_verify($contraseña, $usuario['contraseña'])) {
    header("Location: Vista/login.php?error=credenciales_invalidas");
    exit();
}

$_SESSION['usuario'] = [
    'id'     => $usuario['id'],
    'nombre' => $usuario['primer_nombre'],
    'email'  => $usuario['email'],
];

header("Location: Controlador/ControladorPerfil.php");
exit();
?>