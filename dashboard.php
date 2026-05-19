<?php
session_start();
if(!isset($_SESSION['usuario'])){

    header("Location: login.php");

}
include("layout/header.php");
?>

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-body text-center">
      <h2>Bienvenido</h2>

      <h3>
        <?php echo $_SESSION['usuario']; ?>
      </h3>

      <p>Has iniciado sesión correctamente.</p>
      
      <a href="usuarios/listar_usuarios.php" class="btn btn-primary">
        Gestionar Usuarios
      </a>

      <a href="productos/listar_productos.php" class="btn btn-success">
        Ver Productos
      </a>
      
      <a href="logout.php" class="btn btn-danger">
        Cerrar Sesión
      </a>
    </div>
  </div>
</div>
<?php include("layout/footer.php"); ?>