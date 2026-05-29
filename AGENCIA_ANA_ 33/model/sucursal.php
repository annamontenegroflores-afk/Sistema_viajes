<?php
require_once 'conexion.php';

class Sucursal
{
    private $conex;

    public $id_sucursal;
    public $nombre_sucursal;
    public $ciudad;
    public $direccion;
    public $telefonos;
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
            $stmt = $this->conex->prepare("SELECT * FROM sucursal WHERE estado = 1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die("Error al listar sucursales: " . $e->getMessage());
        }
    }

    public function Insertar(Sucursal $data)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_sucursal_crear(:nombre, :ciudad, :dir, :tel, :usu)");
            
            $stmt->bindParam(':nombre', $data->nombre_sucursal);
            $stmt->bindParam(':ciudad', $data->ciudad);
            $stmt->bindParam(':dir', $data->direccion);
            $stmt->bindParam(':tel', $data->telefonos);
            $stmt->bindParam(':usu', $data->id_usuario_reg);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar sucursal: " . $e->getMessage());
            return false;
        }
    }

    public function Editar(Sucursal $data)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_sucursal_actualizar(:id, :nombre, :ciudad, :dir, :tel)");

            $stmt->bindParam(':id', $data->id_sucursal);
            $stmt->bindParam(':nombre', $data->nombre_sucursal);
            $stmt->bindParam(':ciudad', $data->ciudad);
            $stmt->bindParam(':dir', $data->direccion);
            $stmt->bindParam(':tel', $data->telefonos);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al editar sucursal: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($id)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_sucursal_eliminar(:id)");
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al eliminar sucursal: " . $e->getMessage());
            return false;
        }
    }
}
