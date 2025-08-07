<?php
class Paciente {
    public $dni;
    public $nombre;
    public $email;
    public $telefono;

    public function __construct($dni, $nombre, $email, $telefono) {
        $this->dni = $dni;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->telefono = $telefono;
    }

    public function reservarTurno($fecha, $hora, $conexion) {
        $sql = "INSERT INTO turno (fecha, hora, estado, dni_paciente) VALUES ('$fecha', '$hora', 'agendado', '$this->dni')";
        return $conexion->query($sql);
    }

    public function cancelarTurno($idTurno, $conexion) {
        $sql = "UPDATE turno SET estado='cancelado' WHERE id_turno='$idTurno' AND dni_paciente='$this->dni'";
        return $conexion->query($sql);
    }
}
?>

