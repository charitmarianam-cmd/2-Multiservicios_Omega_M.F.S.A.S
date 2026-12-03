
<?php

require_once __DIR__ . "/../models/categoria.php";

class CategoriaController
{
    public function listar()
    {
        try {
            $categoria = new Categoria();
            $categorias = $categoria->getAll();

            require_once __DIR__ . "/../views/categoria/index.php";

        } catch (Exception $e) {
            echo "Error en el controlador de categorías: " . $e->getMessage();
        }
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/categoria/crear.php";
    }

    public function guardar()
    {
        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $estado = $_POST['estado'] ?? '';

        $categoria = new Categoria();

        $resultado = $categoria->guardar(
            $nombre,
            $descripcion,
            $estado
        );

        if ($resultado) {
            echo "Categoría guardada correctamente.";
            $this->listar();

        } else {
            echo "Error al guardar la categoría.";
        }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $mCategoria = new Categoria();
        $categoria = $mCategoria->getById($id);

        if (!$categoria) {
            echo "Categoría no encontrada";
            return;
        }

        require_once __DIR__ . "/../views/categoria/editar.php";
    }

    public function actualizar()
    {
        $id = $_POST['id'] ?? '';
        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $estado = $_POST['estado'] ?? '';

        $categoria = new Categoria();

        $resultado = $categoria->actualizar(
            $id,
            $nombre,
            $descripcion,
            $estado
        );

        if ($resultado) {
            echo "Categoría actualizada correctamente.";
            $this->listar();

        } else {
            echo "Error al actualizar la categoría.";
        }
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            echo "ID de categoria no válido.";
            return;
        }

        $categoria = new Categoria();
        $resultado = $categoria->eliminar($id);

        if ($resultado) {
            header("Location: /categoria");
            exit;
        } else {
            echo "Error al eliminar la categoria.";
        }
    }

    public function listarJson()
    {
        header("Content-Type: application/json; charset=utf-8");

        $categoriaModel = new Categoria();

        try {
            $categorias = $categoriaModel->getAll();

            echo json_encode($categorias, JSON_UNESCAPED_UNICODE);

        } catch (PDOException $e) {
            http_response_code(500);

            echo json_encode(
                ['error' => 'Error al obtener las categorías'],
                JSON_UNESCAPED_UNICODE
            );
        }
    }

    public function guardarJson()
    {

        $json = file_get_contents("php://input");

        $datos = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($datos)) {
            http_response_code(400);
            echo "Error: el JSON enviado no es válido.";
            return;
        }

        $nombre = trim($datos['nombre'] ?? '');
        $descripcion = trim($datos['descripcion'] ?? '');
        $estado = $datos['estado'] ?? '';

        if (
            $nombre === '' ||
            $descripcion === '' ||
            $estado === ''
        ) {
            http_response_code(400);
            echo "Error: los datos enviados están incompletos.";
            return;
        }

        $categoria = new Categoria();

        $resultado = $categoria->guardar(
            $nombre,
            $descripcion,
            $estado
        );

        if ($resultado) {
            header("Location: /categoria", true, 303);
            exit;
        } else {
            http_response_code(500);
            echo "Error al guardar la categoría.";
        }
    }
}

?>
