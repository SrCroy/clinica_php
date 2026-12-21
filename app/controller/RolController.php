<?php
namespace app\controller;

use app\models\RolModels;
use core\Request;

class RolController extends ControllerView{
    public function index() {
        $rol = new RolModels();
        return $this->view(
            'RolViews/index',
            [
                'rol' => $rol->getAllRol()
            ]
        );
    }

    public function addRol(){
        return $this->view('RolViews/add');
    }

    public function create() {
        $request = new Request();
        $rol = new RolModels();
        
        if ($rol->addRol([$request->input('nombre')])) {
            Header('Location: '.URL_BASE.'/panel/roles');
            exit;
        } else {
            echo "No se pudo agregar el rol";
        }
    }

    public function editRol($id) {
        $rol = new RolModels();
        return $this->view(
            'RolViews/edit',
            [
                'rol' => $rol->getRolId($id)
            ]
        );
    }

    public function edit($id) {
        $rol = new RolModels();
        $request = new Request();
        $parameters = [
            'id' => $id,
            'nombre' => $request->input('nombre')
        ];

        if ($rol->editRol($parameters)) {
            header('Location: '.URL_BASE.'/panel/roles');
        }else{
            echo 'No se pudo editar';
        }
        
    }

    public function delete($id) {
        $rol = new RolModels();

        if ($rol->delete($id)) {
            header('Location: '.URL_BASE.'/panel/roles');
        }else {
            echo 'No se pudo eliminar';
        }
    }
}