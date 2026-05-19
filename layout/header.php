<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Tienda Virtual</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <link rel="stylesheet" href="/tienda_web/assets/css/estilos.css">
</head>

<body>
  <div class="layout">

    <nav class="navbar navbar-dark bg-dark navbar-expand-lg">
      <div class="container">
        <a class="navbar-brand" href="/tienda_web/index.php">
          TechStore
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="menuNav">
          <div class="navbar-nav">
            <a class="nav-link text-white" href="/tienda_web/usuarios/registro_usuario.html">
              Usuarios
            </a>
            <a class="nav-link text-white" href="/tienda_web/productos/registro_producto.html">
              Productos
            </a>
            <a class="nav-link text-white" href="/tienda_web/empleados/registro_empleado.html">
              Empleados
            </a>
          </div>
        </div>
      </div>
    </nav>

    <main class="container mt-4">