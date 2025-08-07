<?php
include("../db/conexion.php");
include("../model/Formulario.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $respuestas = $_POST['respuestas'];
    $id_turno = $_POST['id_turno'];

    $formulario = new Formulario($respuestas, $id_turno);

    if ($formulario->guardar($conexion)) {
        echo "Formulario enviado correctamente.";
    } else {
        echo "Error al guardar el formulario.";
    }
}
?>

