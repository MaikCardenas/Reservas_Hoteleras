<?php

class Habitacion
{
    private $numero;
    private $tipo;
    private $tarifaPorNoche;
    private $estado;

    public function __construct($numero, TipoHabitacion $tipo, $tarifaPorNoche)
    {
        if ($numero < 1) {
            throw new DatoInvalidoException('El número de habitación debe ser positivo.');
        }
        if (!is_finite($tarifaPorNoche) || $tarifaPorNoche <= 0) {
            throw new DatoInvalidoException('La tarifa por noche debe ser positiva.');
        }

        $this->numero = $numero;
        $this->tipo = $tipo;
        $this->tarifaPorNoche = $tarifaPorNoche;
        $this->estado = EstadoHabitacion::Disponible;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function getTarifaPorNoche()
    {
        return $this->tarifaPorNoche;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function estaDisponible()
    {
        return $this->estado === EstadoHabitacion::Disponible;
    }

    public function ocupar()
    {
        if (!$this->estaDisponible()) {
            throw new HabitacionNoDisponibleException(
                "La habitación {$this->numero} no está disponible."
            );
        }

        $this->estado = EstadoHabitacion::Ocupada;
    }

    public function liberar()
    {
        if ($this->estado !== EstadoHabitacion::Ocupada) {
            throw new HotelException(
                "No se puede liberar la habitación {$this->numero} porque no está ocupada."
            );
        }

        $this->estado = EstadoHabitacion::Disponible;
    }

    public function enMantenimiento()
    {
        if (!$this->estaDisponible()) {
            throw new HotelException(
                "Solo una habitación disponible puede pasar a mantenimiento."
            );
        }

        $this->estado = EstadoHabitacion::EnMantenimiento;
    }
}
