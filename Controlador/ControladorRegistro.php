<?php
session_start();

require_once __DIR__ . '/db.php';

$primer_nombre        = trim($_POST['primer_nombre']        ?? '');
$email                = trim($_POST['email']                ?? '');
$contraseña           = $_POST['contraseña']                ?? '';
$confirmar_contraseña = $_POST['confirmar_contraseña']      ?? '';

// ── Validaciones ──────────────────────────────────────────────────────────────
if ($primer_nombre === '' || $email === '' || $contraseña === '' || $confirmar_contraseña === '') {
    $_SESSION['registro_error']  = 'Por favor completá todos los campos.';
    $_SESSION['registro_fields'] = ['nombre' => $primer_nombre, 'email' => $email];
    header("Location: ../Vista/registro.php");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['registro_error']  = 'El email no es válido.';
    $_SESSION['registro_fields'] = ['nombre' => $primer_nombre, 'email' => $email];
    header("Location: ../Vista/registro.php");
    exit();
}

if ($contraseña !== $confirmar_contraseña) {
    $_SESSION['registro_error']  = 'Las contraseñas no coinciden.';
    $_SESSION['registro_fields'] = ['nombre' => $primer_nombre, 'email' => $email];
    header("Location: ../Vista/registro.php");
    exit();
}

if (strlen($contraseña) < 8) {
    $_SESSION['registro_error']  = 'La contraseña debe tener al menos 8 caracteres.';
    $_SESSION['registro_fields'] = ['nombre' => $primer_nombre, 'email' => $email];
    header("Location: ../Vista/registro.php");
    exit();
}

// ── Verificar si el email ya existe ──────────────────────────────────────────
$check = mysqli_prepare($conn, "SELECT id FROM usuario WHERE email = ?");
mysqli_stmt_bind_param($check, 's', $email);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {
    mysqli_stmt_close($check);
    $_SESSION['registro_error']  = 'Ese email ya está registrado.';
    $_SESSION['registro_fields'] = ['nombre' => $primer_nombre, 'email' => $email];
    header("Location: ../Vista/registro.php");
    exit();
}
mysqli_stmt_close($check);

// ── Insertar nuevo usuario ────────────────────────────────────────────────────
$hash = password_hash($contraseña, PASSWORD_BCRYPT);
$ins  = mysqli_prepare($conn, "INSERT INTO usuario (primer_nombre, email, contraseña) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($ins, 'sss', $primer_nombre, $email, $hash);
mysqli_stmt_execute($ins);
mysqli_stmt_close($ins);
mysqli_close($conn);

$_SESSION['registro_success'] = true;
header("Location: ../Vista/registro.php");
exit();
?>
