<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>formulario</title>
</head>
<body>
    <h1>Formulario de la calculadora</h1>

    <form method="post">
        Primer número:
        <input type="number" step="any" name="primerNumeroIntroducidoPorElUsuario" required>
        <br>
        <br>
        Segundo número (la raíz solo usa el primero):
        <input type="number" step="any" name="segundoNumeroIntroducidoPorElUsuario">
        <br>
         <br>

        Operacion:
        <select name="operacionElegidaPorElUsuario">
            <optgroup label="Calculadora básica">
                <option value="sumar">Sumar</option>
                <option value="restar">Restar</option>
                <option value="multiplicar">Multiplicar</option>
                <option value="dividir">Dividir</option>
            </optgroup>
            <optgroup label="Calculadora científica">
                <option value="potencia">Potencia</option>
                <option value="raiz">Raíz cuadrada del primero</option>
            </optgroup>
        </select>

        <br>
        <br>

        <button type="submit" formaction="calculadora.php">Calcular (básica)</button>
        <button type="submit" formaction="CalculadoraCientifica.php">Calcular (científica)</button>
    </form>

    <br>
    <a href="index.php">Ir a la pagina principal</a>
</body>
</html>
