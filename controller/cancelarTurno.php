<?php
include("../db/conexion.php");
include("../model/Paciente.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dni = $_POST['dni'];
    $id_turno = $_POST['id_turno'];

    $paciente = new Paciente($dni, "", "", "");

    if ($paciente->cancelarTurno($id_turno, $conexion)) {
        echo "Turno cancelado correctamente.";
    } else {
        echo "Error al cancelar turno.";
    }
}
?>

