<?php

class App {

    protected $controller = "LoginController";
    protected $method = "index";
    protected $params = [];

    public function __construct() {
        $url = $this->parseURL();

        // controller
        if (!empty($url) && file_exists("../app/controllers/" . $url[0] . "Controller.php")) {
            $this->controller = $url[0] . "Controller";
            unset($url[0]);
        }

        // pastikan require berada DI SINI
        require_once "../app/controllers/" . $this->controller . ".php";
        $this->controller = new $this->controller;

        // method
        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        // params
        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseURL() {
        if (isset($_GET["url"])) {
            $url = rtrim($_GET["url"], "/");
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode("/", $url);
        }
        return [];
    }
}
