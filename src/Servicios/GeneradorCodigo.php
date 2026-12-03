<?php

class GeneradorCodigo
{
    private $prefijo;
    private $contador;

    public function __construct($prefijo = 'RES', $contadorInicial = 1)
    {
        if (trim($prefijo) === '') {
            throw new DatoInvalidoException('El prefijo del código no puede estar vacío.');
        }
        if ($contadorInicial < 1) {
            throw new DatoInvalidoException('El contador inicial debe ser positivo.');
        }

        $this->prefijo = trim($prefijo);
        $this->contador = $contadorInicial;
    }

    public function siguiente()
    {
        $codigo = $this->prefijo . '-' . str_pad(
            (string) $this->contador,
            3,
            '0',
            STR_PAD_LEFT
        );
        $this->contador++;

        return $codigo;
    }
}
