<?php
session_start();
require_once '../Modelo/Proyecto.php';
$proyectoModel = new Proyecto();
$datos = $proyectoModel->obtenerPorId($_GET['id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proyecto</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f4; display: flex; justify-content: center; }
        .form-container { background: white; padding: 20px; border-radius: 8px; width: 400px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0 15px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn-cancel { background: #6c757d; margin-top: 10px; text-align: center; display: block; text-decoration: none; padding: 10px; border-radius: 4px; color: white; }
    </style>
</head>
<body>
    <div class="form-container">
        <h3>Editar Proyecto</h3>
        <form action="../Controlador/ProyectoControlador.php" method="POST">
            <input type="hidden" name="accion" value="actualizar">
            <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">
            
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?php echo $datos['nombre_proyecto']; ?>" required>
            
            <label>Fecha:</label>
            <input type="date" name="fecha" value="<?php echo $datos['fecha_inicio']; ?>" required>
            
            <label>Descripción:</label>
            <textarea name="descripcion" rows="3"><?php echo $datos['descripcion']; ?></textarea>
            
            <button type="submit">Guardar Cambios</button>
            <a href="proyectos.php" class="btn-cancel">Cancelar</a>
        </form>
    </div>
</body>
</html>