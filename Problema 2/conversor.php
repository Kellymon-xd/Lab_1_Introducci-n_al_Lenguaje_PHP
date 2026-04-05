<?php
    if ($_POST['pulgadas'] ?? false) {
        $pulgadas = $_POST['pulgadas'];
        $centimetros = $pulgadas * 2.54;
        echo "Las pulgadas $pulgadas equivalen a: $centimetros cm";
    }
?>