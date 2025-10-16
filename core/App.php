<?php

class App
{
    protected $controlador = 'HomeController';
    protected $metodo = 'index';
    protected $parametro = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        if (isset($url[0]) && file_exists('controllers/' . ucfirst($url[0]) . 'Controller.php')) {
            $this->controlador = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
        }

        require_once 'controllers/' . $this->controlador . '.php';
        $this->controlador = new $this->controlador;

        if (isset($url[1]) && method_exists($this->controlador, $url[1])) {
            $this->metodo = $url[1];
            unset($url[1]);
        }

        $this->parametro = $url ? array_values($url) : [];

        call_user_func_array([$this->controlador, $this->metodo], $this->parametro);
    }

    private function parseUrl()
    {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
    }
}