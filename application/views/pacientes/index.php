<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Gestion-Clinica</title>
</head>
<body>
    <div class="container mt-5">
        <div class="text-center">
            <h1 class="mb-4">Gestión-Clinica</h1>
        </div>
        <h2>Lista de Pacientes</h2>
        <a href="<?= site_url('pacientes/crear') ?>" class="btn btn-success mb-3">+ Nuevo Paciente</a>

        <table class="table table-bordered table-striped mt-2">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Diagnóstico</th>
                    <th>Fecha de Ingreso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pacientes)): ?>
                    <?php foreach ($pacientes as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= $p['nombre_completo'] ?></td>
                            <td><?= $p['diagnostico'] ?></td>
                            <td><?= date('d/m/Y', strtotime($p['fecha_ingreso'])) ?></td>
                            <td>
                                <a href="<?= site_url('pacientes/editar/' . $p['id']) ?>" class="btn btn-primary btn-sm">Editar</a>
                                <a href="<?= site_url('pacientes/eliminar/' . $p['id']) ?>" onclick="return confirm('¿Eliminar?')" class="btn btn-danger btn-sm">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No hay pacientes registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>