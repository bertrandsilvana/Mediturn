<?php
class Turno {
    public $id;
    public $fecha;
    public $hora;
    public $estado;
    public $dni_paciente;

    public function __construct($id, $fecha, $hora, $estado, $dni_paciente) {
        $this->id = $id;
        $this->fecha = $fecha;
        $this->hora = $hora;
        $this->estado = $estado;
        $this->dni_paciente = $dni_paciente;
    }

    public static function obtenerTodos($conexion) {
        $sql = "SELECT * FROM turno";
        return $conexion->query($sql);
    }
}
?>

