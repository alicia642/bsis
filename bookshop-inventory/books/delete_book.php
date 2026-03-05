<?php
require_once '../config.php';
requireLibrarian();

$book_id = intval($_GET['id'] ?? 0);
if ($book_id) {
    $conn = getDBConnection();
    // optionally remove image file
    $res = $conn->query("SELECT image FROM books WHERE book_id=" . $book_id);
    if ($res && $row = $res->fetch_assoc()) {
        if ($row['image'] && file_exists(__DIR__ . '/' . $row['image'])) {
            @unlink(__DIR__ . '/' . $row['image']);
        }
    }
    $conn->query("DELETE FROM books WHERE book_id=" . $book_id);
    closeDBConnection($conn);
}
header('Location: view_books.php');
exit;

