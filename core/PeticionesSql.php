<?php
namespace core;

interface PeticionesSql {
    public function consul($sql, $parameters = []);
    public function execute($sql, $parameters = []);
    public function fetchOne($sql, $parameters = []);
}