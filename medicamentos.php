<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Medicamento - ME+MED</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- TUS ESTILOS -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<!-- Barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">

    <a class="navbar-brand fw-bold d-flex align-items-center" href="menu.php">
      <img src="img/logo.jpeg" alt="Logo ME+MED" width="50" class="me-2">
      ME+MED
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link" href="menu.php">Menú Principal</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="medicamentos.php">Mis Medicamentos</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="recordatorio.php">Recordatorio</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="historial.php">Historial</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-danger" href="logout.php">Cerrar Sesión</a>
        </li>

      </ul>
    </div>

  </div>
</nav>



    <div class="container mt-5 form-container">

        <h3 class="mb-4 text-center">Agregar Medicamento</h3>

        <!-- FORMULARIO -->
        <form action="medicamentos.php" method="POST">

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del medicamento</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>

            <div class="mb-3">
                <label for="dosis" class="form-label">Dosis</label>
                <input type="text" class="form-control" id="dosis" name="dosis" required>
            </div>

             <div class="mb-3">
                <label for="frecuencia" class="form-label">Frecuencia</label>
                <select class="form-select" id="frecuencia" name="frecuencia" required>

                    <option value="" selected disabled>Seleccione una opción...</option>

                    <option value="cada 8 horas">Cada 4 horas</option>
                    <option value="cada 6 horas">Cada 6 horas</option>
                    <option value="cada 8 horas">Cada 8 horas</option>
                    <option value="cada 12 horas">Cada 12 horas</option>

                </select>
            </div>

            <div class="mb-3">
                <label for="hora" class="form-label">Hora</label>
                <input type="time" class="form-control" id="hora" name="hora" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-3">
                Guardar
            </button>

        </form>

    </div>


    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
