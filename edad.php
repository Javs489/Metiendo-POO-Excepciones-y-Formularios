<?php

$mensajeDelResultado = "";
$mensajeDelError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
    try
    {
        $edadIntroducidaPorElUsuario = $_POST["edadIntroducidaPorElUsuario"] ?? "";

        if (filter_var($edadIntroducidaPorElUsuario, FILTER_VALIDATE_INT) === false)
        {
            throw new InvalidArgumentException("La edad debe ser un número entero");
        }
        $edadConvertidaANumeroEntero = (int) $edadIntroducidaPorElUsuario;


        if ($edadConvertidaANumeroEntero < 0 || $edadConvertidaANumeroEntero > 100)
        {
            throw new RangeException("tu edad debe estar entre 0 y 100");
        }

        if ($edadConvertidaANumeroEntero < 18)
        {
            $mensajeDelResultado = "eres menor";
        }
        else
        {
            $mensajeDelResultado = "eres mayor";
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
    <title>edad</title>
</head>
<body>
    <h1>Mayor o menor de edad</h1>

    <form method="post">
        Introduce tu edad:
        <input type="number" name="edadIntroducidaPorElUsuario" required>
        <input type="submit" value="Comprobar">
    </form>

    <?php if ($mensajeDelResultado !== ""): ?>
        <p><?= htmlspecialchars($mensajeDelResultado) ?></p>
    <?php endif; ?>

    <?php if ($mensajeDelError !== ""): ?>
        <p>Error: <?= htmlspecialchars($mensajeDelError) ?></p>
    <?php endif; ?>

    <a href="index.php">Ir a la pagina principal</a>
</body>
</html>
