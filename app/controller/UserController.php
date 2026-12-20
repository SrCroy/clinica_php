<?php
namespace app\controller;

use app\models\RolModels;
use app\models\UserModel;
use core\Request;
use core\Session;

class UserController extends ControllerView {
    public function index() {
        $user = new UserModel();
        $usuarios = $user->getAllUser();
        return $this->view('UserViews/usuarios', ['usuarios' => $usuarios]);
    }

    public function editUser($id) {
        $user = new UserModel();
        $rol = new RolModels();

        return $this->view(
            'UserViews/edit', 
            [
                'usuario' => $user->getUserId($id), 
                'rol' => $rol->getAllRol(),
            ]
        );
    }


    public function addUser() {
        $roles = new RolModels();
        return $this->view(
            'UserViews/add',
            [
                'rol' => $roles->getAllRol(),
            ]
        );
    }

    public function createUser() {
        $user = new UserModel();
        $request = new Request();
        $usuario = [
            'nombre' => $request->input('nombre'),
            'apellido' => $request->input('apellido'),
            'edad' => $request->input('edad'),
            'direccion' => $request->input('direccion'),
            'correo' => $request->input('correo'),
            'telefono' => $request->input('telefono'),
            'password' => password_hash($request->input('password'), PASSWORD_DEFAULT),
            'id_rol' => $request->input('id_rol')
        ];
        if ($user->add($usuario)) {
            header('Location: '. URL_BASE . '/panel/usuarios');
        } else {
            echo 'El usuario no se pud agregar';
        }
    }

    public function edit($id) {
        $request = new Request();
        $usuarioEdit = [
            'id' => $id,
            'nombre' => $request->input('nombre'),
            'apellido' => $request->input('apellido'),
            'edad' => $request->input('edad'),
            'direccion' => $request->input('direccion'),
            'telefono' => $request->input('telefono'),
            'password' => password_hash($request->input('password'), PASSWORD_DEFAULT),
            'id_rol' => $request->input('id_rol')
        ];

        $user = new UserModel();

        if ($user->editUser($usuarioEdit)) {
            header('Location: '.URL_BASE.'/panel/usuarios');
        } else {
            echo "El usuario no puede ser modificado";
        }
    }

    public function deleteUser() {
        $user    = new UserModel();
        $request = new Request();

        $idEliminar = (int) $request->input('id');

        if ($idEliminar === (int) Session::get('id')) {
            echo "No te puedes eliminar a ti mismo";
            return;
        }

        $user->delete($idEliminar);

        header('Location: ' . URL_BASE . '/panel/usuarios');
        exit;
    }
}