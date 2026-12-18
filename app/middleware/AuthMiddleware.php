<?php
namespace app\middleware;

use core\Session;

class AuthMiddleware {
    public function handle() {
        if (!Session::has('id')) {
            header('Location: /proyectos/clinica_php/public');
            exit;
        }
    }
}