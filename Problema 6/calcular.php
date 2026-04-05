<?php
$data = json_decode(file_get_contents("php://input"), true);

$num1 = floatval($data["num1"]);
$num2 = floatval($data["num2"]);
$operador = $data["operador"];

$resultado = 0;

switch ($operador) {
    case "+":
        $resultado = $num1 + $num2;
        break;
    case "-":
        $resultado = $num1 - $num2;
        break;
    case "*":
        $resultado = $num1 * $num2;
        break;
    case "/":
        if ($num2 != 0) {
            $resultado = $num1 / $num2;
        } else {
            $resultado = "Error: división por 0";
        }
        break;
    default:
        $resultado = "Operación inválida";
}

echo json_encode([
    "resultado" => $resultado
]);
?>