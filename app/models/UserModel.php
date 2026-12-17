<?php

namespace app\models;

use core\ConnectionDB;

class UserModel extends ConnectionDB {
    public function getAllUser() {
        return $this->consul("SELECT * FROM usuarios");
    }

    public function loginUser($correo, $password) {
        return $this->fetchOne(
            "SELECT * FROM usuarios WHERE correo =:correo AND password =:password",
            [
                'correo' => $correo,
                'password' => $password 
            ]
        );
    }
}