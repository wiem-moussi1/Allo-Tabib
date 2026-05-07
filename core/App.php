<?php
namespace Core;

class App {
    protected $controller = 'HomeController';
    protected $method     = 'index';
    protected $params     = [];

    public function __construct() {
        $url = $this->parseUrl();

        // Controller
        $controllerFile = APPROOT . '/controllers/' . ucfirst($url[0] ?? 'home') . 'Controller.php';
        if (file_exists($controllerFile)) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
        }

        require_once APPROOT . '/controllers/' . $this->controller . '.php';
        $controllerClass = '\\App\\Controllers\\' . $this->controller;
        $this->controller = new $controllerClass();

        // Method
        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        // Params
        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    protected function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return ['home'];
    }
}