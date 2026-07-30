<?php

require_once __DIR__ . '/../config/database.php';

class Tarea
{
    private $db;

    public function __construct()
    {
        global $conn;
        $this->db = $conn;
    }

    public function listar($estado = null, $prioridad = null, $buscar=null)
    {
        $sql = "SELECT * FROM tareas WHERE 1=1";
        if ($estado) {
            $sql .= " AND estado='$estado'";
        }
        if ($prioridad) {
            $sql .= " AND prioridad='$prioridad'";
        }
        if($buscar){
            $sql .= " AND (
                titulo LIKE '%$buscar%'
                OR descripcion LIKE '%$buscar%'
            )";
        }
        $sql .= " ORDER BY urgencia DESC";
        return $this->db->query($sql);
    }

    public function guardar($datos)
    {
        $sql = "INSERT INTO tareas
        (
            titulo,
            descripcion,
            prioridad,
            fecha,
            dias,
            estado,
            fecha_proximo_seguimiento,
            urgencia
        )
        VALUES
        (
            '{$datos['titulo']}',
            '{$datos['descripcion']}',
            '{$datos['prioridad']}',
            '{$datos['fecha']}',
            '{$datos['dias']}',
            '{$datos['estado']}',
            '{$datos['fecha_proximo_seguimiento']}',
            '{$datos['urgencia']}'
        )";
        return $this->db->query($sql);
    }

    public function buscar($id)
    {
        return $this->db
            ->query("SELECT * FROM tareas WHERE id=$id")
            ->fetch_assoc();
    }

    public function actualizar($id,$datos)
    {
        $sql="UPDATE tareas SET
        titulo='{$datos['titulo']}',
        descripcion='{$datos['descripcion']}',
        prioridad='{$datos['prioridad']}',
        fecha='{$datos['fecha']}',
        dias='{$datos['dias']}',
        estado='{$datos['estado']}',
        fecha_proximo_seguimiento='{$datos['fecha_proximo_seguimiento']}',
        urgencia='{$datos['urgencia']}'
        WHERE id=$id";
        return $this->db->query($sql);
    }

    public function eliminar($id)
    {
        return $this->db->query(
            "DELETE FROM tareas WHERE id=$id"
        );
    }
}
?>