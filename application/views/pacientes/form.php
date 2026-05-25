<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Paciente - Formulario</title>
</head>
<body>
    <div class="container mt-5" style="max-width: 600px;">
        <h2><?= isset($paciente) ? 'Editar' : 'Nuevo' ?> Paciente</h2>

        <?php
            $accion = isset($paciente)
                ? site_url('pacientes/actualizar/'.$paciente['id'])
                : site_url('pacientes/guardar');
        ?>  

        <?= form_open($accion, ['class' => 'mt-4']) ?>
            <div class="mb-3">
                <label class="form-label">Nombre Completo:</label>
                <input type="text" name="nombre_completo" class="form-control" value="<?= isset($paciente['nombre_completo']) ? $paciente['nombre_completo'] : '' ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Diagnóstico:</label>
                <input type="text" name="diagnostico" class="form-control" value="<?= isset($paciente['diagnostico']) ? $paciente['diagnostico'] : '' ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha de Ingreso:</label>
                <input type="date" name="fecha_ingreso" class="form-control" value="<?= isset($paciente['fecha_ingreso']) ? $paciente['fecha_ingreso'] : '' ?>" required>
            </div>

            <div class="mt-4">
                <a href="<?= site_url('pacientes') ?>" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-success">Guardar</button>
            </div>
        <?= form_close() ?>
    </div>
</body>
</html>