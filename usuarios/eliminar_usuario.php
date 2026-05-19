<?php
include(../config/conexion.php);

$id = $_GET['ID'];
$sql = "DELETE FROM  usuarios where id=$id";

mysqli_query ($cpnexion, $sql);

header("location: listar_usuarios.php");
?>