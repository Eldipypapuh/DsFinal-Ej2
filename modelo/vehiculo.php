<?php
require_once __DIR__ . '/../core/Database.php';

class Vehiculo {
    private const NOMBRE_CLASE = 'Vehiculo';

    public $id;
    public $patente;
    public $modelo;
    public $anio;

    public function __construct() {

    }


    public static function obtenerTodos() {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare('SELECT id, patente, modelo, anio FROM vehiculos ORDER BY id DESC');
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_CLASS, self::NOMBRE_CLASE);
        } catch (PDOException $e) {
            error_log("Error al obtener vehiculos: " . $e->getMessage());
            return [];
        }
    }


    public static function agregar($patente, $modelo, $anio) {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare('INSERT INTO vehiculos (patente, modelo, anio) VALUES (:patente, :modelo, :anio)');

            return $stmt->execute([
                ':patente' => $patente,
                ':modelo' => $modelo,
                ':anio' => $anio
            ]);
        } catch (PDOException $e) {
            error_log("Error al agregar vehiculo: " . $e->getMessage());
            return false;
        }
    }
}
?>
