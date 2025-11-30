<?php
require_once '../Modelo/Proyecto.php';
$proyecto = new Proyecto();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = $_POST['accion'];

    if ($accion == 'crear') {
        $proyecto->crear($_POST['cliente_id'], $_POST['nombre'], $_POST['descripcion'], $_POST['fecha']);
    } 
    elseif ($accion == 'actualizar') {
        $proyecto->actualizar($_POST['id'], $_POST['nombre'], $_POST['descripcion'], $_POST['fecha']);
    }
    header("Location: ../Vista/proyectos.php");
}

if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $id = $_GET['id'];
    $proyecto->eliminar($id);
    header("Location: ../Vista/proyectos.php");
}
?>