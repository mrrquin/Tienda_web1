<?php
session_start();
include("config/conexion.php");
$correo =$_POST['correo'];
$password =$_POST['password'];
$sql = "SELECT * FROM usuarios
WHERE correo = '$correo'
AND password='$password'";

$resultado = mysqli_query($conexion, $sql);

if(mysqli_num_rows($resultado) > 0){
    $usuario =mysqli_fetch_assoc($resultado);
    $_SESSION['usuario'] =$usuario['nombre'];
    $_SESSION['correo'] =$usuario['correo'];
    header("Location: dashboard.php");
} else {
    echo "
    <script>
    alert('Correo o contraseña incorrectos');
    window.location='login.php';
    </script>
    ";
}
?>