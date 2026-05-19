<?php
  include("../config/conexion.php");

  $sql = "SELECT * FROM empleado";
  $resultado = mysqli_query($conexion, $sql);
   session_start();
if(!isset($_SESSION['usuario'])){
    header("location: login.php");


}




  if(!$resultado){
    die("Error en la consulta: " . mysqli_error($conexion));
}
echo "Filas: " . mysqli_num_rows($resultado);

  include("../layout/header.php");
?>

<h2 class="mb-4 text-center">Lista de Empleados</h2>
<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Cargo</th>
      <th>Salario</th>
      <th>Edad</th>
      <th>Fecha</th>
     
    </tr>
  </thead>

  <tbody>
    <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
      <tr>
        <td><?php echo $fila['id']; ?></td>
        <td><?php echo $fila['nombre']; ?></td>
        <td><?php echo $fila['cargo']; ?></td>
        <td><?php echo $fila['salario']; ?></td>
        <td><?php echo $fila['edad']; ?></td>
        <td><?php echo $fila['fecha']; ?></td>
        
      </tr>
    <?php } ?>
  </tbody>
</table>
<a href="../index.php" class="btn btn-primary">
Volver al sistema
</a>
<?php include("../layout/footer.php"); ?>