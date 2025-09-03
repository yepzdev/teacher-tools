<?php
class HomeController {
    public function index() {
         session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?url=login");
            exit;
        }

        echo "<h1>Bienvenido, " . htmlspecialchars($_SESSION['user']) . "</h1>";
        echo "<a href='/teachertools/public/index.php?url=logout'>Cerrar sesión</a>";
    }
}
