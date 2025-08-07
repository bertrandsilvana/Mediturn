<?php
class Administrativo {
    public function registrarAusencia($idTurno, $conexion) {
        $sql = "UPDATE turno SET estado='ausente' WHERE id_turno='$idTurno'";
        return $conexion->query($sql);
    }

    public function verTurnos($conexion) {
        $sql = "SELECT * FROM turno";
        return $conexion->query($sql);
    }
}
?>

