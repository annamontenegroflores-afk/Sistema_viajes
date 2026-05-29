<?php
require_once 'conexion.php';

class TipoServicio
{
    private $conex;

    public $id_tipo_servicio;
    public $nombre_servicio;
    public $descripcion;
    public $id_usuario_reg;
    public $estado;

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
            $stmt = $this->conex->prepare("SELECT * FROM vista_tipo_servicios_activos");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die("Error al listar tipos de servicio: " . $e->getMessage());
        }
    }

    public function Insertar(TipoServicio $data)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_tipo_servicio_crear(:nombre_servicio, :descripcion, :id_usuario_reg)");
            
            $stmt->bindParam(':nombre_servicio', $data->nombre_servicio);
            $stmt->bindParam(':descripcion', $data->descripcion);
            $stmt->bindParam(':id_usuario_reg', $data->id_usuario_reg);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar tipo servicio: " . $e->getMessage());
            return false;
        }
    }

    public function Editar(TipoServicio $data)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_tipo_servicio_actualizar(:id, :nombre_servicio, :descripcion)");

            $stmt->bindParam(':id', $data->id_tipo_servicio);
            $stmt->bindParam(':nombre_servicio', $data->nombre_servicio);
            $stmt->bindParam(':descripcion', $data->descripcion);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al editar tipo servicio: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($id)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_tipo_servicio_eliminar(:id)");
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al eliminar tipo servicio: " . $e->getMessage());
            return false;
        }
    }
}
