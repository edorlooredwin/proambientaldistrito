<?php

class TareaService
{

    public function calcularFechaProximoSeguimiento($fecha,$dias)
    {
        $fecha = new DateTime($fecha);

        while($dias > 0)
        {
            $fecha->modify('+1 day');

            if($fecha->format('N') < 6)
            {
                $dias--;
            }
        }

        return $fecha->format('Y-m-d');
    }

    public function calcularUrgencia($prioridad, $estado, $diasRestantes, $fechaProximoSeguimiento)
    {
        // Si está completada, urgencia siempre 0
        if ($estado == "completada") {
            return 0;
        }


        $pesoPrioridad = [
            "alta" => 3,
            "media" => 2,
            "baja" => 1
        ];


        $urgencia = ($pesoPrioridad[$prioridad] * 10)
                + max(0, 30 - $diasRestantes);
        // Si la fecha ya pasó, sumar 50
        $hoy = new DateTime();
        $fechaSeguimiento = new DateTime($fechaProximoSeguimiento);

        if ($fechaSeguimiento < $hoy) {
            $urgencia += 50;
        }
        return $urgencia;
    }

    public function preparar($datos)
    {
        $datos['fecha_proximo_seguimiento'] =
            $this->calcularFechaProximoSeguimiento(
                $datos['fecha'],
                $datos['dias']
            );

        $datos['urgencia'] =
            $this->calcularUrgencia(
                $datos['prioridad'],
                $datos['estado'],
                $datos['dias'],
                $datos['fecha_proximo_seguimiento']
            );

        return $datos;
    }

    public function validarFecha($fecha)
    {
        $hoy = new DateTime(date('Y-m-d'));
        $fechaIngresada = new DateTime($fecha);
        return $fechaIngresada >= $hoy;
    }

    public function validarCambioEstado($estadoActual, $nuevoEstado)
    {
        $flujo = [
            "pendiente" => "en_progreso",
            "en_progreso" => "completada",
            "completada" => null
        ];
        return $flujo[$estadoActual] === $nuevoEstado;
    }
}