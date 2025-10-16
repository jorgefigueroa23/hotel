<?php
/* 
    SE EJECUTA DESDE LA TERMINAL:
    php seed.php
*/

require_once 'config/db.php';

$conn = Database::connect();

// INSERTAR USUARIO ADMIN BASE

$adminEmail = 'admin@hotel.com';
$check = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
$check->bind_param("s", $adminEmail);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    $nombre = 'Administrador General';
    $username = 'admin';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $rol = 'administrador';
    $estado = 'activo';

    $insert = $conn->prepare("
        INSERT INTO usuarios (nombre, username, email, password, rol, estado)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $insert->bind_param("ssssss", $nombre, $username, $adminEmail, $password, $rol, $estado);
    $insert->execute();

    echo "Usuario administrador creado: admin@hotel.com / admin123\n";
} else {
    echo "Usuario administrador ya existe.\n";
}

// INSERTAR HABITACIONES BASE

$habitaciones = [
    ['101', 'simple', 120.00, 'disponible', 'Habitación simple con vista al jardín'],
    ['102', 'doble', 180.00, 'disponible', 'Habitación doble con baño privado'],
    ['201', 'suite', 350.00, 'disponible', 'Suite de lujo con jacuzzi y balcón privado']
];

foreach ($habitaciones as $h) {
    $stmt = $conn->prepare("
        INSERT IGNORE INTO habitaciones (numero_habitacion, tipo, precio, estado, descripcion)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssdss", $h[0], $h[1], $h[2], $h[3], $h[4]);
    $stmt->execute();
}

echo "Habitaciones base creadas correctamente.\n";

// CERRAR CONEXIÓN
$conn->close();

echo "Seeder ejecutado con éxito.\n";

/*
    SE EJECUTA DESDE LA TERMINAL:
    php seed.php
*/