<!DOCTYPE html>
<html>
<head><title>Formulario Previo a la Consulta</title></head>
<body>
<h2>Completar Formulario Previo</h2>
<form action="../controller/completarFormulario.php" method="POST">
    ID del Turno: <input type="number" name="id_turno" required><br>
    Respuestas del paciente:<br>
    <textarea name="respuestas" rows="6" cols="50" required></textarea><br>
    <input type="submit" value="Enviar Formulario">
</form>
<a href="../index.php">Volver al menú</a>
</body>
</html>

