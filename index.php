<?php include("layout/header.php"); 
header ("location: login.php")

?>

<h2 class="text-center mb-4">Panel de Administración</h2>
<div class="row">


  <div class="col-md-4">
    <div class="card">
      <div class="card-body text-center">
        <h5>Usuarios</h5>
        <a href="usuarios/registro_usuario.html" class="btn btn-primary">
          Registrar Usuario
        </a>
        <hr>
        <a href="usuarios/listar_usuarios.php" class="btn btn-primary">
          Lista de Usuarios
        </a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card">
      <div class="card-body text-center">
        <h5>Productos</h5>
        <a href="productos/registro_producto.html" class="btn btn-success">
          Registrar Producto
        </a>
        <hr>
        <a href="productos/listar_productos.php" class="btn btn-success">
          Lista de Producto
        </a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card">
      <div class="card-body text-center">
        <h5>Empleados</h5>
        <a href="empleados/registro_empleado.html" class="btn btn-warning">
          Registrar Empleado
        </a>
        <hr>
        <a href="empleados/listar_empleados.php" class="btn btn-warning">
          Lista de Empleados
        </a>
      </div>
    </div>
  </div>
</div>

<?php include("layout/footer.php"); ?>