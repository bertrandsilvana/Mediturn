<!DOCTYPE html>
<html>
<head><title>Cancelar Turno</title></head>
<body>
<h2>Cancelar Turno</h2>
<form action="../controller/cancelarTurno.php" method="POST">
    DNI del paciente: <input type="text" name="dni" required><br>
    ID del turno: <input type="number" name="id_turno" required><br>
    <input type="submit" value="Cancelar Turno">
</form>
<a href="../index.php">Volver al menú</a>
</body>
</html>

