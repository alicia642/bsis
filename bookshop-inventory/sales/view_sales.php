<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();

// get sales
$sql = "SELECT s.sales_id, s.sales_date, u.username,
        GROUP_CONCAT(b.title SEPARATOR ', ') as books,
        SUM(si.quantity) as total_qty
        FROM sales s
        LEFT JOIN users u ON s.user_id = u.user_id
        LEFT JOIN sales_items si ON s.sales_id = si.sale_id
        LEFT JOIN books b ON si.book_id = b.book_id
        GROUP BY s.sales_id
        ORDER BY s.sales_date DESC";
$result = $conn->query($sql);
?>
<div class="table-container">
    <h2>Sales</h2>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr><th>Sale ID</th><th>Date</th><th>User</th><th>Books</th><th>Qty</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php while ($r = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $r['sales_id']; ?></td>
                        <td><?php echo $r['sales_date']; ?></td>
                        <td><?php echo htmlspecialchars($r['username']); ?></td>
                        <td><?php echo htmlspecialchars($r['books']); ?></td>
                        <td><?php echo $r['total_qty']; ?></td>
                        <td><a href="view_sale_detail.php?id=<?php echo $r['sales_id']; ?>">View</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No sales found.</p>
    <?php endif; ?>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
