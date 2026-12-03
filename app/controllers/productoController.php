
<?php

require_once __DIR__ . "/../models/producto.php";

class ProductoController
{
    public function listar()
    {
        try {
            $producto = new Producto();
            $productos = $producto->getAll();

            require_once __DIR__ . "/../views/productos/index.php";

        } catch (Exception $e) {
            echo "Error en el controlador de productos: " . $e->getMessage();
        }
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/productos/crear.php";
    }

    public function guardar()
    {
        $nombre = $_POST['nombre'] ?? '';
        $precio = $_POST['precio'] ?? '';
        $cantidad = $_POST['cantidad'] ?? '';
        $categoria = $_POST['categoria'] ?? '';

        if (
            $nombre === '' ||
            $precio === '' ||
            $cantidad === '' ||
            $categoria === ''
        ) {
            echo "Error: debes completar todos los campos.";
            return;
        }

        $producto = new Producto();

        $resultado = $producto->guardar(
            $nombre,
            $precio,
            $cantidad,
            $categoria
        );

        if ($resultado) {
            header("Location: /producto");
            exit;
        } else {
            echo "Error al guardar el producto.";
        }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            echo "ID de producto no válido.";
            return;
        }

        $mProducto = new Producto();
        $producto = $mProducto->getById($id);

        if (!$producto) {
            echo "Producto no encontrado.";
            return;
        }

        require_once __DIR__ . "/../views/productos/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $nombre = $_POST['nombre'] ?? '';
        $precio = $_POST['precio'] ?? '';
        $cantidad = $_POST['cantidad'] ?? '';
        $categoria = $_POST['categoria'] ?? '';

        if (
            !$id ||
            $nombre === '' ||
            $precio === '' ||
            $cantidad === '' ||
            $categoria === ''
        ) {
            echo "Error: debes completar todos los campos.";
            return;
        }

        $producto = new Producto();

        $resultado = $producto->actualizar(
            $id,
            $nombre,
            $precio,
            $cantidad,
            $categoria
        );

        if ($resultado) {
            header("Location: /producto");
            exit;
        } else {
            echo "Error al actualizar el producto.";
        }
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            echo "ID de producto no válido.";
            return;
        }

        $producto = new Producto();
        $resultado = $producto->eliminar($id);

        if ($resultado) {
            header("Location: /producto");
            exit;
        } else {
            echo "Error al eliminar el producto.";
        }
    }

    public function listarJson()
    {
        header("Content-Type: application/json; charset=utf-8");

        $productoModel = new Producto();

        try {
            $productos = $productoModel->getAll();

            echo json_encode($productos, JSON_UNESCAPED_UNICODE);

        } catch (PDOException $e) {
            http_response_code(500);

            echo json_encode(
                ['error' => 'Error al obtener los productos'],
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
        $precio = $datos['precio'] ?? '';
        $cantidad = $datos['cantidad'] ?? '';
        $categoria = trim($datos['categoria'] ?? '');

        if (
            $nombre === '' ||
            $precio === '' ||
            $cantidad === '' ||
            $categoria === '' ||
            !is_numeric($precio) ||
            !filter_var($cantidad, FILTER_VALIDATE_INT) ||
            (int)$cantidad < 0
        ) {
            http_response_code(400);
            echo "Error: los datos enviados están incompletos o no son válidos.";
            return;
        }

        $producto = new Producto();

        $resultado = $producto->guardar(
            $nombre,
            $precio,
            $cantidad,
            $categoria
        );

        if ($resultado) {
            header("Location: /productos", true, 303);
            exit;
        } else {
            http_response_code(500);
            echo "Error al guardar el producto.";
        }
    }
}
?>
