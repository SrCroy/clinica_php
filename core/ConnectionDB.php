<?php
namespace core;
use PDO;
class ConnectionDB implements PeticionesSql {
    private static ?PDO $pdo = null;
    private static $host = 'db';
    private static $port = 5432;
    private static $dbname = 'clinica';
    private static $user = 'admin';
    private static $pass = '1234';

    public function connection() {
        if (self::$pdo === null) {
            $dns = sprintf('pgsql:host=%s;port=%d;dbname=%s', self::$host, self::$port, self::$dbname);
            $option = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];

            self::$pdo = new PDO($dns,self::$user, self::$pass, $option);
        }
        return self::$pdo;
    }

    #[Override]
    public function consul($sql, $parameters = []) {
        $stmt = $this->connection()->prepare($sql);
        $stmt->execute($parameters);
        return $stmt->fetchAll();
    }

    #[Override]
    public function execute($sql, $parameters = []) {
        $stmt = $this->connection()->prepare($sql);
        return $stmt->execute($parameters);
    }

    #[Override]
    public function fetchOne($sql, $parameters = []) {
        $stmt = $this->connection()->prepare($sql);
        $stmt->execute($parameters);
        return $stmt->fetch();
    }
}