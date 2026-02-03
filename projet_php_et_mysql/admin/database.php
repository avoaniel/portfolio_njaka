<?php

class Database
{
    private static $dbHost = "localhost";
    private static $dbName = "Database_name";
    private static $dbUser = "User_name";
    private static $dbUser_Password = "";
    private static $connection = null;
    
    public static function connect()
    {
        try
        {
            self::$connection = new PDO(
            "mysql:host=" . self::$dbHost . "; dbname=" . self::$dbName,
            self::$dbUser, 
            self::$dbUser_Password);
        }
        catch(PDOExeption $e)
        {
            die($e->getMessage());
        }
        return self::$connection;
    }
    
    public static function disconnect()
    {
        self::$connection = null;
    }
      
}

?>