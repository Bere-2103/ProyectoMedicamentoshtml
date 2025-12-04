<?php
session_start();
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Principal - ME+MED</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- TUS ESTILOS -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>



    <!-- Contenido del menú -->
    <div class="container text-center mt-5 menu-container">
        <img src="img/logo.jpeg"  class="mt-3">
        <h3 class="mb-4">Menú Principal</h3>

        <div class="d-grid gap-3 col-6 mx-auto">

            <a href="medicamentos.php" class="btn btn-primary btn-lg">
                Agregar Medicamento
            </a>

            <a href="recordatorio.php" class="btn btn-success btn-lg">
                Agregar Recordatorio
            </a>

            <a href="historial.php" class="btn btn-dark btn-lg">
                Ver Historial
            </a>

        </div>
    </div>


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
