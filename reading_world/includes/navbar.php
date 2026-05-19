<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold fs-2" href="index.php" aria-label="Reading World"></a>
            <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'index.php' ? 'active' : '' ?>" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'news.php' ? 'active' : '' ?>" href="news.php">Noticias</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'appointments.php' ? 'active' : '' ?>" href="appointments.php">Citas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'profile.php' ? 'active' : '' ?>" href="profile.php">Perfil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'login.php' ? 'active' : '' ?>" href="login.php">Iniciar sesión</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'register.php' ? 'active' : '' ?>" href="register.php">Registrarse</a>
                </li>
            </ul>
        </div>

    </div>
</nav>