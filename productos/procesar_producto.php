
<?php

  include("../config/conexion.php");

$producto = $_POST['producto'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];
$categoria = $_POST['categoria'];
$estado = $_POST['estado'];
$total = $precio * $cantidad;

$imagen = $_FILES ['imagen'] ['name'];
$ruta = "../uploads/". $imagen;

move_uploaded_file($_FILES['imagen']['tmp_name'],$ruta);

  $sql = "INSERT INTO producto (nombre , precio, cantidad, categoria, estado,imagen )
  VALUES ('$producto','$precio','$cantidad','$categoria','$estado','$imagen')";

  mysqli_query($conexion, $sql);

include("../layout/header.php");
?>
    
<div class="card shadow">
  <div class="card-header bg-success text-white">
    <h3>Producto Registrado</h3>
  </div>
  <div class="card-body">
     <p><strong>estado :</strong> <?php echo $estado; ?></p>
     <p><strong>categoria:</strong> <?php echo $categoria; ?></p>
    <p><strong>Producto:</strong> <?php echo $producto; ?></p>
    <p><strong>Precio:</strong> $<?php echo $precio; ?></p>
    <p><strong>Cantidad:</strong> <?php echo $cantidad; ?></p>
    <p><strong>Total:</strong> $<?php echo $total; ?></p>

    <!-- MOSTRAR IMAGEN -->
    <img src="../uploads/<?php echo $imagen; ?>" width="150" class="mt-3">
    <br>
    
    <a href="../index.php" class="btn btn-secondary mt-3">
      Volver al sistema
    </a>
  </div>
</div>
<?php include("../layout/footer.php");?>

