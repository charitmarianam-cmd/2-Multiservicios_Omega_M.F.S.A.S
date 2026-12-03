<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - Multiservicios Omega</title>
</head>
<body>
    <h2>Crear Usuario</h2>

    <form action="/usuario" method="POST">
        <label for="id_persona">ID Persona:</label>
        <input type="number" id="id_persona" name="id_persona" min="1" required>
        <br><br>

        <label for="nombre_usuario">Nombre de usuario:</label>
        <input type="text" id="nombre_usuario" name="nombre_usuario" required>
        <br><br>

        <label for="clave">Clave:</label>
        <input type="password" id="clave" name="clave" required>
        <br><br>

        <button type="submit">Guardar usuario</button>
    </form>
</body>
</html>