<?php
include("../db/conexion.php");
include("../model/Turno.php");

$resultado = Turno::obtenerTodos($conexion);

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo "ID: " . $fila['id_turno'] . " - Fecha: " . $fila['fecha'] . " - Hora: " . $fila['hora'] . " - Estado: " . $fila['estado'] . " - Paciente: " . $fila['dni_paciente'] . "<br>";
    }
} else {
    echo "No hay turnos registrados.";
}
?>

