<?php

  include("../config/conexion.php");

  $nombre = $_POST['nombre'];
  $correo = $_POST['correo'];
  $password = $_POST['password'];
  $tipo = $_POST['tipo'];
  // $fecha = date("d/m/Y");
  $fecha = date("Y-m-d");

  $sql = "INSERT INTO usuarios (nombre, correo, password, tipo, fecha)
  VALUES ('$nombre','$correo','$password','$tipo','$fecha')";

  mysqli_query($conexion, $sql);

  include("../layout/header.php");
?>

  <div class="card">
    <div class="card-header bg-primary text-white">
      <h3>Usuario registrado correctamente en la base de datos</h3>
    </div>

    <div class="card-body">
      <p>El usuario se registró correctamente.</p>
      <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
      <p><strong>Correo:</strong> <?php echo $correo; ?></p>
      <p><strong>Tipo de usuario:</strong> <?php echo $tipo; ?></p>
      <p><strong>Fecha:</strong> <?php echo $fecha; ?></p>
      <a href="../index.php" class="btn btn-secondary mt-3">
      Volver al inicio
      </a>
    </div>
  </div>

  <?php include("../layout/footer.php");?>

