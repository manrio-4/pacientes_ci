<!DOCTYPE html>
<html>
<head><title>Pacientes</title></head>
<body>
    <h2>Lista de Pacientes</h2>
    <a href="<?= site_url('pacientes/crear') ?>">+ Nuevo Paciente</a>
    <table border="1">
        <tr>
            <th>ID</th><th>Nombre</th><th>Diagnóstico</th><th>Fecha Ingreso</th><th>Acciones</th>
        </tr>
        <?php foreach($pacientes as $p): ?>
        <tr>
            <td><?= $p->id ?></td>
            <td><?= $p->nombre_completo ?></td>
            <td><?= $p->diagnostico ?></td>
            <td><?= $p->fecha_ingreso ?></td>
            <td>
                <a href="<?= site_url('pacientes/editar/'.$p->id) ?>">Editar</a>
                <a href="<?= site_url('pacientes/eliminar/'.$p->id) ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>