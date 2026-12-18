<?php
namespace app\controller;

use app\models\UserModel;
use core\Request;
use core\Session;
class HomeController extends ControllerView{
    public function index(){
        return $this->view('HomeViews/index');
    }
    public function login() {
        $request =  new Request();
        $user =  new UserModel();
        $correo = $request->input('correo');
        $password = $request->input('password');
        $usuario = $user->loginUser($correo, $password);

        if ($usuario) {
            Session::regenerate();
            Session::set('id', $usuario['id']);
            header('Location: /proyectos/clinica_php/public/panel');
            exit;
        } else {
            var_dump($correo, $password);
            return 'Login fallido';
        }
    }

    public function users() {
        $user = new UserModel();
        return $user->getAllUser();
    }

    public function panel() {
        return $this->view('HomeViews/panel');
    }

    public function logout() {
        Session::destroy();
        header('Location: /proyectos/clinica_php/public/');
        exit;
    }
}