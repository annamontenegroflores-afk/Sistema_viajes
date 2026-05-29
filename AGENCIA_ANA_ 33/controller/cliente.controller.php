<?php
require_once 'model/cliente.php';

class ClienteController
{
    private $model;

    public function __construct()
    {
        $this->model = new Cliente();
    }

    public function Index()
    {
        $clientes = $this->model->Listar();
        
        require_once 'view/header.php';
        require_once 'view/frmcliente.php';
        require_once 'view/footer.php';
    }

    public function InsEditar()
    {
        $cliente = new Cliente();
        $accion = $_REQUEST['ac'] ?? '';

        $cliente->razon_social_nombre = $_POST['razon_social_nombre'] ?? '';
        $cliente->nit_ci = $_POST['nit_ci'] ?? null;
        $cliente->telefono = $_POST['telefono'] ?? null;
        $cliente->direccion = $_POST['direccion'] ?? null;
        $cliente->atencio_a_contacto = $_POST['atencio_a_contacto'] ?? null;
        $cliente->email = $_POST['email'] ?? null;
        $cliente->tipo_cliente = $_POST['tipo_cliente'] ?? null;
        $cliente->id_usuario_reg = 1;
        
        if ($accion === 'nuevo') {
            $this->model->Insertar($cliente);
        } elseif ($accion === 'editar') {
            $cliente->id_cliente = $_POST['id_cliente'] ?? 0;
            $this->model->Editar($cliente);
        }

        header('Location: index.php?c=cliente&a=Index');
        exit;
    }

    public function Eliminar()
    {
        $id = $_REQUEST['id'] ?? 0;
        if ($id > 0) {
            $this->model->Eliminar($id);
        }
        header('Location: index.php?c=cliente&a=Index');
        exit;
    }
}
