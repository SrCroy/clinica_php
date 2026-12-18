<?php

namespace app\models;

use core\ConnectionDB;

class UserModel extends ConnectionDB {
    public function getAllUser() {
        return $this->consul("
            SELECT
                usuarios.id,
                usuarios.nombre,
                usuarios.apellido,
                usuarios.edad,
                usuarios.direccion,
                usuarios.correo,
                usuarios.telefono,
                rol.nombre AS rol
            FROM usuarios
            LEFT JOIN rol
                ON usuarios.id_rol = rol.id
        ");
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