<?php
require_once '../config.php';
include '../includes/header.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

// fetch all roles
$roleRes = $conn->query("SELECT DISTINCT role FROM users ORDER BY role");

// process form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $message = 'Invalid session';
    } else {
        $branch = strtolower(sanitizeInput($_POST['mode'] ?? 'bookshop'));
        $role = sanitizeInput($_POST['role'] ?? '');
        $startDate = sanitizeInput($_POST['start_date'] ?? date('Y-m-01'));
        $endDate = sanitizeInput($_POST['end_date'] ?? date('Y-m-t'));
        
        if ($branch === 'bookshop') {
            // sales report
            $sql = "SELECT DATE(s.sales_date) as sale_date, COUNT(s.sales_id) as num_sales,
                    SUM(si.quantity) as total_qty,
                    SUM(si.quantity * b.price) as revenue
                    FROM sales s
                    LEFT JOIN sales_items si ON s.sales_id = si.sale_id
                    LEFT JOIN books b ON si.book_id = b.book_id
                    WHERE DATE(s.sales_date) BETWEEN ? AND ?";
            if ($role) {
                $sql .= " AND s.user_id IN (SELECT user_id FROM users WHERE role = ?)";
            }
            $sql .= " GROUP BY DATE(s.sales_date) ORDER BY sale_date DESC";
            
            if ($role) {
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('sss', $startDate, $endDate, $role);
            } else {
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ss', $startDate, $endDate);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            $reportType = 'Sales Report';
        } else {
            // borrow/return report (library)
            $sql = "SELECT DATE(b.borrow_date) as date, COUNT(*) as total_borrowed,
                    SUM(CASE WHEN return_date IS NOT NULL THEN 1 ELSE 0 END) as returned,
                    SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue,
                    SUM(fine) as total_fines
                    FROM borrow_transactions b
                    WHERE DATE(b.borrow_date) BETWEEN ? AND ?
                    GROUP BY DATE(b.borrow_date) ORDER BY date DESC";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ss', $startDate, $endDate);
            $stmt->execute();
            $result = $stmt->get_result();
            $reportType = 'Library Report (Borrow/Return)';
        }
    }
}
?>
<div class="form-container">
    <h2>Reports</h2>
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
        <div class="form-group">
            <label for="mode">Report Type:</label>
            <select id="mode" name="mode" required>
                <option value="bookshop">Sales Report (Bookshop)</option>
                <option value="library">Borrow/Return Report (Library)</option>
            </select>
        </div>
        <div class="form-group">
            <label for="role">Filter by Role:</label>
            <select id="role" name="role">
                <option value="">-- All --</option>
                <?php while ($r = $roleRes->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($r['role']); ?>"><?php echo htmlspecialchars($r['role']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="start_date">Start Date:</label>
            <input type="date" id="start_date" name="start_date" value="<?php echo date('Y-m-01'); ?>">
        </div>
        <div class="form-group">
            <label for="end_date">End Date:</label>
            <input type="date" id="end_date" name="end_date" value="<?php echo date('Y-m-t'); ?>">
        </div>
        <button type="submit" class="btn btn-block">Generate Report</button>
    </form>
</div>

<?php if (isset($result) && $message === ''): ?>
<div class="table-container">
    <h2><?php echo htmlspecialchars($reportType); ?></h2>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <?php if ($branch === 'bookshop'): ?>
                        <th>Date</th><th>Sales</th><th>Qty</th><th>Revenue</th>
                    <?php else: ?>
                        <th>Date</th><th>Borrowed</th><th>Returned</th><th>Overdue</th><th>Fines</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['sale_date'] ?? $r['date']); ?></td>
                        <?php if ($branch === 'bookshop'): ?>
                            <td><?php echo $r['num_sales']; ?></td>
                            <td><?php echo $r['total_qty']; ?></td>
                            <td>$<?php echo number_format($r['revenue'] ?? 0, 2); ?></td>
                        <?php else: ?>
                            <td><?php echo $r['total_borrowed']; ?></td>
                            <td><?php echo $r['returned']; ?></td>
                            <td><?php echo $r['overdue']; ?></td>
                            <td>$<?php echo number_format($r['total_fines'] ?? 0, 2); ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No data found for the selected period.</p>
    <?php endif; ?>
    <?php $stmt->close(); ?>
</div>
<?php endif; ?>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
