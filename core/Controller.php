<?php

class Controller
{
    public function __construct()
    {
        // Iniciar sesión una sola vez para todos los controladores
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    protected function view($ruta, $data = [])
    {
        extract($data); // Convierte claves del array en variables
        require_once "views/$ruta.php";
    }

    protected function redirect($ruta)
    {
        header("Location: /hotel/$ruta");
        exit;
    }

    protected function requireLogin()
    {
        if (!isset($_SESSION['usuario'])) {
            $this->redirect('usuario/login');
        }
    }
}