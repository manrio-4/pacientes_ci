<!DOCTYPE html>
<html>
<head><title>Nuevo Paciente</title></head>
<body>
    <h2>Nuevo Paciente</h2>
    <form action="<?= site_url('pacientes/guardar') ?>" method="post">
        <label>Nombre completo:</label><br>
        <input type="text" name="nombre_completo"><br>
        <label>Diagnóstico:</label><br>
        <textarea name="diagnostico"></textarea><br>
        <label>Fecha de ingreso:</label><br>
        <input type="date" name="fecha_ingreso"><br><br>
        <input type="submit" value="Guardar">
    </form>
    <a href="<?= site_url('pacientes') ?>">Volver</a>
</body>
</html>