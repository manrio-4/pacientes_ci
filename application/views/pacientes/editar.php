<!DOCTYPE html>
<html>
<head><title>Editar Paciente</title></head>
<body>
    <h2>Editar Paciente</h2>
    <form action="<?= site_url('pacientes/actualizar/'.$paciente->id) ?>" method="post">
        <label>Nombre completo:</label><br>
        <input type="text" name="nombre_completo" value="<?= $paciente->nombre_completo ?>"><br>
        <label>Diagnóstico:</label><br>
        <textarea name="diagnostico"><?= $paciente->diagnostico ?></textarea><br>
        <label>Fecha de ingreso:</label><br>
        <input type="date" name="fecha_ingreso" value="<?= $paciente->fecha_ingreso ?>"><br><br>
        <input type="submit" value="Actualizar">
    </form>
    <a href="<?= site_url('pacientes') ?>">Volver</a>
</body>
</html>