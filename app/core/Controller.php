<?php
/**
 * Base Controller MVC
 * File: app/core/Controller.php
 */

class Controller
{
    public function view($view, $data = [])
    {
        extract($data);
        $file = '../app/views/' . $view . '.php';
        if (file_exists($file)) {
            require_once $file;
        } else {
            die("View file <b>$view</b> tidak ditemukan di $file!");
        }
    }

    public function model($model)
    {
        $file = '../app/models/' . $model . '.php';
        if (file_exists($file)) {
            require_once $file;
            return new $model();
        } else {
            die("Model file <b>$model</b> tidak ditemukan di $file!");
        }
    }
}

