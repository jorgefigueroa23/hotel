<?php

require_once 'config/db.php';

class Usuario
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::connect();
    }

    // LOGIN
    public function login($username)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE username = ? AND estado = 'activo' LIMIT 1");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                return $result->fetch_assoc();
            }
        } catch (Exception $e) {
            error_log("Error en login: " . $e->getMessage());
        }

        return false;
    }

    // REGISTRO
    public function registrar($nombre, $username, $email, $password, $rol = 'recepcionista')
    {
        try {
            // Verificar si el username o email ya existen
            $check = $this->conn->prepare("SELECT * FROM usuarios WHERE username = ? OR email = ?");
            $check->bind_param("ss", $username, $email);
            $check->execute();
            $result = $check->get_result();

            if ($result->num_rows > 0) {
                return false; // Usuario o correo ya existen
            }

            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            $insert = $this->conn->prepare("INSERT INTO usuarios (nombre, username, email, password, rol) VALUES (?, ?, ?, ?, ?)");
            $insert->bind_param("sssss", $nombre, $username, $email, $hashedPassword, $rol);

            return $insert->execute();
        } catch (Exception $e) {
            error_log("Error en registro: " . $e->getMessage());
            return false;
        }
    }

    // CERRAR CONEXIÓN
    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}