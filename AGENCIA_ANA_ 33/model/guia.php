<?php
require_once 'conexion.php';

class Guia
{
    private $conex;

    public $id_guia;
    public $nro_guia_recibo;
    public $codigo_tracking;
    public $id_remitente;
    public $id_destinatario;
    public $id_sucursal_origen;
    public $id_sucursal_destino;
    public $id_tipo_servicio;
    public $id_ambito;
    public $id_tipo_carga;
    public $id_manifiesto;
    public $id_usuario_emisor;
    public $fecha_admision;
    public $monto_total_guia;
    public $estado_envio;
    public $estado;

    public $remitente;
    public $destinatario;
    public $origen;
    public $destino;
    public $nombre_servicio;

    public function __construct()
    {
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    public function Listar()
    {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM vista_guias_activas");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die("Error al listar guías: " . $e->getMessage());
        }
    }

    public function ListarActivos()
    {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM guia_envio WHERE estado = 1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die("Error al listar guías: " . $e->getMessage());
        }
    }

    public function Insertar(Guia $data)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_guia_crear(:id_remitente, :id_destinatario, :id_sucursal_origen, :id_sucursal_destino, :id_tipo_servicio, :id_ambito, :id_tipo_carga, :fecha_admision, :monto_total_guia, :estado_envio)");
            
            $stmt->bindParam(':id_remitente', $data->id_remitente);
            $stmt->bindParam(':id_destinatario', $data->id_destinatario);
            $stmt->bindParam(':id_sucursal_origen', $data->id_sucursal_origen);
            $stmt->bindParam(':id_sucursal_destino', $data->id_sucursal_destino);
            $stmt->bindParam(':id_tipo_servicio', $data->id_tipo_servicio);
            $stmt->bindParam(':id_ambito', $data->id_ambito);
            $stmt->bindParam(':id_tipo_carga', $data->id_tipo_carga);
            $stmt->bindParam(':fecha_admision', $data->fecha_admision);
            $stmt->bindParam(':monto_total_guia', $data->monto_total_guia);
            $stmt->bindParam(':estado_envio', $data->estado_envio);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar guía: " . $e->getMessage());
            return false;
        }
    }

    public function Editar(Guia $data)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_guia_actualizar(:id, :id_remitente, :id_destinatario, :id_sucursal_origen, :id_sucursal_destino, :id_tipo_servicio, :id_ambito, :id_tipo_carga, :fecha_admision, :monto_total_guia, :estado_envio)");

            $stmt->bindParam(':id', $data->id_guia);
            $stmt->bindParam(':id_remitente', $data->id_remitente);
            $stmt->bindParam(':id_destinatario', $data->id_destinatario);
            $stmt->bindParam(':id_sucursal_origen', $data->id_sucursal_origen);
            $stmt->bindParam(':id_sucursal_destino', $data->id_sucursal_destino);
            $stmt->bindParam(':id_tipo_servicio', $data->id_tipo_servicio);
            $stmt->bindParam(':id_ambito', $data->id_ambito);
            $stmt->bindParam(':id_tipo_carga', $data->id_tipo_carga);
            $stmt->bindParam(':fecha_admision', $data->fecha_admision);
            $stmt->bindParam(':monto_total_guia', $data->monto_total_guia);
            $stmt->bindParam(':estado_envio', $data->estado_envio);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al editar guía: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($id)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_guia_eliminar(:id)");
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al eliminar guía: " . $e->getMessage());
            return false;
        }
    }
}
