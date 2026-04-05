<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab #1 Introducción al Lenguaje PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="seccion" id="1">
        <h1>Problema 1</h1>
        <p>Ingrese el radio del circulo:</p>
        <form id="form1" method="POST">
            <input id="radio" type="number" name="radio" required>
            <button type="submit">Aceptar</button>
            <p id="resultado1">
            </p>
        </form>
    </div>

    <div class="seccion" id="2">
        <h1>Problema 2</h1>
        <p>Ingrese las pulgadas:</p>
        <form id="form2" method="POST">
            <input type="number" name="pulgadas" required>
            <button type="submit">Aceptar</button>
            <p id="resultado2">
            </p>
        </form>
    </div>
</body>

<script src="conector.js"></script>
</html>