<?php

$mensajeDelError = "";
$numeroLimiteConvertidoANumeroEntero = null;

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
    try
    {
        $numeroLimiteIntroducidoPorElUsuario = $_POST["numeroLimiteIntroducidoPorElUsuario"] ?? "";

        if (filter_var($numeroLimiteIntroducidoPorElUsuario, FILTER_VALIDATE_INT) === false)
        {
            throw new InvalidArgumentException("debes introducir un numero entero");
        }

        $numeroLimiteConvertidoANumeroEntero = (int) $numeroLimiteIntroducidoPorElUsuario;

        if ($numeroLimiteConvertidoANumeroEntero < 1 || $numeroLimiteConvertidoANumeroEntero > 1000)
        {
            $numeroLimiteConvertidoANumeroEntero = null;
            throw new RangeException("el número tiene que estar entre 1 y 1000");
        }
    }
    catch (Exception $excepcionCapturada)
    {
        $mensajeDelError = $excepcionCapturada->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>numero</title>
</head>
<body>
    <h1>Números invertidos</h1>

    <form method="post">
        Introduce un número (1 a 1000):
        <input type="number" name="numeroLimiteIntroducidoPorElUsuario" required>
        <input type="submit" value="Contar">
    </form>

    <?php if ($mensajeDelError !== ""): ?>
        <p>Error: <?= htmlspecialchars($mensajeDelError) ?></p>
    <?php endif; ?>

    <?php if ($numeroLimiteConvertidoANumeroEntero !== null): ?>
        <p>Empieza la cuenta de 1 a <?= $numeroLimiteConvertidoANumeroEntero ?></p>
        <?php
        for ($contadorDeNumerosAscendente = 1; $contadorDeNumerosAscendente <= $numeroLimiteConvertidoANumeroEntero; $contadorDeNumerosAscendente++)
        {
            echo $contadorDeNumerosAscendente . "<br>";
        }

        echo "<p>Ahora empieza la cuenta atras</p>";

        for ($contadorDeNumerosDescendente = $numeroLimiteConvertidoANumeroEntero; $contadorDeNumerosDescendente >= 1; $contadorDeNumerosDescendente--)
        {
            echo $contadorDeNumerosDescendente . "<br>";
        }
        ?>
    <?php endif; ?>

    <br>
    <a href="index.php">Ir a la pagina principal</a>
</body>
</html>
