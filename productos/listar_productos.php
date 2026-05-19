<?php
include("../config/conexion.php");

session_start();
if(!isset($_SESSION['usuario'])){
    header("location: ../login.php"); // Corregido: añade ../ para salir de la carpeta productos
    exit();
}

$sql = "SELECT * FROM producto";
$resultado = mysqli_query($conexion, $sql);

include("../layout/header.php");
?>

<h2 class="mb-4 text-center">Catálogo de Productos</h2>

<div class="row">
<?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>

    <div class="col-md-3 mb-3">
        <div class="card shadow">

            <img src="../uploads/<?php echo $fila['imagen']; ?>"
                 class="card-img-top"
                 style="height:200px; object-fit:cover;" 
                 alt="<?php echo $fila['producto']; ?>">

            <div class="card-body">

                <h5 class="card-title">
                    <?php echo $fila['producto']; ?>
                </h5>

                <p class="card-text">
                    Precio:
                    <strong>
                        $<?php echo number_format($fila['precio'], 0, ',', '.'); ?>
                    </strong>
                </p>

                <p class="card-text">
                    Stock: <?php echo $fila['cantidad']; ?>
                </p>

                <p class="card-text">
                    Categoría: <?php echo $fila['categoria']; ?>
                </p>

                <p style="color: <?php echo ($fila['estado'] == 'Activo') ? 'green' : 'red'; ?>;">
                    <?php echo $fila['estado']; ?>
                </p>

                <a href="#" class="btn btn-success w-100">
                    Comprar
                </a>

            </div>
        </div>
    </div>

<?php } ?>
</div>

<a href="../index.php" class="btn btn-primary">
    Volver al sistema
</a>

<?php include("../layout/footer.php"); ?>