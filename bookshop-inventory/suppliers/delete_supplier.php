<?php
require_once '../config.php';
requireLibrarian();

$id = intval($_GET['id'] ?? 0);
if ($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM suppliers WHERE supplier_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    closeDBConnection($conn);
}
header('Location: view_suppliers.php');
exit;
?>
