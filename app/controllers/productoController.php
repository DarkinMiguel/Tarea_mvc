<?php
require_once __DIR__ . "/../models/Producto.php";

class ProductoController
{
    private Producto $model;

    public function __construct()
    {
        $this->model = new Producto();
    }

    private function validate(array $input): array
    {
        $errors = [];

        $nombre = trim($input["nombre"] ?? "");
        $precio = trim($input["precio"] ?? "");
        $stock  = trim($input["stock"] ?? "");

        if ($nombre === "" || mb_strlen($nombre) < 3) {
            $errors["nombre"] = "El nombre es obligatorio (mínimo 3 caracteres).";
        }

        if ($precio === "" || !is_numeric($precio) || (float)$precio <= 0) {
            $errors["precio"] = "El precio es obligatorio y debe ser mayor que 0.";
        }

        if ($stock === "" || filter_var($stock, FILTER_VALIDATE_INT) === false || (int)$stock < 0) {
            $errors["stock"] = "El stock debe ser un entero no negativo.";
        }

        return $errors;
    }

    public function index(): void
    {
        $productos = $this->model->all();
        require __DIR__ . "/../views/productos/index.php";
    }

    public function create(): void
    {
        $errors = [];
        $old = ["nombre" => "", "descripcion" => "", "precio" => "", "stock" => ""];
        require __DIR__ . "/../views/productos/create.php";
    }

    public function store(): void
    {
        $data = [
            "nombre" => $_POST["nombre"] ?? "",
            "descripcion" => $_POST["descripcion"] ?? "",
            "precio" => $_POST["precio"] ?? "",
            "stock" => $_POST["stock"] ?? "",
        ];

        $errors = $this->validate($data);
        if (!empty($errors)) {
            $old = $data;
            require __DIR__ . "/../views/productos/create.php";
            return;
        }

        $this->model->create([
            "nombre" => trim($data["nombre"]),
            "descripcion" => trim($data["descripcion"]),
            "precio" => (float)$data["precio"],
            "stock" => (int)$data["stock"],
        ]);

        header("Location: index.php?controller=producto&action=index");
        exit;
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $producto = $this->model->find($id);

        if (!$producto) {
            http_response_code(404);
            echo "Producto no encontrado.";
            return;
        }

        $errors = [];
        $old = $producto;
        require __DIR__ . "/../views/productos/edit.php";
    }

    public function update(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $producto = $this->model->find($id);

        if (!$producto) {
            http_response_code(404);
            echo "Producto no encontrado.";
            return;
        }

        $data = [
            "nombre" => $_POST["nombre"] ?? "",
            "descripcion" => $_POST["descripcion"] ?? "",
            "precio" => $_POST["precio"] ?? "",
            "stock" => $_POST["stock"] ?? "",
        ];

        $errors = $this->validate($data);
        if (!empty($errors)) {
            $old = array_merge($producto, $data);
            require __DIR__ . "/../views/productos/edit.php";
            return;
        }

        $this->model->update($id, [
            "nombre" => trim($data["nombre"]),
            "descripcion" => trim($data["descripcion"]),
            "precio" => (float)$data["precio"],
            "stock" => (int)$data["stock"],
        ]);

        header("Location: index.php?controller=producto&action=index");
        exit;
    }

    // Requisito: eliminación con confirmación en la misma ruta:
    // GET  -> muestra confirmación
    // POST -> elimina
    public function delete(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $producto = $this->model->find($id);

        if (!$producto) {
            http_response_code(404);
            echo "Producto no encontrado.";
            return;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->model->delete($id);
            header("Location: index.php?controller=producto&action=index");
            exit;
        }

        require __DIR__ . "/../views/productos/delete.php";
    }
}
