<?php
require_once '../config.php';
include '../includes/header.php';

// check if user has admin or librarian access
if (!isLibrarian()) {
    die('Access denied. Admin/Librarian only.');
}

$conn = getDBConnection();
?>
<div class="table-container">
    <h2>Activity Log</h2>
    <?php
    $result = $conn->query("SELECT al.*, u.username, u.full_name FROM activity_log al LEFT JOIN users u ON al.user_id = u.user_id ORDER BY al.created_at DESC LIMIT 100");
    ?>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead><tr><th>User</th><th>Action</th><th>IP Address</th><th>Date/Time</th></tr></thead>
            <tbody>
                <?php while ($r = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['full_name']); ?> (<?php echo htmlspecialchars($r['username']); ?>)</td>
                        <td><?php echo htmlspecialchars($r['action']); ?></td>
                        <td><?php echo htmlspecialchars($r['ip_address']); ?></td>
                        <td><?php echo $r['created_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No activity logged yet.</p>
    <?php endif; ?>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
