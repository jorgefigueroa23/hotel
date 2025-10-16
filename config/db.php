<?php
class Database {
    public static function connect() {
        $host = "localhost";
        $user = "root";
        $pass = "";
        $dbname = "hotel";

        $conn = new mysqli($host, $user, $pass, $dbname);
        if ($conn->connect_error) {
            die("Error de conexión: " . $conn->connect_error);
        }
        return $conn;
    }
}