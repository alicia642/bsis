<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
?>
<div class="table-container">
    <h2>Inventory Report</h2>
    <?php
    $result = $conn->query("SELECT b.book_id, b.title, b.author, b.quantity, b.price,
                           b.category_id, c.name as category_name, p.name as publisher_name
                           FROM books b
                           LEFT JOIN categories c ON b.category_id = c.category_id
                           LEFT JOIN publishers p ON b.publisher_id = p.publisher_id
                           ORDER BY b.title");
    $totalValue = 0;
    $totalQty = 0;
    ?>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Publisher</th><th>Qty</th><th>Unit Price</th><th>Total Value</th></tr></thead>
            <tbody>
                <?php while ($r = $result->fetch_assoc()): 
                    $value = $r['quantity'] * $r['price'];
                    $totalValue += $value;
                    $totalQty += $r['quantity'];
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['title']); ?></td>
                        <td><?php echo htmlspecialchars($r['author']); ?></td>
                        <td><?php echo htmlspecialchars($r['category_name']); ?></td>
                        <td><?php echo htmlspecialchars($r['publisher_name']); ?></td>
                        <td><?php echo $r['quantity']; ?></td>
                        <td>$<?php echo number_format($r['price'], 2); ?></td>
                        <td>$<?php echo number_format($value, 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr style="font-weight:bold;">
                    <td colspan="4">TOTAL</td>
                    <td><?php echo $totalQty; ?></td>
                    <td>&nbsp;</td>
                    <td>$<?php echo number_format($totalValue, 2); ?></td>
                </tr>
            </tfoot>
        </table>
    <?php else: ?>
        <p>No inventory data found.</p>
    <?php endif; ?>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
