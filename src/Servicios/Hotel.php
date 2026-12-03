<?php

class Hotel
{
    private $nombre;
    private $habitaciones = [];
    private $reservas = [];
    private $generador;

    public function __construct($nombre, GeneradorCodigo $generador)
    {
        if (trim($nombre) === '') {
            throw new DatoInvalidoException('El nombre del hotel es obligatorio.');
        }

        $this->nombre = trim($nombre);
        $this->generador = $generador;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function registrarHabitacion(Habitacion $habitacion)
    {
        $numero = $habitacion->getNumero();
        if (isset($this->habitaciones[$numero])) {
            throw new HotelException("Ya existe la habitación número {$numero}.");
        }

        $this->habitaciones[$numero] = $habitacion;
    }

    public function crearReserva(
        int $numeroHabitacion,
        Huesped $huesped,
        $noches
    ) {
        $habitacion = $this->habitaciones[$numeroHabitacion] ?? null;
        if ($habitacion === null) {
            throw new HabitacionNoEncontradaException(
                "No existe la habitación número {$numeroHabitacion}."
            );
        }
        if (!$habitacion->estaDisponible()) {
            throw new HabitacionNoDisponibleException(
                "La habitación {$numeroHabitacion} no está disponible."
            );
        }

        // Se valida antes de crear el código para no saltar números.
        if ($noches < 1) {
            throw new EstadiaInvalidaException(
                'La estadía debe ser de al menos una noche.'
            );
        }

        $codigo = $this->generador->siguiente();
        $reserva = new Reserva($codigo, $huesped, $habitacion, $noches);

        $habitacion->ocupar();
        $this->reservas[$codigo] = $reserva;

        return $reserva;
    }

    public function cancelarReserva($codigo)
    {
        $reserva = $this->reservas[$codigo] ?? null;
        if ($reserva === null) {
            throw new HotelException("No existe la reserva {$codigo}.");
        }

        $reserva->cancelar();
    }

    public function consultarDisponibles()
    {
        $disponibles = [];

        foreach ($this->habitaciones as $habitacion) {
            if ($habitacion->estaDisponible()) {
                $disponibles[] = $habitacion;
            }
        }

        return $disponibles;
    }
}
