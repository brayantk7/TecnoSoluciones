<?php
session_start();
require_once '../Config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $database = new Database();
    $db = $database->getConnection();
    $query = "SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":usuario", $usuario);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && $password == $user['password']) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['usuario'];
        header("Location: ../Vista/proyectos.php");
        exit();
    } else {
        header("Location: ../Vista/login.php?error=1");
        exit();
    }
}
?>