<?php
class HomeController {
    public function index() {
        $message = "¡Hola desde el controlador!";
        require __DIR__ . '/../views/home.php';
    }
}
