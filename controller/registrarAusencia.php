<?php
include("../db/conexion.php");
include("../model/Administrativo.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_turno = $_POST['id_turno'];

    $admin = new Administrativo();

    if ($admin->registrarAusencia($id_turno, $conexion)) {
        echo "Ausencia registrada correctamente.";
    } else {
        echo "Error al registrar ausencia.";
    }
}
?>

