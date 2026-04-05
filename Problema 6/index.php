<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>
    <link rel="stylesheet" href="style3.css">
</head>

<body>

<div class="calculadora">
    <input type="text" id="pantalla" disabled>

    <div class="botones">
        <button onclick="limpiar()" class="clear">C</button>
        <button onclick="setOperador('/')" class="operador">÷</button>
        <button onclick="setOperador('*')" class="operador">×</button>
        <button onclick="setOperador('-')" class="operador">−</button>

        <button onclick="agregar(7)">7</button>
        <button onclick="agregar(8)">8</button>
        <button onclick="agregar(9)">9</button>
        <button onclick="setOperador('+')" class="operador">+</button>

        <button onclick="agregar(4)">4</button>
        <button onclick="agregar(5)">5</button>
        <button onclick="agregar(6)">6</button>
        <button onclick="calcular()" class="igual">=</button>

        <button onclick="agregar(1)">1</button>
        <button onclick="agregar(2)">2</button>
        <button onclick="agregar(3)">3</button>
        <button onclick="agregar(0)" style="grid-column: span 2;">0</button>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>