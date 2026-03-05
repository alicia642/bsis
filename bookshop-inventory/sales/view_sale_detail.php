<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$sale_id = intval($_GET['id'] ?? 0);

if (!$sale_id) {
    die('Sale ID missing');
}

$stmt = $conn->prepare("SELECT s.sales_id, s.sales_date, u.username, u.full_name FROM sales s LEFT JOIN users u ON s.user_id = u.user_id WHERE s.sales_id = ?");
$stmt->bind_param('i', $sale_id);
$stmt->execute();
$sale = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$sale) {
    die('Sale not found');
}

$itemStmt = $conn->prepare("SELECT si.*, b.title, b.price FROM sales_items si LEFT JOIN books b ON si.book_id = b.book_id WHERE si.sale_id = ?");
$itemStmt->bind_param('i', $sale_id);
$itemStmt->execute();
$items = $itemStmt->get_result();
?>
<div class="form-container">
    <h2>Sale Detail</h2>
    <p><strong>Sale ID:</strong> <?php echo $sale['sales_id']; ?></p>
    <p><strong>Date:</strong> <?php echo $sale['sales_date']; ?></p>
    <p><strong>Salesman:</strong> <?php echo htmlspecialchars($sale['full_name']); ?></p>
    <table>
        <thead><tr><th>Book</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
        <tbody>
            <?php $total = 0; while ($item = $items->fetch_assoc()): 
                $line = $item['price'] * $item['quantity'];
                $total += $line;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['title']); ?></td>
                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>$<?php echo number_format($line, 2); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <h3>Total: $<?php echo number_format($total, 2); ?></h3>
    <p><a href="view_sales.php">Back to Sales</a></p>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
