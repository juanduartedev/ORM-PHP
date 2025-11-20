<?php
class Database
{
    private $conn;

    public function connect()
    {
        $dbconfig = require __DIR__ . '/../Config/config.php'; 

        $conn = $dbconfig['db'];

        $dsn = "mysql:host={$conn['hostname']};dbname={$conn['dbname']};charset=utf8";

        try 
        {
            $this->conn = new PDO($dsn, $conn['username'], $conn['password']);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch (PDOException $exception) 
        {
            echo "Hubo un error en la conexión: " . $exception->getMessage();
            return false;
        }
    }
}