<?php

class Calculadora
{
    public function sumar($primerOperandoDeLaCalculadora, $segundoOperandoDeLaCalculadora)
    {
    return $primerOperandoDeLaCalculadora + $segundoOperandoDeLaCalculadora;
    }

    public function restar($primerOperandoDeLaCalculadora, $segundoOperandoDeLaCalculadora)
    {
        return $primerOperandoDeLaCalculadora - $segundoOperandoDeLaCalculadora;
    }

    public function multiplicar($primerOperandoDeLaCalculadora, $segundoOperandoDeLaCalculadora)
    {
        return $primerOperandoDeLaCalculadora * $segundoOperandoDeLaCalculadora;
    }

    public function dividir($dividendoDeLaDivision, $divisorDeLaDivision)
    {
        if ($divisorDeLaDivision == 0)
        {
            throw new Exception("No se puede dividir entre cero");
        }

        return $dividendoDeLaDivision / $divisorDeLaDivision;
    }
}
