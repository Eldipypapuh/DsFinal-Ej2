<?php require_once '../../modelo/vehiculo.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col">
                <h1>Vehículos</h1>
            </div>
            <div class="col text-end">
                <a href="alta.php" class="btn btn-success">+ Agregar</a>
            </div>
        </div>
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Patente</th>
                    <th>Modelo</th>
                    <th>Año</th>
                </tr>
            </thead>
            <tbody>
                <?php $vehiculos = Vehiculo::obtenerTodos(); foreach ($vehiculos as $v): ?>
                <tr>
                    <td><?php echo $v->id; ?></td>
                    <td><?php echo htmlspecialchars($v->patente, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($v->modelo, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo $v->anio; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
