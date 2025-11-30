<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../Modelo/Proyecto.php';
$proyectoModel = new Proyecto();
$listaProyectos = $proyectoModel->listar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyectos - TecnoSoluciones</title>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 20px; background: #f4f4f4; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #007bff; color: white; }
        .form-group { margin-bottom: 15px; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        .btn { padding: 10px 15px; background: #28a745; color: white; border: none; cursor: pointer; border-radius: 4px; }
        .btn-logout { background: #dc3545; text-decoration: none; padding: 8px 12px; color: white; border-radius: 4px; font-size: 14px; }
        .btn-edit { color: #007bff; font-weight: bold; text-decoration: none; }
        .btn-edit:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Gestión de Proyectos</h2>
        <a href="../Controlador/reporte.php" target="_blank" style="background: #17a2b8; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; margin-left: 10px;">Descargar Reporte PDF</a>
        <div>
            <span>Usuario: <?php echo $_SESSION['usuario_nombre']; ?></span>
            <a href="../logout.php" class="btn-logout" style="margin-left:10px;">Salir</a>
        </div>
    </div>

    <div style="background: #e9ecef; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <h3>Nuevo Proyecto</h3>
        <form action="../Controlador/ProyectoControlador.php" method="POST">
            <input type="hidden" name="accion" value="crear">
            <div style="display: flex; gap: 10px;">
                <div style="flex: 1;">
                    <label>Cliente:</label>
                    <select name="cliente_id" required>
                        <option value="1">Empresa A</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label>Nombre Proyecto:</label>
                    <input type="text" name="nombre" required>
                </div>
                <div style="flex: 1;">
                    <label>Fecha Inicio:</label>
                    <input type="date" name="fecha" required>
                </div>
            </div>
            <div style="margin-top: 10px;">
                <label>Descripción:</label>
                <textarea name="descripcion" rows="2"></textarea>
            </div>
            <button type="submit" class="btn" style="margin-top: 10px;">Guardar Proyecto</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Proyecto</th>
                <th>Descripción</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $listaProyectos->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['razon_social']; ?></td>
                <td><?php echo $row['nombre_proyecto']; ?></td>
                <td><?php echo $row['descripcion']; ?></td>
                <td><?php echo $row['fecha_inicio']; ?></td>
                <td><?php echo $row['estado']; ?></td>
                <td>
                    <a href="editar.php?id=<?php echo $row['id']; ?>" class="btn-edit">Editar</a>
                    <a href="../Controlador/ProyectoControlador.php?accion=eliminar&id=<?php echo $row['id']; ?>" style="color: red; margin-left: 10px; text-decoration: none; font-weight: bold;" onclick="return confirm('¿Estás seguro de borrar este proyecto?');">Borrar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>