<?php
require_once 'core/Controller.php';

class HomeController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        // Página principal del hotel
        $this->view('home/index'); 
    }
}