<?php
    if ($_POST['radio'] ?? false && $_POST['radio'] > 0) {
        $radio = $_POST['radio'];
        $area = $radio * $radio * 3.1416;
        echo "El area de un circulo con radio $radio es: $area";
    }
?>