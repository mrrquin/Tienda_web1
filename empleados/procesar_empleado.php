<?php

include("../config/conexion.php");

$nombre = $_POST['nombre'];
$cargo = $_POST['cargo'];
$salario = $_POST['salario'];
$edad = $_POST['edad'];
$fecha = date("Y-m-d");


$bono = ($salario > 2000000) ? $salario * 0.10 : $salario * 0.05;
$total = $salario + $bono;

$mensaje = ($edad < 18) 
    ? "<strong class='text-danger'>No puede ser empleado</strong>" 
    : "<strong class='text-success'>Empleado registrado correctamente</strong>";

     $sql = "INSERT INTO empleados (nombre, cargo, salario, edad, fecha)
  VALUES ('$nombre','$cargo','$salario','$edad','$fecha')";

  mysqli_query($conexion, $sql);


include("../layout/header.php");

echo $mensaje;

if ($edad >= 18):
?>

<div class="card">
  <div class="card-header bg-warning text-white">
    <h3>Empleado Registrado</h3>
  </div>

  <div class="card-body">
    <p><strong>Nombre:</strong> <?= $nombre; ?></p>
    <p><strong>Cargo:</strong> <?= $cargo; ?></p>
    <p><strong>Bono:</strong> $<?= $bono; ?></p>
    <p><strong>Total:</strong> $<?= $total; ?></p>
    <p><strong>Fecha:</strong> <?= $fecha; ?></p>

    <a href="../index.php" class="btn btn-secondary mt-3">
      Volver al inicio
    </a>
  </div>
</div>

<?php 
endif; 
include("../layout/footer.php");
?>