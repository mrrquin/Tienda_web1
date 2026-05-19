<?php
  include("../config/conexion.php");

  session_start();
if(!isset($_SESSION['usuario'])){
    header("location: login.php");


}


  $sql = "SELECT * FROM usuarios";
  $resultado = mysqli_query($conexion, $sql);

  include("../layout/header.php");
?>

<h2 class="mb-4 text-center">Lista de Usuarios</h2>
<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Correo</th>
      <th>Tipo</th>
      <th>Fecha</th>
      <th>Accion</th>
    </tr>
  </thead>

  <tbody>
    <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
      <tr>
        <td><?php echo $fila['id']; ?></td>
        <td><?php echo $fila['nombre']; ?></td>
        <td><?php echo $fila['correo']; ?></td>
        <td><?php echo $fila['tipo']; ?></td>
        <td><?php echo $fila['fecha']; ?></td>
        <td>
          <a href="editar_usuario.php?id=<?php echo $fila['id']; ?>"
          class="btn btn-blue btn-sm">
          Editar 
          </a>
           <a href="eliminar_usuario.php?id=<?php echo $fila['id']; ?>"
          class="btn btn-danger btn-sm"
          onclick="return confirm('¿esta seguro de eliminar este usuario?');">
          eliminar 
          </a>


        </td>
      </tr>
    <?php } ?>
  </tbody>
</table>
<a href="../index.php" class="btn btn-primary">
Volver al sistema
</a>
<?php include("../layout/footer.php"); ?>