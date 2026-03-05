<?php
require_once '../config.php';
requireLibrarian();
$cat_id = intval($_GET['id'] ?? 0);
if ($cat_id) {
    $conn = getDBConnection();
    $conn->query("DELETE FROM categories WHERE category_id=" . $cat_id);
    closeDBConnection($conn);
}
header('Location: view_categories.php');
exit;

