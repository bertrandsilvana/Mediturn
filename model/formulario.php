<?php
class Formulario {
    public $id;
    public $respuestas;
    public $id_turno;

    public function __construct($respuestas, $id_turno) {
        $this->respuestas = $respuestas;
        $this->id_turno = $id_turno;
    }

    public function guardar($conexion) {
        $sql = "INSERT INTO formulario_previo (respuestas, id_turno) 
                VALUES ('$this->respuestas', '$this->id_turno')";
        return $conexion->query($sql);
    }
}
?>

