<?php
require_once 'model/tipo_servicio.php';

class TipoServicioController
{
    private $model;

    public function __construct()
    {
        $this->model = new TipoServicio();
    }

    public function Index()
    {
        $tipoServicios = $this->model->Listar();
        
        require_once 'view/header.php';
        require_once 'view/frmtipo_servicio.php';
        require_once 'view/footer.php';
    }

    public function InsEditar()
    {
        $tipo = new TipoServicio();
        $accion = $_REQUEST['ac'] ?? '';

        $tipo->nombre_servicio = $_POST['nombre_servicio'] ?? '';
        $tipo->descripcion = $_POST['descripcion'] ?? null;
        $tipo->id_usuario_reg = 1;
        
        if ($accion === 'nuevo') {
            $this->model->Insertar($tipo);
        } elseif ($accion === 'editar') {
            $tipo->id_tipo_servicio = $_POST['id_tipo_servicio'] ?? 0;
            $this->model->Editar($tipo);
        }

        header('Location: index.php?c=tipo_servicio&a=Index');
        exit;
    }

    public function Eliminar()
    {
        $id = $_REQUEST['id'] ?? 0;
        if ($id > 0) {
            $this->model->Eliminar($id);
        }
        header('Location: index.php?c=tipo_servicio&a=Index');
        exit;
    }
}
