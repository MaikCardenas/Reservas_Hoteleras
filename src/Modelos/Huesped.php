<?php

class Huesped
{
    private $documento;
    private $nombre;
    private $telefono;

    public function __construct($documento, $nombre, $telefono)
    {
        if (trim($documento) === '' || trim($nombre) === '' || trim($telefono) === '') {
            throw new DatoInvalidoException(
                'Documento, nombre y teléfono son obligatorios.'
            );
        }

        $this->documento = trim($documento);
        $this->nombre = trim($nombre);
        $this->telefono = trim($telefono);
    }

    public function getDocumento()
    {
        return $this->documento;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getTelefono()
    {
        return $this->telefono;
    }
}
