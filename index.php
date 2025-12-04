<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ME+MED</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <!-- Decidir qué navbar mostrar -->
    <?php
    if (isset($_SESSION["id"])) {
        include "includes/nav-privado.php";  // menú interno
    } else {
        include "includes/nav-publico.php";  // menú público
    }
    ?>

    <!-- Contenido principal -->
    <div class="container mt-5 text-center">
        <img src="img/logo.jpeg" class="mt-3" alt="Logo ME+MED">
        <h3>¡Te damos la bienvenida!</h3>

        <?php if (!isset($_SESSION["id"])): ?>
            <a href="registro.php" class="btn btn-success btn-lg m-2">Registrarse</a>
            <a href="login.php" class="btn btn-outline-secondary btn-lg">Iniciar Sesión</a>
        <?php else: ?>
            <a href="menu.php" class="btn btn-primary btn-lg m-2">Ir al Menú</a>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
