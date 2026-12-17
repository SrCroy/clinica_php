<?php
namespace app\controller;

use app\models\UserModel;
use core\Request;
class HomeController extends ControllerView{
    public function index(){
        return $this->view('HomeViews/index');
    }
    public function login() {
        $request =  new Request();
        $user =  new UserModel();

        if ($user->loginUser($request->input('correo'), $request->input('password'))) {
            return 'Login exitoso';
        } else {
            return 'Login fallido';
        }
    }

    public function users() {
        $user = new UserModel();
        return $user->getAllUser();
    }
}