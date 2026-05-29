<?php
require_once 'model/guia.php';
require_once 'model/cliente.php';
require_once 'model/sucursal.php';
require_once 'model/tipo_servicio.php';

class GuiaController
{
    private $model;
    private $modelCliente;
    private $modelSucursal;
    private $modelTipoServicio;

    public function __construct()
    {
        $this->model = new Guia();
        $this->modelCliente = new Cliente();
        $this->modelSucursal = new Sucursal();
        $this->modelTipoServicio = new TipoServicio();
    }

    public function Index()
    {
        $clientes = $this->modelCliente->Listar();
        $sucursales = $this->modelSucursal->Listar();
        $tipoServicios = $this->modelTipoServicio->Listar();
        $guias = $this->model->Listar();
        
        require_once 'view/header.php';
        require_once 'view/frmguia.php';
        require_once 'view/footer.php';
    }

    public function InsEditar()
    {
        $guia = new Guia();
        $accion = $_REQUEST['ac'] ?? '';

        $guia->id_remitente = $_POST['id_remitente'] ?? 0;
        $guia->id_destinatario = $_POST['id_destinatario'] ?? 0;
        $guia->id_sucursal_origen = $_POST['id_sucursal_origen'] ?? 0;
        $guia->id_sucursal_destino = $_POST['id_sucursal_destino'] ?? 0;
        $guia->id_tipo_servicio = $_POST['id_tipo_servicio'] ?? 0;
        $guia->id_ambito = $_POST['id_ambito'] ?? 0;
        $guia->id_tipo_carga = $_POST['id_tipo_carga'] ?? 0;
        $guia->fecha_admision = $_POST['fecha_admision'] ?? null;
        $guia->monto_total_guia = $_POST['monto_total_guia'] ?? 0;
        $guia->estado_envio = $_POST['estado_envio'] ?? 'Admitido';
        
        if ($accion === 'nuevo') {
            $this->model->Insertar($guia);
        } elseif ($accion === 'editar') {
            $guia->id_guia = $_POST['id_guia'] ?? 0;
            $this->model->Editar($guia);
        }

        header('Location: index.php?c=guia&a=Index');
        exit;
    }

    public function Eliminar()
    {
        $id = $_REQUEST['id'] ?? 0;
        if ($id > 0) {
            $this->model->Eliminar($id);
        }
        header('Location: index.php?c=guia&a=Index');
        exit;
    }
}
