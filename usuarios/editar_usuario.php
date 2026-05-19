<?php
include("../config/conexion.php");
$id = $_GET['id'];
$sql = "SELECT * FROM usuarios WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$fila = mysqli_fetch_assoc($resultado);
include("../layout/header.php");
?>

<h2 class="mb-4 text-center">Editar Usuario</h2>

<form action="actualizar_usuario.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?php echo $fila['nombre']; ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Correo</label>
        <input type="email" name="correo" class="form-control" value="<?php echo $fila['correo']; ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Tipo</label>
        <select name="tipo" class="form-select">
            <option value="cliente" <?php if($fila['tipo']=="cliente") echo "selected"; ?>>Cliente</option>
            <option value="admin" <?php if($fila['tipo']=="admin") echo "selected"; ?>>Administrador</option>
        </select>
    </div>

    <button class="btn btn-primary">Actualizar</button>
    <button href="listar_usuarios.php" class="btn btn-secundary">Volver</button>
</form>

<?php include("../layout/footer.php"); ?>