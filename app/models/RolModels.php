<?php

namespace app\models;

use core\ConnectionDB;
class RolModels extends ConnectionDB {
    public function getAllRol() {
        return $this->consul("SELECT * FROM rol");
    }
}