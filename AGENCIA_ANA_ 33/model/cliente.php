<?php
require_once 'conexion.php';

class Cliente
{
    private $conex;

    public $id_cliente;
    public $razon_social_nombre;
    public $nit_ci;
    public $telefono;
    public $direccion;
    public $atencio_a_contacto;
    public $email;
    public $tipo_cliente;
    public $id_usuario_reg;
    public $estado;

    public $remitente;
    public $destinatario;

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
            $stmt = $this->conex->prepare("SELECT * FROM vista_clientes_activos");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die("Error al listar clientes: " . $e->getMessage());
        }
    }

    public function Insertar(Cliente $data)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_cliente_crear(:razon_social_nombre, :nit_ci, :telefono, :direccion, :atencio_a_contacto, :email, :tipo_cliente, :id_usuario_reg)");
            
            $stmt->bindParam(':razon_social_nombre', $data->razon_social_nombre);
            $stmt->bindParam(':nit_ci', $data->nit_ci);
            $stmt->bindParam(':telefono', $data->telefono);
            $stmt->bindParam(':direccion', $data->direccion);
            $stmt->bindParam(':atencio_a_contacto', $data->atencio_a_contacto);
            $stmt->bindParam(':email', $data->email);
            $stmt->bindParam(':tipo_cliente', $data->tipo_cliente);
            $stmt->bindParam(':id_usuario_reg', $data->id_usuario_reg);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar cliente: " . $e->getMessage());
            return false;
        }
    }

    public function Editar(Cliente $data)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_cliente_actualizar(:id, :razon_social_nombre, :nit_ci, :telefono, :direccion, :atencio_a_contacto, :email, :tipo_cliente)");

            $stmt->bindParam(':id', $data->id_cliente);
            $stmt->bindParam(':razon_social_nombre', $data->razon_social_nombre);
            $stmt->bindParam(':nit_ci', $data->nit_ci);
            $stmt->bindParam(':telefono', $data->telefono);
            $stmt->bindParam(':direccion', $data->direccion);
            $stmt->bindParam(':atencio_a_contacto', $data->atencio_a_contacto);
            $stmt->bindParam(':email', $data->email);
            $stmt->bindParam(':tipo_cliente', $data->tipo_cliente);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al editar cliente: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($id)
    {
        try {
            $stmt = $this->conex->prepare("CALL sp_cliente_eliminar(:id)");
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al eliminar cliente: " . $e->getMessage());
            return false;
        }
    }
}
