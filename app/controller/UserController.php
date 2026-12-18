<?php
namespace app\controller;

use app\models\UserModel;

class UserController extends ControllerView {
    public function index() {
        $user = new UserModel();
        $usuarios = $user->getAllUser();
        return $this->view('UserViews/usuarios', ['usuarios' => $usuarios]);
    }
}