<?php
session_start();
require "includes/conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre   = trim($_POST["nombre"]);
    $apellido = trim($_POST["apellido"]);
    $usuario  = trim($_POST["usuario"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $rol      = isset($_POST["rol"]) ? $_POST["rol"] : "usuario";

    $sql = "SELECT ID_Usuario FROM Usuario WHERE Usuario = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $usuario);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        $mensaje = "Ese usuario ya existe.";
    } else {
        $sql = "INSERT INTO Usuario (Nombre, ApellidoPaterno, Usuario, Contraseña, Rol) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $nombre, $apellido, $usuario, $password, $rol);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: login.php");
            exit();
        } else {
            $mensaje = "Error registrando usuario: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro - ME+MED</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <?php include "includes/nav-publico.php"; ?>

  <div class="container mt-5">
    <h3>Regístrate</h3>
    <?php if (!empty($mensaje)): ?>
      <div class="alert alert-danger"><?= $mensaje ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
      </div>
      <div class="mb-3">
        <label for="apellido" class="form-label">Apellido Paterno</label>
        <input type="text" class="form-control" id="apellido" name="apellido" required>
      </div>
      <div class="mb-3">
        <label for="usuario" class="form-label">Usuario</label>
        <input type="text" class="form-control" id="usuario" name="usuario" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <div class="mb-3">
        <label
        