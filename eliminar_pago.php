<?php
session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pagos.php');
    exit;
}

$id_pago = filter_input(INPUT_POST, 'id_pago', FILTER_VALIDATE_INT);

if (!$id_pago || $id_pago <= 0) {
    header('Location: pagos.php?estado=error_eliminar');
    exit;
}

try {
    $sql = "DELETE FROM pagos WHERE id_pago = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_pago]);

    header('Location: pagos.php?estado=eliminado');
    exit;
} catch (PDOException $e) {
    die("Error al eliminar el pago: " . $e->getMessage());
}