<!DOCTYPE html>
<html>
<head><title>Reservar Turno</title></head>
<body>
<h2>Reservar Turno</h2>
<form action="../controller/reservarTurno.php" method="POST">
    DNI: <input type="text" name="dni" required><br>
    Nombre: <input type="text" name="nombre" required><br>
    Email: <input type="email" name="email" required><br>
    Teléfono: <input type="text" name="telefono"><br>
    Fecha: <input type="date" name="fecha" required><br>
    Hora: <input type="time" name="hora" required><br>
    <input type="submit" value="Reservar">
</form>
<a href="../index.php">Volver al menú</a>
</body>
</html>

