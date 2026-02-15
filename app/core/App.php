<?php

class App {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        // Инициализация сессии и модуля безопасности
        Security::initSession();
        Security::setSecurityHeaders();

        $urlParts = $this->parseUrl();

        require_once '../app/routes.php';

        $route = '';
        
        if (isset($urlParts[0]) && $urlParts[0] !== '') {
            $route = $urlParts[0];
        }

        if (isset($urlParts[1])) {
            $route = $urlParts[0] . '/' . $urlParts[1];
        }

        if (isset($urlParts[2])) {
            $route = $urlParts[0] . '/' . $urlParts[1] . '/' . $urlParts[2];
        }

        if (isset($routes[$route])) {
            $this->controller = $routes[$route]['controller'];
            $this->method = $routes[$route]['method'];
            $this->params = array_slice($urlParts, 3);
        } else {
                   require_once '../app/views/404.php';
            return;
        }

        require_once '../app/controllers/' . $this->controller . '.php';

        $this->controller = new $this->controller;

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    /**
     * Парсинг URL
     * @return array
     */
    private function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [''];
    }
}
