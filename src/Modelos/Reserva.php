<?php

class Reserva implements Resumible
{
    private $codigo;
    private $huesped;
    private $habitacion;
    private $noches;
    private $estado;

    public function __construct(
        $codigo,
        Huesped $huesped,
        Habitacion $habitacion,
        $noches
    ) {
        if (trim($codigo) === '') {
            throw new DatoInvalidoException('El código de reserva es obligatorio.');
        }

        if ($noches < 1) {
            throw new EstadiaInvalidaException(
                'La estadía debe ser de al menos una noche.'
            );
        }

        $this->codigo = $codigo;
        $this->huesped = $huesped;
        $this->habitacion = $habitacion;
        $this->noches = $noches;
        $this->estado = EstadoReserva::Activa;
    }

    public function getCodigo()
    {
        return $this->codigo;
    }

    public function getHuesped()
    {
        return $this->huesped;
    }

    public function getHabitacion()
    {
        return $this->habitacion;
    }

    public function getNoches()
    {
        return $this->noches;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function calcularCostoTotal()
    {
        return $this->noches * $this->habitacion->getTarifaPorNoche();
    }

    public function cancelar()
    {
        if ($this->estado !== EstadoReserva::Activa) {
            throw new ReservaNoCancelableException(
                "La reserva {$this->codigo} ya no está activa."
            );
        }

        $this->habitacion->liberar();
        $this->estado = EstadoReserva::Cancelada;
    }

    public function generarResumen(): string
    {
        return sprintf(
            "Código: %s\nHuésped: %s (Documento: %s, teléfono: %s)\n" .
            "Habitación: %d - %s\nNoches: %d\nTarifa por noche: $%s\n" .
            "Costo total: $%s\nEstado: %s",
            $this->codigo,
            $this->huesped->getNombre(),
            $this->huesped->getDocumento(),
            $this->huesped->getTelefono(),
            $this->habitacion->getNumero(),
            $this->habitacion->getTipo()->value,
            $this->noches,
            number_format($this->habitacion->getTarifaPorNoche(), 2, '.', ','),
            number_format($this->calcularCostoTotal(), 2, '.', ','),
            $this->estado->value
        );
    }
}
