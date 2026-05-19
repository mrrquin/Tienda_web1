<?php
include("../config/conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$tipo = $_POST['tipo'];

$sql = "UPDATE usuarios SET
nombre='$nombre',
correo='$correo',
tipo='$tipo'
WHERE id=$id";

mysqli_query($conexion, $sql);

header("Location: listar_usuarios.php");
?>