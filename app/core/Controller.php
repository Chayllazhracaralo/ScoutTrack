<?php

class Controller
{
    public function view($view, $data = [])
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require_once "../app/models/PublicModel.php";
        $publicModel = new PublicModel();

        $data['web']  = $publicModel->getWebInfo();
        $role = $_SESSION['user']['Role'] ?? 'all';
        $data['menu'] = $publicModel->getMenu($role);

        extract($data);

        $viewFile = "../app/views/" . $view . ".php";
        require __DIR__ . "/../views/layout/main.php";
    }

    public function model($model)
    {
        require_once "../app/models/" . $model . ".php";
        return new $model;
    }
}