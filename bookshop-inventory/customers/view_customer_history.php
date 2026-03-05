<?php
require_once '../config.php';
include '../includes/header.php';

$conn = getDBConnection();
$id = intval($_GET['id'] ?? 0);

if (!$id) {
    die('Customer ID missing');
}

$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$customer) {
    die('Customer not found');
}

$mode = sanitizeInput($_GET['mode'] ?? 'borrow');
?>
<div class="table-container">
    <h2>History for <?php echo htmlspecialchars($customer['full_name']); ?></h2>
    
    <?php
    if ($mode === 'borrow') {
        // show borrow history
        $stmt = $conn->prepare("SELECT bt.*, b.title FROM borrow_transactions bt LEFT JOIN books b ON bt.book_id = b.book_id WHERE bt.customer_id = ? ORDER BY bt.borrow_date DESC");
    } else {
        // show purchase history
        $stmt = $conn->prepare("SELECT s.sales_id, s.sales_date, GROUP_CONCAT(b.title SEPARATOR ', ') as books,
                            SUM(si.quantity) as qty FROM sales s
                            LEFT JOIN sales_items si ON s.sales_id = si.sale_id
                            LEFT JOIN books b ON si.book_id = b.book_id
                            WHERE s.user_id IN (SELECT user_id FROM users WHERE full_name = ?) 
                            GROUP BY s.sales_id ORDER BY s.sales_date DESC");
    }
    
    if ($mode === 'borrow') {
        $stmt->bind_param('i', $id);
    } else {
        $name = $customer['full_name'];
        $stmt->bind_param('s', $name);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    ?>
    
    <div style="margin-bottom:20px;">
        <a href="view_customer_history.php?id=<?php echo $id; ?>&mode=borrow" class="btn">Borrowing History</a>
        <a href="view_customer_history.php?id=<?php echo $id; ?>&mode=purchase" class="btn">Purchase History</a>
    </div>
    
    <?php if ($mode === 'borrow' && $result && $result->num_rows > 0): ?>
        <table>
            <thead><tr><th>Book</th><th>Borrow Date</th><th>Due Date</th><th>Return Date</th><th>Status</th><th>Fine</th></tr></thead>
            <tbody>
                <?php while ($r = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['title']); ?></td>
                        <td><?php echo $r['borrow_date']; ?></td>
                        <td><?php echo $r['due_date']; ?></td>
                        <td><?php echo $r['return_date']; ?></td>
                        <td><?php echo htmlspecialchars($r['status']); ?></td>
                        <td>$<?php echo number_format($r['fine'] ?? 0, 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php elseif ($mode === 'purchase' && $result && $result->num_rows > 0): ?>
        <table>
            <thead><tr><th>Sale ID</th><th>Date</th><th>Books</th><th>Qty</th></tr></thead>
            <tbody>
                <?php while ($r = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $r['sales_id']; ?></td>
                        <td><?php echo $r['sales_date']; ?></td>
                        <td><?php echo htmlspecialchars($r['books']); ?></td>
                        <td><?php echo $r['qty']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No history found.</p>
    <?php endif; ?>
    <?php $stmt->close(); ?>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
