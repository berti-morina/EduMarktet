<?php

require_once __DIR__ . "/../config/database.php";
class Database
{
    private static $connection = null;

    private function __construct(){}

    public static function connect()
    {
        if (self::$connection === null) {

            try {

                self::$connection = new PDO(
                    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                    DB_USER,
                    DB_PASSWORD
                );

                self::$connection->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

            } catch (PDOException $e) {

                die("Database connection failed: " . $e->getMessage());

            }
        }

        return self::$connection;
    }
}