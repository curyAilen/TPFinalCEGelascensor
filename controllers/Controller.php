<?php

class Controller {
    public function view($view, $data = []) {
        if (file_exists('views/' . $view . '.php')) {

            extract($data);
            include 'views/' . $view . '.php';
        } else {
            die("La vista $view no existe.");
        }
    }

    public function redirect($url) {
        header('Location: ' . URL_BASE . $url);
        exit();
    }
}
?>
