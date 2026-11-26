<?php

require_once __DIR__ . "/clases/Calculadora.php";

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

    if (!is_numeric($primerNumeroIntroducidoPorElUsuario) || !is_numeric($segundoNumeroIntroducidoPorElUsuario))
    {
        throw new InvalidArgumentException("Los dos números son obligatorios y deben ser numéricos");
    }

    $primerNumeroConvertidoAReal = (float) $primerNumeroIntroducidoPorElUsuario;
    $segundoNumeroConvertidoAReal = (float) $segundoNumeroIntroducidoPorElUsuario;

    $calculadoraBasicaDeLaPagina = new Calculadora();

    switch ($operacionElegidaPorElUsuario)
    {
        case "sumar":
            $resultadoDeLaOperacion = $calculadoraBasicaDeLaPagina->sumar($primerNumeroConvertidoAReal, $segundoNumeroConvertidoAReal);
            break;
        case "restar":
            $resultadoDeLaOperacion = $calculadoraBasicaDeLaPagina->restar($primerNumeroConvertidoAReal, $segundoNumeroConvertidoAReal);
            break;
        case "multiplicar":
            $resultadoDeLaOperacion = $calculadoraBasicaDeLaPagina->multiplicar($primerNumeroConvertidoAReal, $segundoNumeroConvertidoAReal);
            break;
        case "dividir":
            $resultadoDeLaOperacion = $calculadoraBasicaDeLaPagina->dividir($primerNumeroConvertidoAReal, $segundoNumeroConvertidoAReal);
            break;
        default:
            throw new InvalidArgumentException("usa la científica");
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
    <title>calculadora</title>
</head>
<body>
    <h1>Calculadora</h1>

    <?php if ($mensajeDelResultado !== ""): ?>
        <p><?= htmlspecialchars($mensajeDelResultado) ?></p>
    <?php endif; ?>

    <?php if ($mensajeDelError !== ""): ?>
        <p style="color: red;">Error: <?= htmlspecialchars($mensajeDelError) ?></p>
    <?php endif; ?>

    <a href="formulario.php">Volver al formulario</a><br>
    <a href="index.php">Ir a la pagina principal</a>
</body>
</html>
