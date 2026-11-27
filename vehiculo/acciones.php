<?php
require_once '../modelo/vehiculo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $patente = $_POST['patente'] ?? '';
    $modelo = $_POST['modelo'] ?? '';
    $anio = $_POST['anio'] ?? '';

    if ($accion === 'agregar') {
        Vehiculo::agregar($patente, $modelo, $anio);
        header('Location: vistas/listar.php');
        exit;
    }
}
?>
