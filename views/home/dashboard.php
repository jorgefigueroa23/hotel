<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - Hotel Luna</title>
    <link rel="stylesheet" href="/hotel/public/css/estilos.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
            display: flex;
            height: 100vh;
        }

        /* ======= SIDEBAR ======= */
        .sidebar {
            width: 250px;
            background-color: #002244;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 0;
        }

        .sidebar h2 {
            text-align: center;
            font-size: 1.4em;
            margin-bottom: 30px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin: 10px 0;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 25px;
            transition: background 0.3s;
        }

        .sidebar ul li a:hover {
            background-color: #003366;
        }

        .logout {
            text-align: center;
            margin-top: auto;
            padding: 15px;
        }

        .logout a {
            color: #ffcc00;
            text-decoration: none;
            font-weight: bold;
        }

        /* ======= CONTENIDO ======= */
        .main-content {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        .main-content h1 {
            color: #002244;
        }

        .stats {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            min-width: 200px;
            text-align: center;
            flex: 1;
        }

        .card h3 {
            color: #003366;
        }

        .card span {
            font-size: 2em;
            color: #ffcc00;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div>
            <h2>🏨 Hotel Luna</h2>
            <ul>
                <li><a href="/hotel/dashboard">🏠 Inicio</a></li>
                <li><a href="/hotel/usuarios">👤 Usuarios</a></li>
                <li><a href="/hotel/clientes">🧳 Clientes</a></li>
                <li><a href="/hotel/habitaciones">🛏️ Habitaciones</a></li>
                <li><a href="/hotel/reservas">📅 Reservas</a></li>
                <li><a href="/hotel/reportes">📊 Reportes</a></li>
                <li><a href="/hotel/configuracion">⚙️ Configuración</a></li>
            </ul>
        </div>

        <div class="logout">
            <a href="/hotel/usuario/logout">Cerrar sesión</a>
        </div>
    </aside>

    <!-- Contenido principal -->
    <main class="main-content">
        <h1>Bienvenido, <?= $_SESSION['usuario'] ?> 👋</h1>
        <p>Resumen general del hotel:</p>

        <div class="stats">
            <div class="card">
                <h3>Total de Usuarios</h3>
                <span><?= $usuarios ?></span>
            </div>
            <div class="card">
                <h3>Habitaciones Totales</h3>
                <span><?= $habitaciones ?></span>
            </div>
            <div class="card">
                <h3>Disponibles</h3>
                <span><?= $disponibles ?></span>
            </div>
            <div class="card">
                <h3>Ocupadas</h3>
                <span><?= $ocupadas ?></span>
            </div>
        </div>
    </main>

</body>
</html>