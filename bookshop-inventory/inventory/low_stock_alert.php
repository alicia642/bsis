<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
?>
<div class="table-container">
    <h2>Low Stock Alert</h2>
    <?php
    // books with qty < 5
    $result = $conn->query("SELECT book_id, title, author, quantity, price FROM books WHERE quantity < 5 ORDER BY quantity ASC");
    ?>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead><tr><th>Title</th><th>Author</th><th>Current Stock</th><th>Price</th><th>Action</th></tr></thead>
            <tbody>
                <?php while ($r = $result->fetch_assoc()): ?>
                    <tr style="background-color: var(--bg-secondary); border: 2px solid #ff6b6b;">
                        <td><?php echo htmlspecialchars($r['title']); ?></td>
                        <td><?php echo htmlspecialchars($r['author']); ?></td>
                        <td style="color:red;font-weight:bold;"><?php echo $r['quantity']; ?></td>
                        <td>$<?php echo number_format($r['price'], 2); ?></td>
                        <td><a href="edit_book.php?id=<?php echo $r['book_id']; ?>">Edit</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color:green;"><strong>All items well-stocked!</strong></p>
    <?php endif; ?>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
