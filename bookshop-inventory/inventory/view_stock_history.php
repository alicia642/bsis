<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
?>
<div class="table-container">
    <h2>Stock History</h2>
    <form method="GET" action="" class="filter-form">
        <input type="text" name="q" placeholder="Search book..." value="<?php echo sanitizeInput($_GET['q'] ?? ''); ?>">
        <button type="submit" class="btn">Filter</button>
    </form>
    <?php
    $q = sanitizeInput($_GET['q'] ?? '');
    $sql = "SELECT sh.*, b.title FROM stock_history sh LEFT JOIN books b ON sh.book_id = b.book_id";
    if ($q) {
        $sql .= " WHERE b.title LIKE ?";
        $stmt = $conn->prepare($sql . " ORDER BY sh.created_at DESC LIMIT 100");
        $wild = "%$q%";
        $stmt->bind_param('s', $wild);
    } else {
        $stmt = $conn->prepare($sql . " ORDER BY sh.created_at DESC LIMIT 100");
    }
    $stmt->execute();
    $result = $stmt->get_result();
    ?>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead><tr><th>Book</th><th>Change</th><th>Reason</th><th>Ref ID</th><th>Date</th></tr></thead>
            <tbody>
                <?php while ($r = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['title']); ?></td>
                        <td><?php echo $r['change_qty']; ?></td>
                        <td><?php echo htmlspecialchars($r['reason']); ?></td>
                        <td><?php echo $r['reference_id']; ?></td>
                        <td><?php echo $r['created_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No stock history found.</p>
    <?php endif; ?>
    <?php $stmt->close(); ?>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
