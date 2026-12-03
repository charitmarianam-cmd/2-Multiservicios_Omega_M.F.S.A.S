<?php

require_once dirname(__DIR__) . "/../config/database.php";

class Usuario
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function crear($id_persona, $nombre_usuario, $clave)
    {
        $hash = password_hash($clave, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (id_persona, nombre_usuario, password_hash)
                VALUES (:id_persona, :nombre_usuario, :password_hash)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":id_persona"     => $id_persona,
            ":nombre_usuario" => $nombre_usuario,
            ":password_hash"  => $hash,
        ]);
    }
}