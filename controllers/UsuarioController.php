<?php
require_once 'core/Controller.php';

class UsuarioController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    // Este método es el que App.php busca por defecto
    public function index()
    {
        // Puedes redirigir directamente al login o cargar una vista
        $this->redirect('usuario/login');
    }

    public function login()
    {
        require_once 'models/Usuario.php';
        $usuarioModel = new Usuario();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['usuario'] ?? '';
            $contrasena = $_POST['contrasena'] ?? '';

            $user = $usuarioModel->login($username);

            if ($user && password_verify($contrasena, $user['password'])) {
                $_SESSION['usuario'] = $user['nombre'];
                $this->redirect('dashboard');
            } else {
                $error = "Usuario o contraseña incorrectos.";
                $this->view('usuario/login', compact('error'));
            }
        } else {
            $this->view('usuario/login');
        }
    }

    public function logout()
    {
        session_destroy();
        $this->redirect('');
    }
}