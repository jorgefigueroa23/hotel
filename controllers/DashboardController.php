<?php

require_once 'core/Controller.php';

class DashboardController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireLogin(); // obliga a tener sesión
    }

    public function index()
    {
        require_once 'models/Usuario.php';
        require_once 'config/db.php';
        $conn = Database::connect();

        $usuarios = $conn->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
        $habitaciones = $conn->query("SELECT COUNT(*) as total FROM habitaciones")->fetch_assoc()['total'];
        $disponibles = $conn->query("SELECT COUNT(*) as total FROM habitaciones WHERE estado='disponible'")->fetch_assoc()['total'];
        $ocupadas = $conn->query("SELECT COUNT(*) as total FROM habitaciones WHERE estado='ocupada'")->fetch_assoc()['total'];

        $this->view('home/dashboard', compact('usuarios', 'habitaciones', 'disponibles', 'ocupadas'));
    }
}