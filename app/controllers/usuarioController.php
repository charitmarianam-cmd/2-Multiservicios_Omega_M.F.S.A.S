<?php

require_once __DIR__ . "/../models/usuario.php";

class UsuarioController
{
    public function crear()
    {
        require_once __DIR__ . "/../views/usuario/crear.php";
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_persona = $_POST['id_persona'] ?? '';
            $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
            $clave = $_POST['clave'] ?? '';

            if ($id_persona === '' || $nombre_usuario === '' || $clave === '') {
                echo "Completa todos los campos.";
                return;
            }

            $usuario = new Usuario();
            $resultado = $usuario->crear($id_persona, $nombre_usuario, $clave);

            if ($resultado) {
                echo "Usuario registrado correctamente.";
            } else {
                echo "Error al registrar el usuario.";
            }
        }
    }
}