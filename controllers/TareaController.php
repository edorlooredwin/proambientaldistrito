<?php
require_once __DIR__.'/../models/Tarea.php';
require_once __DIR__.'/../services/TareaService.php';

class TareaController
{
    private $modelo;
    private $service;

    public function __construct()
    {
        $this->modelo = new Tarea();
        $this->service = new TareaService();
    }

    public function index()
    {
        $estado=$_GET['estado'] ?? null;
        $prioridad=$_GET['prioridad'] ?? null;
        $buscar=$_GET['buscar'] ?? null;

        $tareas =
        $this->modelo->listar(
            $estado,
            $prioridad,
            $buscar
        );

        require __DIR__ . "/../views/tareas/index.php";
    }

    public function crear()
    {
        require __DIR__ . "/../views/tareas/create.php";
    }

    public function guardar()
    {
        $datos = $_POST;

        // Validar fecha futura
        if(!$this->service->validarFecha($datos['fecha']))
        {
            die("La fecha no puede estar en el pasado");
        }

        $datos = $this->service->preparar($datos);
        $this->modelo->guardar($datos);
        header("Location:index.php");
    }

    public function editar()
    {
        $tarea = $this->modelo->buscar($_GET['id']);
        require __DIR__ . "/../views/tareas/edit.php";
    }

    public function actualizar()
    {
        $datos = $_POST;

        // Buscar tarea actual
        $tareaActual = $this->modelo->buscar($_GET['id']);

        // Validar cambio de estado
        if($tareaActual['estado'] != $datos['estado'])
        {
            if(!$this->service->validarCambioEstado(
                $tareaActual['estado'],
                $datos['estado']
            ))
            {
                die("Cambio de estado no permitido");
            }
        }

        // Validar fecha
        if(!$this->service->validarFecha($datos['fecha']))
        {
            die("La fecha no puede estar en el pasado");
        }

        $datos = $this->service->preparar($datos);
        $this->modelo->actualizar(
            $_GET['id'],
            $datos
        );
        header("Location:index.php");
    }

    public function eliminar()
    {
        $this->modelo->eliminar($_GET['id']);
        header("Location:index.php");
    }
}

?>