<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liceo Cristiano de Guayaquil</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 20px;
        }

        header {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 20px;
        }

        nav {
            text-align: center;
            margin: 20px 0;
        }

        nav a {
            text-decoration: none;
            background-color: #003366;
            color: white;
            padding: 10px 15px;
            margin: 5px;
            border-radius: 5px;
        }

        .contenedor {
            background-color: white;
            padding: 20px;
            margin: 20px auto;
            max-width: 800px;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
        }

        button {
            background-color: #003366;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
        }

        h2 {
            color: #003366;
        }
    </style>
</head>
<body>

<header>
    <h1>Liceo Cristiano de Guayaquil</h1>
    <p>Sitio web demostrativo usando PHP, GET y POST</p>
</header>

<nav>
    <a href="?seccion=Inicio">Inicio</a>
    <a href="?seccion=Unidades">Unidades</a>
    <a href="?seccion=Contacto">Contacto</a>
</nav>

<div class="contenedor">
    <h2>Método GET</h2>

    <?php
    if(isset($_GET['seccion'])){
        $seccion = $_GET['seccion'];

        echo "<p><strong>Sección seleccionada:</strong> $seccion</p>";
    } else {
        echo "<p>Seleccione una sección del menú.</p>";
    }
    ?>
</div>

<div class="contenedor">
    <h2>Formulario de Contacto (POST)</h2>

    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Correo Electrónico:</label>
        <input type="email" name="correo" required>

        <button type="submit">Enviar</button>
    </form>

    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $nombre = $_POST["nombre"];
        $correo = $_POST["correo"];

        echo "<hr>";
        echo "<h3>Datos recibidos:</h3>";
        echo "<p><strong>Nombre:</strong> $nombre</p>";
        echo "<p><strong>Correo:</strong> $correo</p>";
    }
    ?>
</div>

</body>
</html>