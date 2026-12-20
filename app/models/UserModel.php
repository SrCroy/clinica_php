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

    public function getUserId($id) {
        return $this->fetchOne(
            'SELECT id, nombre, apellido, edad, correo, telefono, direccion, id_rol FROM usuarios WHERE id = :id',
            ['id' => $id]
        );
    }

    public function loginUser($correo) {
        return $this->fetchOne(
            "SELECT * FROM usuarios WHERE correo = :correo",
            ['correo' => $correo]
        );
    }

    public function editUser($parameters) {
        return $this->execute(
            "UPDATE usuarios
                SET nombre=:nombre, apellido=:apellido, edad=:edad, direccion=:direccion, telefono=:telefono, password=:password, id_rol=:id_rol
                WHERE id=:id;",
            $parameters
        );
    }

    public function add($parameters) {
        return $this->execute(
            "INSERT INTO usuarios(nombre, apellido, edad, direccion, correo, telefono, password, id_rol)
            VALUES (:nombre, :apellido, :edad, :direccion, :correo, :telefono, :password, :id_rol)",
            $parameters
        );
    }

    public function delete($id) {
        return $this->execute(
            'DELETE FROM usuarios WHERE id=:id;',
            [
                'id' => $id
            ]
        );
    }
}