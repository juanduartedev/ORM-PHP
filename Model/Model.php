<?php
class Model
{
    protected static $conn;
    protected static $table;

    public static function set_table()
    {
        $table = static::$table;
        return $table;
    }

    public static function set_connect($pdo)
    {
        self::$conn = $pdo;
    }
  
    public static function show()
    {
        try
        {
            $table = self::set_table();
            $query = "SELECT * FROM {$table}";
            $stmt = self::$conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $exception)
        {
            echo "Hubo un error almostrar los usuarios " . $exception->getMessage();
            return false; 
        }
    }

    public static function find($id)
    {
        try
        {
            $table = self::set_table();
            $query = "SELECT * FROM {$table} WHERE id = :id LIMIT 1";
            $stmt = self::$conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);   
        }catch(PDOException $exception)
        {
            echo "Hubo un error al encontrar el usuario " . $exception->getMessage();
            return false;
        }
    }

    public static function delete($id)
    {
        try
        {
            $table = self::set_table();
            $query = "DELETE FROM {$table} WHERE id = :id LIMIT 1";
            $stmt = self::$conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        }
        catch(PDOException $exception)
        {
            echo "Hubo un error al eliminar el usuario " . $exception->getMessage();
            return false;
        }
    }

    public static function get_total()
    {
        try
        {
            $table = self::set_table();
            $query = "SELECT COUNT(*) AS get_total FROM users";
            $stmt = self::$conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['get_total'];
        }
        catch(PDOException $exception)
        {
            echo "Hubo un error al obtener el total de usuarios " . $exception->getMessage();
            return false;
        }
    }
}
