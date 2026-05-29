<?php
require_once 'model/sucursal.php';

class SucursalController
{
    private $model;

    public function __construct()
    {
        $this->model = new Sucursal();
    }

    public function Index()
    {
        $sucursales = $this->model->Listar();
        
        require_once 'view/header.php';
        require_once 'view/frmsucursal.php';
        require_once 'view/footer.php';
    }

    public function InsEditar()
    {
        $sucursal = new Sucursal();
        $accion = $_REQUEST['ac'] ?? '';

        $sucursal->nombre_sucursal = $_POST['nombre_sucursal'] ?? '';
        $sucursal->ciudad = $_POST['ciudad'] ?? null;
        $sucursal->direccion = $_POST['direccion'] ?? null;
        $sucursal->telefonos = $_POST['telefonos'] ?? null;
        
        if ($accion === 'nuevo') {
            $this->model->Insertar($sucursal);
        } elseif ($accion === 'editar') {
            $sucursal->id_sucursal = $_POST['id_sucursal'] ?? 0;
            $this->model->Editar($sucursal);
        }

        header('Location: index.php?c=sucursal&a=Index');
        exit;
    }

    public function Eliminar()
    {
        $id = $_REQUEST['id'] ?? 0;
        if ($id > 0) {
            $this->model->Eliminar($id);
        }
        header('Location: index.php?c=sucursal&a=Index');
        exit;
    }
}
