<?php
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = $_POST['password'];
$edad = $_POST['edad'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$color = $_POST['color'];
$rango = $_POST['rango'];
$telefono = $_POST['telefono'];
$web = $_POST['web'];
$genero = $_POST['genero'];
$carrera = $_POST['carrera'];
$comentarios = $_POST['comentarios'];

$intereses = "";
if(isset($_POST['intereses'])){
    $intereses = implode(", ", $_POST['intereses']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Datos Recibidos</title>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    font-family: Arial;
    background-color: #f4f4f4;
}

.container {
    width: 50%;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

h2 {
    text-align: center;
}

.dato {
    margin: 10px 0;
    padding: 10px;
    background: #e9ecef;
    border-radius: 5px;
}
</style>

</head>
<body>

<div class="container">
    <h2><i class="bi bi-person-circle"></i> Datos Recibidos</h2>

    <div class="dato"><i class="bi bi-person"></i> Nombre: <?php echo $nombre; ?></div>
    <div class="dato"><i class="bi bi-envelope"></i> Email: <?php echo $email; ?></div>
    <div class="dato"><i class="bi bi-lock"></i> Contraseña: <?php echo $password; ?></div>
    <div class="dato"><i class="bi bi-calendar"></i> Edad: <?php echo $edad; ?></div>
    <div class="dato"><i class="bi bi-calendar-date"></i> Fecha: <?php echo $fecha; ?></div>
    <div class="dato"><i class="bi bi-clock"></i> Hora: <?php echo $hora; ?></div>
    <div class="dato"><i class="bi bi-palette"></i> Color: <?php echo $color; ?></div>
    <div class="dato"><i class="bi bi-bar-chart"></i> Nivel: <?php echo $rango; ?></div>
    <div class="dato"><i class="bi bi-telephone"></i> Teléfono: <?php echo $telefono; ?></div>
    <div class="dato"><i class="bi bi-globe"></i> Web: <?php echo $web; ?></div>
    <div class="dato"><i class="bi bi-gender-ambiguous"></i> Género: <?php echo $genero; ?></div>
    <div class="dato"><i class="bi bi-book"></i> Carrera: <?php echo $carrera; ?></div>
    <div class="dato"><i class="bi bi-list"></i> Intereses: <?php echo $intereses; ?></div>
    <div class="dato"><i class="bi bi-chat-left-text"></i> Comentarios: <?php echo $comentarios; ?></div>

</div>

</body>
</html>