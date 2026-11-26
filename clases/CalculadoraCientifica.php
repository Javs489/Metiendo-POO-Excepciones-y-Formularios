<?php
require_once __DIR__ . "/Calculadora.php";

class CalculadoraCientifica extends Calculadora
{
    public function potencia($baseDeLaPotencia, $exponenteDeLaPotencia)
    {
    return pow($baseDeLaPotencia, $exponenteDeLaPotencia);
    }

    public function raiz($numeroDelQueSeQuiereCalcularLaRaiz)
    {
        if ($numeroDelQueSeQuiereCalcularLaRaiz < 0)
        {
            throw new Exception("No se puede calcular la raíz cuadrada de un número negativo");
        }
        return sqrt($numeroDelQueSeQuiereCalcularLaRaiz);
    }
}
