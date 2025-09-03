<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            $userModel = new User();

            if ($userModel->checkCredentials($username, $password)) {
                session_start();
                $_SESSION['user'] = $username;
                header("Location: /teachertools/public/index.php?url=home");
                exit;
            } else {
                $error = "Usuario o contraseña incorrectos";
                require __DIR__ . '/../views/auth/login.php';
            }
        } else {
            require __DIR__ . '/../views/auth/login.php';
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: /teachertools/public/index.php?url=login");
        exit;
    }
}
