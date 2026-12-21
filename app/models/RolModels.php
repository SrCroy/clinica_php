<?php

namespace app\models;

use core\ConnectionDB;
class RolModels extends ConnectionDB {
    public function getAllRol() {
        return $this->consul("SELECT * FROM rol");
    }

    public function getRolId($id) {
        return $this->consul(
            'SELECT * FROM rol WHERE id =:id',
            [
                'id' => $id
            ]
        );
    }

    public function addRol($parameter) {
        return $this->execute(
            'INSERT INTO rol (nombre) VALUES (:nombre)',
            $parameter
        );
    }

    public function editRol($parameter) {
        return $this->execute(
            'UPDATE rol SET nombre =:nombre WHERE id =:id',
            $parameter
        );
    }

    public function delete($id) {
        return $this->execute(
            'DELETE FROM rol WHERE id =:id',
            [
                'id'=>$id
            ]
        );
    }
}