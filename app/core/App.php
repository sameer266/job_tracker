<?php

class App {

    protected $controller = DEFAULT_CONTROLLER;
    protected $method = DEFAULT_METHOD;
    protected $params = [];

    public function __construct()
    {
        $url = $this->getUrl();


        if (!empty($url[0])) {

            $controllerName = ucfirst($url[0]) . 'Controller';

            $controllerPath = __DIR__ . '/../controllers/' . $controllerName . '.php';

            if (file_exists($controllerPath)) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        // Load controller file
        require_once __DIR__ . '/../controllers/' . $this->controller . '.php';

        // Create controller object
        $this->controller = new $this->controller;


        if (!empty($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }


        $this->params = $url ? array_values($url) : [];

        call_user_func_array(
            [$this->controller, $this->method],
            $this->params
        );
    }

    private function getUrl()
    {
        if (isset($_GET['url'])) {
            return explode('/', rtrim($_GET['url'], '/'));
        }
        return [];
    }
}
