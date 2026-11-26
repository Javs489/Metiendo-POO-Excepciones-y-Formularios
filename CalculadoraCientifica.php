<?php

require_once __DIR__ . "/clases/CalculadoraCientifica.php";

$mensajeDelResultado = "";
$mensajeDelError = "";

try
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST")
    {
        throw new InvalidArgumentException("Entra desde el formulario para poder calcular");
    }

    $primerNumeroIntroducidoPorElUsuario = $_POST["primerNumeroIntroducidoPorElUsuario"] ?? "";
    $segundoNumeroIntroducidoPorElUsuario = $_POST["segundoNumeroIntroducidoPorElUsuario"] ?? "";
    $operacionElegidaPorElUsuario = $_POST["operacionElegidaPorElUsuario"] ?? "";

    if (!is_numeric($primerNumeroIntroducidoPorElUsuario))
    {
        throw new InvalidArgumentException("El primer número es obligatorio y debe ser numérico");
    }
    if ($operacionElegidaPorElUsuario !== "raiz" && !is_numeric($segundoNumeroIntroducidoPorElUsuario))
    {
        throw new InvalidArgumentException("El segundo número es obligatorio y debe ser numérico");
    }

    $primerNumeroConvertidoAReal = (float) $primerNumeroIntroducidoPorElUsuario;
    $segundoNumeroConvertidoAReal = (float) $segundoNumeroIntroducidoPorElUsuario;

    $calculadoraCientificaDeLaPagina = new CalculadoraCientifica();

    switch ($operacionElegidaPorElUsuario)
    {
        case "sumar":
         $resultadoDeLaOperacion = $calculadoraCientificaDeLaPagina->sumar($primerNumeroConvertidoAReal, $segundoNumeroConvertidoAReal);
        
            break;
        case "restar":
             $resultadoDeLaOperacion = $calculadoraCientificaDeLaPagina->restar($primerNumeroConvertidoAReal, $segundoNumeroConvertidoAReal);
            break;
        case "multiplicar":
         $resultadoDeLaOperacion = $calculadoraCientificaDeLaPagina->multiplicar($primerNumeroConvertidoAReal, $segundoNumeroConvertidoAReal);
            break;
        case "dividir": 
         $resultadoDeLaOperacion = $calculadoraCientificaDeLaPagina->dividir($primerNumeroConvertidoAReal, $segundoNumeroConvertidoAReal);
          
            break;
        case "potencia":
            $resultadoDeLaOperacion = $calculadoraCientificaDeLaPagina->potencia($primerNumeroConvertidoAReal, $segundoNumeroConvertidoAReal);
            break;
        case "raiz":
            $resultadoDeLaOperacion = $calculadoraCientificaDeLaPagina->raiz($primerNumeroConvertidoAReal);
            break;
        default:
            throw new InvalidArgumentException("La operación elegida no existe");
    }

    $mensajeDelResultado = "Resultado de " . $operacionElegidaPorElUsuario . ": " . $resultadoDeLaOperacion;
}
catch (Exception $excepcionCapturada)
{
    $mensajeDelError = $excepcionCapturada->getMessage();
}
catch (Throwable $falloInesperadoCapturado)
{
    $mensajeDelError = "Ha ocurrido un error inesperado: " . $falloInesperadoCapturado->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>calculadora científica</title>
</head>
<body>
    <h1>Calculadora científica</h1>

    <?php if ($mensajeDelResultado !== ""): ?>
        <p><?= htmlspecialchars($mensajeDelResultado) ?></p>
    <?php endif; ?>

    <?php if ($mensajeDelError !== ""): ?>
        <p>Error: <?= htmlspecialchars($mensajeDelError) ?></p>
    <?php endif; ?>

    <a href="formulario.php">Volver al formulario</a><br>
    <a href="index.php">Ir a la pagina principal</a>
</body>
</html>
