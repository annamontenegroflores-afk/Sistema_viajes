<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS, DELETE, PUT");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

class conexion {
    public static function Conectar()
    {
        try {
            // La siguiente línea es donde se crea la conexión
            $conex = new PDO("mysql:host=localhost;dbname=dbenvios_test;charset=utf8", "root", ""); // Añadido charset=utf8

            // Ahora que $conex es un objeto PDO, podemos configurar sus atributos
            $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  // Asegura que se lancen excepciones si hay errores
            $conex->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ); // Opcional: si quieres que fetchAll devuelva objetos por defecto

            return $conex;
        } catch (PDOException $e) {
            // En un entorno de producción, es mejor loguear este error y no mostrar detalles.
            // Pero para desarrollo, o si es una API interna que debe devolver JSON, está bien.
            error_log("Error de conexión a la base de datos: " . $e->getMessage()); // Loguear siempre es bueno
            
            // Si esta es una API que siempre debe devolver JSON en caso de error grave de conexión:
            http_response_code(500); // Internal Server Error
            echo json_encode([
                "success" => false,
                "message" => "Error de conexión a la base de datos. Por favor, inténtelo más tarde.",
                // "debug_message" => $e->getMessage() // Solo para desarrollo, no para producción
            ]);
            exit;
        }
    }
}
?>