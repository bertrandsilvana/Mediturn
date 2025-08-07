<?php
include("../db/conexion.php");
include("../model/Paciente.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dni = $_POST['dni'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $paciente = new Paciente($dni, $nombre, $email, $telefono);
    if ($paciente->reservarTurno($fecha, $hora, $conexion)) {
        echo "Turno reservado con éxito.";
    } else {
        echo "Error al reservar turno.";
    }
}
?>

