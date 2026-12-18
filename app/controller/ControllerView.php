<?php
namespace app\controller;

class ControllerView {
    public function view($vista, $datos = []) {
        $ruta = "../app/views/$vista.php";

        if(file_exists($ruta)){
            extract($datos);
            ob_start();
            include $ruta;
            return ob_get_clean();
        }

        return "Vista no encontrada: $ruta";
    }
}