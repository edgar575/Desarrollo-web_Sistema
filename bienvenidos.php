<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página Principal</title>
    <link rel="stylesheet" href="css/bienvenidos.css">
</head>
<body>

    <nav>
        <div class="logo">Mi Sistema Web</div>
        <ul>
            <li><a href="#">Inicio</a></li>
            <li><a href="#">Perfil</a></li>
            <li><a href="#">Configuración</a></li>
            <li><a href="logout.php">Cerrar sesión</a></li>
        </ul>
    </nav>

    <div class="contenido">
        <h1>¡Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>! 👋</h1>
        <p>Has iniciado sesión exitosamente. Desde aquí podrás acceder a las funciones principales del sistema.</p>
        <button class="boton" onclick="window.location.href='logout.php'">Cerrar sesión</button>
    </div>

    <footer>
        © <?php echo date("Y"); ?> Sistema Web de Prácticas — Desarrollado por Gilmar
    </footer>

</body>
</html>