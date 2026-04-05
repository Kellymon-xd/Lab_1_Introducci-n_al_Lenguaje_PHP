<?php
$author1 = "John Doe";
$author2 = "Max Mustermann";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Hello World</title>

<style>
body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: "Trebuchet MS", Arial, sans-serif;
    background: linear-gradient(135deg, #fdf6f9, #f0f7ff);
}

.contenedor {
    background: white;
    padding: 2.5rem;
    border-radius: 1.5rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    text-align: center;
    max-width: 400px;
}

h1 {
    color: #5c6bc0;
    margin-bottom: 1rem;
}

p {
    font-size: 1.1rem;
    color: #444;
}
</style>
</head>

<body>

<div class="contenedor">
    <h1>Hello World! 🌍</h1>
    <p>
        This dynamic web page was created by <strong><?php echo $author1; ?></strong> 
        and <strong><?php echo $author2; ?></strong>.
    </p>
</div>

</body>
</html>